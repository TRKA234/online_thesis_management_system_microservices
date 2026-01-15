#!/bin/bash

echo "Setting up environment files..."

# Copy env templates to service directories
cp env-templates/auth-service.env auth-service/.env
cp env-templates/submission-service.env submission-service/.env
cp env-templates/guidance-service.env guidance-service/.env
cp env-templates/monitoring-service.env monitoring-service/.env

echo "✓ Environment files created successfully!"
echo ""
echo "Files created:"
echo "  - auth-service/.env"
echo "  - submission-service/.env"
echo "  - guidance-service/.env"
echo "  - monitoring-service/.env"

