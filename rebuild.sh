#!/bin/bash
# Script untuk rebuild semua microservices
# Linux/Mac Bash Script

echo "=== Rebuilding All Microservices ==="

# Stop semua containers
echo ""
echo "[1/3] Stopping all containers..."
docker-compose down

# Build dan start semua services
echo ""
echo "[2/3] Building and starting all services..."
docker-compose up -d --build

# Wait for services to be ready
echo ""
echo "[3/3] Waiting for services to be ready..."
sleep 10

# Check status
echo ""
echo "=== Service Status ==="
docker-compose ps

echo ""
echo "=== Database Initialization ==="
echo "Initializing MySQL database..."
sleep 5
docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql

echo ""
echo "=== Access URLs ==="
echo "API Gateway: http://localhost"
echo "Auth Service: http://localhost:8081"
echo "Submission Service: http://localhost:8082"
echo "Guidance Service: http://localhost:8083"
echo "Monitoring Service: http://localhost:8084"
echo ""
echo "Database UIs:"
echo "phpMyAdmin (MySQL): http://localhost:8080"
echo "  - Server: submission-db"
echo "  - Username: root"
echo "  - Password: root_pass"
echo ""
echo "pgAdmin (PostgreSQL): http://localhost:5050"
echo "  - Email: admin@admin.com"
echo "  - Password: admin123"
echo "  - Add Server: auth-db, Port: 5432, User: auth_user, Password: auth_pass"
echo ""
echo "Mongo Express (MongoDB): http://localhost:8085"
echo "  - Username: admin"
echo "  - Password: admin123"
echo ""
echo "Redis Commander (Redis): http://localhost:8086"
echo ""
echo "=== Rebuild Complete! ==="
