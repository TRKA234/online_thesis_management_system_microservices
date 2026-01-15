# Script untuk setup semua .env files dari .env.example
# Windows PowerShell

Write-Host "=== Setting up all .env files ===" -ForegroundColor Cyan

$services = @(
    "auth-service",
    "submission-service",
    "guidance-service",
    "monitoring-service"
)

foreach ($service in $services) {
    $envExample = "$service\.env.example"
    $envFile = "$service\.env"
    
    if (Test-Path $envExample) {
        if (-not (Test-Path $envFile)) {
            Copy-Item $envExample $envFile
            Write-Host "✓ Created $envFile" -ForegroundColor Green
        } else {
            Write-Host "⚠ $envFile already exists, skipping..." -ForegroundColor Yellow
        }
    } else {
        Write-Host "✗ $envExample not found" -ForegroundColor Red
    }
}

Write-Host "`n=== Setup Complete ===" -ForegroundColor Green
Write-Host "Note: In Docker, environment variables are set via docker-compose.yml" -ForegroundColor Gray
Write-Host "These .env files are for local development only." -ForegroundColor Gray
