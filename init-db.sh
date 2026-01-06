#!/bin/bash

echo "Initializing databases..."

# Wait for MySQL to be ready
echo "Waiting for MySQL to be ready..."
until docker exec submission-db mysqladmin ping -h localhost --silent; do
  sleep 2
done

echo "MySQL is ready. Running migrations..."

# Run MySQL migrations
docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql

if [ $? -eq 0 ]; then
    echo "✓ MySQL migrations completed successfully"
else
    echo "✗ MySQL migrations failed"
    exit 1
fi

echo ""
echo "Database initialization complete!"
echo ""
echo "You can now start using the services:"
echo "  - API Gateway: http://localhost"
echo "  - Auth Service: http://localhost:8081"
echo "  - Submission Service: http://localhost:8082"
echo "  - Guidance Service: http://localhost:8083"
echo "  - Monitoring Service: http://localhost:8084"

