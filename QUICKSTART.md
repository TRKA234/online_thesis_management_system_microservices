# Quick Start Guide

## Step 1: Start All Services

```bash
docker-compose up -d
```

This will start:
- All 4 databases (PostgreSQL, MySQL, MongoDB, Redis)
- All 4 microservices
- Nginx API Gateway

## Step 2: Initialize Databases

### On Linux/Mac:
```bash
chmod +x init-db.sh
./init-db.sh
```

### On Windows (PowerShell):
```powershell
.\init-db.ps1
```

Or manually:
```bash
docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql
```

## Step 3: Test the System

### 1. Register a User

```bash
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "identity_number": "1234567890",
    "password": "password123",
    "role": "Mahasiswa"
  }'
```

### 2. Login

```bash
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "identity_number": "1234567890",
    "password": "password123"
  }'
```

Save the `token` from the response.

### 3. Create a Submission

```bash
curl -X POST http://localhost/api/academic/submissions \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "student_id": "YOUR_USER_ID",
    "title": "My Thesis Title"
  }'
```

### 4. Check Global Statistics

```bash
curl http://localhost/api/monitor/stats/global
```

## Service Health Checks

Check if all services are running:

```bash
# Auth Service
curl http://localhost:8081/health

# Submission Service
curl http://localhost:8082/health

# Guidance Service
curl http://localhost:8083/health

# Monitoring Service
curl http://localhost:8084/health
```

## View Logs

```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f auth-service
docker-compose logs -f submission-service
docker-compose logs -f guidance-service
docker-compose logs -f monitoring-service
```

## Stop Services

```bash
docker-compose down
```

To remove volumes (databases):
```bash
docker-compose down -v
```

