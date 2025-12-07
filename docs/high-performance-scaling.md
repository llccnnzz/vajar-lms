# High Performance Scaling Guide for VAJAR LMS

This guide explains how to configure VAJAR LMS to handle **1000+ concurrent users**.

## Quick Start

```bash
# Use the high-performance docker-compose
docker compose -f docker-compose.highperf.yml up -d
```

## Architecture Overview

```
                    ┌─────────────────┐
                    │   Load Balancer │
                    │    (Optional)   │
                    └────────┬────────┘
                             │
        ┌────────────────────┼────────────────────┐
        │                    │                    │
   ┌────▼────┐         ┌─────▼─────┐        ┌─────▼─────┐
   │ LMS App │         │  LMS App  │        │  LMS App  │
   │(200 PHP)│         │ (200 PHP) │        │ (200 PHP) │
   └────┬────┘         └─────┬─────┘        └─────┬─────┘
        │                    │                    │
        └────────────────────┼────────────────────┘
                             │
              ┌──────────────┼──────────────┐
              │              │              │
        ┌─────▼─────┐  ┌─────▼─────┐  ┌─────▼─────┐
        │   MySQL   │  │   Redis   │  │  Queue    │
        │(Sessions, │  │ (Cache,   │  │  Worker   │
        │   Data)   │  │ Sessions) │  │  (Jobs)   │
        └───────────┘  └───────────┘  └───────────┘
```

## Configuration Files

| File | Purpose |
|------|---------|
| `docker-compose.highperf.yml` | High-performance Docker setup |
| `docker/php/php-fpm-pool-highperf.conf` | PHP-FPM worker configuration |
| `docker/nginx/nginx-highperf.conf` | Nginx main configuration |
| `docker/nginx/default-highperf.conf` | Nginx server block |

## Key Optimizations

### 1. PHP-FPM Workers

Default configuration uses **ondemand** process manager with 200 max children:

```ini
pm = ondemand
pm.max_children = 200
pm.max_requests = 1000
```

**Memory Calculation:**
- Each PHP worker uses ~50-100MB RAM
- 200 workers × 100MB = 20GB RAM maximum
- With ondemand, idle workers are killed to save memory

**Alternative for consistent high load:**
```ini
pm = static
pm.max_children = 100
```

### 2. Nginx Configuration

- `worker_connections 4096` - 4096 connections per worker
- `worker_processes auto` - matches CPU cores
- `keepalive_timeout 65` - reuse connections
- Rate limiting on `/login` and `/api/` endpoints

### 3. Redis for Sessions & Cache

The high-perf config uses Redis for:
- Sessions (faster than file/database)
- Cache (reduces database queries)
- Queues (async job processing)

Environment variables:
```env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 4. MySQL Optimizations

InnoDB tuning for high concurrency:
```
--innodb-buffer-pool-size=1G
--max-connections=500
--innodb-flush-log-at-trx-commit=2
```

## Server Requirements

| Concurrent Users | CPU Cores | RAM | Storage |
|-----------------|-----------|-----|---------|
| 100 | 2 | 4GB | SSD |
| 500 | 4 | 8GB | SSD |
| 1000 | 8 | 16GB | NVMe SSD |
| 2000+ | 16+ | 32GB+ | NVMe SSD + Load Balancer |

## Performance Tuning Guide

### Single Server (1000 users)

1. **Host Requirements:**
   - 8 CPU cores
   - 16GB RAM
   - NVMe SSD
   - Ubuntu 22.04 LTS

2. **System Tuning:**
   ```bash
   # Add to /etc/sysctl.conf
   net.core.somaxconn = 65535
   net.ipv4.tcp_max_syn_backlog = 65535
   net.core.netdev_max_backlog = 65535
   fs.file-max = 2097152
   
   # Apply
   sudo sysctl -p
   ```

3. **Docker Limits:**
   ```bash
   # Add to /etc/docker/daemon.json
   {
     "default-ulimits": {
       "nofile": {
         "Name": "nofile",
         "Hard": 65535,
         "Soft": 65535
       }
     }
   }
   ```

### Horizontal Scaling (2000+ users)

For more than 1000 concurrent users, use horizontal scaling:

1. **Load Balancer** (HAProxy, Nginx, or cloud LB)
2. **Multiple App Containers** (2-3 instances)
3. **Shared Redis** (sessions must be shared)
4. **Single MySQL** (with read replicas if needed)

Example with Docker Swarm:
```yaml
deploy:
  replicas: 3
  resources:
    limits:
      cpus: '4'
      memory: 4G
```

## Monitoring

### Key Metrics to Watch

1. **PHP-FPM:**
   ```bash
   docker exec lms-app sh -c "cat /var/log/php-fpm-slow.log"
   ```

2. **Nginx:**
   ```bash
   docker exec lms-app nginx -s reload
   docker exec lms-app cat /var/log/nginx/access.log | tail -100
   ```

3. **Redis:**
   ```bash
   docker exec lms-redis redis-cli info stats
   ```

4. **MySQL:**
   ```bash
   docker exec lms-mysql mysql -u root -p -e "SHOW STATUS LIKE 'Threads_connected';"
   ```

### Real-time Monitoring

```bash
# Container resource usage
docker stats

# PHP-FPM status (if enabled)
curl http://localhost/php-fpm-status

# Nginx status (if enabled)
curl http://localhost/nginx-status
```

## Stress Testing

Use Apache Bench to validate:

```bash
# Light test (100 requests, 10 concurrent)
ab -n 100 -c 10 http://your-server:8080/

# Medium test (1000 requests, 100 concurrent)
ab -n 1000 -c 100 http://your-server:8080/

# Heavy test (5000 requests, 500 concurrent)
ab -n 5000 -c 500 http://your-server:8080/

# Extreme test (10000 requests, 1000 concurrent)
ab -n 10000 -c 1000 http://your-server:8080/
```

**Expected Results (8-core, 16GB server):**
- 100 concurrent: ~500 req/sec
- 500 concurrent: ~400 req/sec
- 1000 concurrent: ~350 req/sec

## Troubleshooting

### Connection Refused Errors

```bash
# Check PHP-FPM is running
docker exec lms-app ps aux | grep php-fpm

# Check socket exists
docker exec lms-app ls -la /var/run/php-fpm.sock
```

### 502 Bad Gateway

PHP-FPM workers exhausted:
```bash
# Check active processes
docker exec lms-app sh -c "ps aux | grep php-fpm | wc -l"

# Increase workers in php-fpm-pool-highperf.conf
pm.max_children = 300
```

### Slow Response Times

```bash
# Check slow log
docker exec lms-app cat /var/log/php-fpm-slow.log

# Enable query log in MySQL
docker exec lms-mysql mysql -u root -p -e "SET GLOBAL slow_query_log = 'ON';"
```

### Memory Issues

```bash
# Check container memory
docker stats lms-app

# Reduce worker memory limit
php_admin_value[memory_limit] = 128M
```

## Best Practices

1. **Always use Redis** for sessions in production
2. **Enable OPcache** (already done in Docker image)
3. **Use CDN** for static assets (CSS, JS, images)
4. **Optimize database queries** with eager loading
5. **Run queue workers** for email and heavy tasks
6. **Monitor logs** for slow queries and errors
7. **Regular backups** of MySQL and storage volumes

## Quick Reference

```bash
# Start high-performance mode
docker compose -f docker-compose.highperf.yml up -d

# Scale app containers
docker compose -f docker-compose.highperf.yml up -d --scale app=3

# View logs
docker compose -f docker-compose.highperf.yml logs -f app

# Restart app only
docker compose -f docker-compose.highperf.yml restart app

# Full restart
docker compose -f docker-compose.highperf.yml down && docker compose -f docker-compose.highperf.yml up -d
```
