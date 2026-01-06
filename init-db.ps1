# PowerShell script for Windows

Write-Host "Initializing databases..." -ForegroundColor Cyan

# Wait for MySQL to be ready
Write-Host "Waiting for MySQL to be ready..."
do {
    Start-Sleep -Seconds 2
    $result = docker exec submission-db mysqladmin ping -h localhost 2>&1
} while ($LASTEXITCODE -ne 0)

Write-Host "MySQL is ready. Running migrations..." -ForegroundColor Green

# Run MySQL migrations
Get-Content submission-service/migrations/001_create_tables.sql | docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ MySQL migrations completed successfully" -ForegroundColor Green
} else {
    Write-Host "✗ MySQL migrations failed" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Database initialization complete!" -ForegroundColor Green
Write-Host ""
Write-Host "You can now start using the services:" -ForegroundColor Cyan
Write-Host "  - API Gateway: http://localhost"
Write-Host "  - Auth Service: http://localhost:8081"
Write-Host "  - Submission Service: http://localhost:8082"
Write-Host "  - Guidance Service: http://localhost:8083"
Write-Host "  - Monitoring Service: http://localhost:8084"

