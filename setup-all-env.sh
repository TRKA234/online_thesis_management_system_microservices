#!/bin/bash
# Script untuk setup semua .env files dari .env.example
# Linux/Mac

echo "=== Setting up all .env files ==="

services=(
    "auth-service"
    "submission-service"
    "guidance-service"
    "monitoring-service"
)

for service in "${services[@]}"; do
    env_example="$service/.env.example"
    env_file="$service/.env"
    
    if [ -f "$env_example" ]; then
        if [ ! -f "$env_file" ]; then
            cp "$env_example" "$env_file"
            echo "✓ Created $env_file"
        else
            echo "⚠ $env_file already exists, skipping..."
        fi
    else
        echo "✗ $env_example not found"
    fi
done

echo ""
echo "=== Setup Complete ==="
echo "Note: In Docker, environment variables are set via docker-compose.yml"
echo "These .env files are for local development only."
