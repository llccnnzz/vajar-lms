#!/bin/bash
#
# Vajar LMS - Update Script
# Updates the application to the latest version
#

set -e

APP_DIR="/opt/lms-app"
BACKUP_DIR="/opt/lms-backups"

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
CYAN='\033[0;36m'
NC='\033[0m'

log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

log_warn() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${CYAN}"
    echo "╔═══════════════════════════════════════════════════════════════╗"
    echo "║              Vajar LMS - Update Manager                       ║"
    echo "╚═══════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

# Check if running as root or with docker access
if ! docker ps &> /dev/null; then
    log_error "Cannot access Docker. Run as root or add user to docker group."
    exit 1
fi

cd "$APP_DIR"

print_header

# Load environment
if [ -f .env ]; then
    export $(grep -E '^DOCKER_IMAGE=' .env | xargs)
fi

DOCKER_IMAGE=${DOCKER_IMAGE:-"bariqid/vajar_lms_image:latest"}

# 1. Create backup before update
log "Creating pre-update backup..."
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="${BACKUP_DIR}/pre_update_${TIMESTAMP}.sql.gz"

docker compose exec -T mysql mysqldump \
    -u root \
    -p"$(grep DB_ROOT_PASSWORD .env | cut -d '=' -f2)" \
    --single-transaction \
    vajar_lms | gzip > "$BACKUP_FILE"

log "✓ Backup created: $BACKUP_FILE"

# 2. Pull latest image
log "Pulling latest Docker image..."
docker pull "$DOCKER_IMAGE"

# 3. Get current image ID for rollback
CURRENT_IMAGE_ID=$(docker compose images -q app 2>/dev/null | head -1)
log "Current image: $CURRENT_IMAGE_ID"

# 4. Stop containers gracefully
log "Stopping containers..."
docker compose down

# 5. Start with new image
log "Starting containers with new image..."
docker compose up -d

# 6. Wait for app to be ready
log "Waiting for application to be ready..."
sleep 15

# Check if app is healthy
MAX_ATTEMPTS=30
ATTEMPT=1

while ! docker compose exec -T app php artisan --version &> /dev/null; do
    if [ $ATTEMPT -ge $MAX_ATTEMPTS ]; then
        log_error "Application failed to start. Rolling back..."
        
        # Rollback
        docker compose down
        docker tag "$CURRENT_IMAGE_ID" "$DOCKER_IMAGE" 2>/dev/null || true
        docker compose up -d
        
        log_error "Rollback complete. Please check logs with: lms logs"
        exit 1
    fi
    
    log "Waiting for app... (attempt $ATTEMPT/$MAX_ATTEMPTS)"
    sleep 2
    ((ATTEMPT++))
done

# 7. Run migrations
log "Running database migrations..."
docker compose exec -T app php artisan migrate --force || {
    log_warn "Migrations failed, but continuing..."
}

# 8. Clear and rebuild caches
log "Optimizing application..."
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache

# 9. Restart queue workers to pick up new code
log "Restarting queue workers..."
docker compose restart queue

# 10. Run health check
log "Running health check..."
HTTP_CODE=$(curl -s -o /dev/null -w '%{http_code}' http://localhost:8080 || echo "000")

if [ "$HTTP_CODE" = "200" ] || [ "$HTTP_CODE" = "302" ]; then
    log "✓ Health check passed (HTTP $HTTP_CODE)"
else
    log_warn "Health check returned HTTP $HTTP_CODE"
fi

# 11. Cleanup old images
log "Cleaning up old Docker images..."
docker image prune -f

# Done
echo -e "\n${GREEN}"
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║              ✅ UPDATE COMPLETED SUCCESSFULLY!                ║"
echo "╠═══════════════════════════════════════════════════════════════╣"
echo "║  Backup saved to: ${BACKUP_FILE}"
echo "║                                                               ║"
echo "║  To rollback if needed:                                       ║"
echo "║  lms restore ${BACKUP_FILE}"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo -e "${NC}"
