#!/bin/bash

################################################################################
# Fix MySQL User Credentials
# This script fixes the MySQL user 'vajar_lms' when there's a password mismatch
################################################################################

set -e

APP_DIR="/opt/lms-app"

echo "==================================="
echo "  Fix MySQL User Credentials"
echo "==================================="
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then
    echo "Error: This script must be run as root"
    exit 1
fi

# Check if app directory exists
if [ ! -d "$APP_DIR" ]; then
    echo "Error: LMS app directory not found at $APP_DIR"
    exit 1
fi

cd "$APP_DIR"

# Check if .env exists
if [ ! -f ".env" ]; then
    echo "Error: .env file not found"
    exit 1
fi

# Read credentials from .env
echo "Reading credentials from .env..."
DB_PASSWORD=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2-)
DB_ROOT_PASSWORD=$(grep "^DB_ROOT_PASSWORD=" .env | cut -d '=' -f2-)
DB_USERNAME=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2- | sed 's/^"\|"$//g')
DB_DATABASE=$(grep "^DB_DATABASE=" .env | cut -d '=' -f2- | sed 's/^"\|"$//g')

# Set defaults if empty
DB_USERNAME=${DB_USERNAME:-vajar_lms}
DB_DATABASE=${DB_DATABASE:-vajar_lms}

echo "Database: $DB_DATABASE"
echo "Username: $DB_USERNAME"
echo ""

# Check if MySQL container is running
if ! docker ps | grep -q "lms-mysql"; then
    echo "Error: MySQL container (lms-mysql) is not running"
    echo "Starting containers..."
    docker compose up -d mysql
    sleep 10
fi

echo "Fixing MySQL user credentials..."
echo ""

# Execute SQL commands to fix user
docker compose exec -T mysql mysql -u root -p"$DB_ROOT_PASSWORD" <<EOF
-- Drop existing user if exists (to clean up)
DROP USER IF EXISTS '${DB_USERNAME}'@'%';
DROP USER IF EXISTS '${DB_USERNAME}'@'localhost';

-- Create user with password (accessible from anywhere)
CREATE USER '${DB_USERNAME}'@'%' IDENTIFIED BY '${DB_PASSWORD}';

-- Grant all privileges on the database
GRANT ALL PRIVILEGES ON \`${DB_DATABASE}\`.* TO '${DB_USERNAME}'@'%';

-- Flush privileges to apply changes
FLUSH PRIVILEGES;

-- Verify user exists
SELECT User, Host FROM mysql.user WHERE User = '${DB_USERNAME}';
EOF

if [ $? -eq 0 ]; then
    echo ""
    echo "✓ MySQL user fixed successfully!"
    echo ""
    echo "Testing connection..."
    
    # Test connection
    if docker compose exec -T mysql mysql -u "$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT 1;" "$DB_DATABASE" &>/dev/null; then
        echo "✓ Connection test successful!"
        echo ""
        echo "Restarting Laravel app container..."
        docker compose restart app queue scheduler
        sleep 5
        echo ""
        echo "✓ All done! Try accessing your LMS instance now."
    else
        echo "✗ Connection test failed. Please check manually."
        exit 1
    fi
else
    echo "✗ Failed to fix MySQL user. Check error messages above."
    exit 1
fi
