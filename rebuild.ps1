# Script untuk rebuild semua microservices
# Windows PowerShell Script

Write-Host "=== Rebuilding All Microservices ===" -ForegroundColor Cyan

# Stop semua containers
Write-Host "`n[1/3] Stopping all containers..." -ForegroundColor Yellow
docker-compose down

# Remove old images (optional, uncomment if needed)
# Write-Host "`n[2/3] Removing old images..." -ForegroundColor Yellow
# docker-compose down --rmi all

# Build dan start semua services
Write-Host "`n[2/3] Building and starting all services..." -ForegroundColor Yellow
docker-compose up -d --build

# Wait for services to be ready
Write-Host "`n[3/3] Waiting for services to be ready..." -ForegroundColor Yellow
Start-Sleep -Seconds 10

# Check status
Write-Host "`n=== Service Status ===" -ForegroundColor Cyan
docker-compose ps

Write-Host "`n=== Database Initialization ===" -ForegroundColor Cyan
Write-Host "Initializing MySQL database..." -ForegroundColor Yellow
Start-Sleep -Seconds 5
docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql

Write-Host "`n=== Access URLs ===" -ForegroundColor Green
Write-Host "API Gateway: http://localhost" -ForegroundColor White
Write-Host "Auth Service: http://localhost:8081" -ForegroundColor White
Write-Host "Submission Service: http://localhost:8082" -ForegroundColor White
Write-Host "Guidance Service: http://localhost:8083" -ForegroundColor White
Write-Host "Monitoring Service: http://localhost:8084" -ForegroundColor White
Write-Host ""
Write-Host "Database UIs:" -ForegroundColor Cyan
Write-Host "phpMyAdmin (MySQL): http://localhost:8080" -ForegroundColor White
Write-Host "  - Server: submission-db" -ForegroundColor Gray
Write-Host "  - Username: root" -ForegroundColor Gray
Write-Host "  - Password: root_pass" -ForegroundColor Gray
Write-Host ""
Write-Host "pgAdmin (PostgreSQL): http://localhost:5050" -ForegroundColor White
Write-Host "  - Email: admin@admin.com" -ForegroundColor Gray
Write-Host "  - Password: admin123" -ForegroundColor Gray
Write-Host "  - Add Server: auth-db, Port: 5432, User: auth_user, Password: auth_pass" -ForegroundColor Gray
Write-Host ""
Write-Host "Mongo Express (MongoDB): http://localhost:8085" -ForegroundColor White
Write-Host "  - Username: admin" -ForegroundColor Gray
Write-Host "  - Password: admin123" -ForegroundColor Gray
Write-Host ""
Write-Host "Redis Commander (Redis): http://localhost:8086" -ForegroundColor White
Write-Host ""
Write-Host "=== Rebuild Complete! ===" -ForegroundColor Green
