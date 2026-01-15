# PowerShell script to setup environment files

Write-Host "Setting up environment files..." -ForegroundColor Cyan

# Copy env templates to service directories
Copy-Item -Path "env-templates/auth-service.env" -Destination "auth-service/.env" -Force
Copy-Item -Path "env-templates/submission-service.env" -Destination "submission-service/.env" -Force
Copy-Item -Path "env-templates/guidance-service.env" -Destination "guidance-service/.env" -Force
Copy-Item -Path "env-templates/monitoring-service.env" -Destination "monitoring-service/.env" -Force

Write-Host "✓ Environment files created successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "Files created:" -ForegroundColor Cyan
Write-Host "  - auth-service/.env"
Write-Host "  - submission-service/.env"
Write-Host "  - guidance-service/.env"
Write-Host "  - monitoring-service/.env"

