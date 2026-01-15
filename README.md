# Online Thesis Management System - Microservices Architecture

A comprehensive microservices-based system for managing thesis submissions, guidance sessions, and academic monitoring.

## Architecture Overview

The system consists of 5 microservices:

1. **Auth Service (Go + PostgreSQL)** - Port 8081

   - JWT-based authentication
   - Role-Based Access Control (RBAC)
   - User management with Identity Numbers (NIM/NIDN)

2. **Submission Service (PHP + MySQL)** - Port 8082

   - Thesis submission management
   - Milestone workflow (Bab 1-5)
   - Ticket number generation (SKR/YYYY/XXX)
   - Audit trail logging

3. **Guidance Service (Node.js + MongoDB)** - Port 8083

   - Digital guidance logbook
   - Message threads between students and lecturers
   - File metadata support
   - Session verification

4. **Monitoring Service (Python FastAPI + Redis)** - Port 8084

   - Academic analytics and monitoring
   - Student risk score calculation
   - Redis caching (5-minute TTL)
   - Global statistics aggregation

5. **Nginx API Gateway** - Port 80
   - Routes: `/api/auth`, `/api/academic`, `/api/guidance`, `/api/monitor`

## Prerequisites

- Docker and Docker Compose
- Git

## Quick Start

1. **Clone the repository** (if not already done)

2. **Start all services:**

   ```bash
   docker-compose up -d
   ```

3. **Initialize databases:**

   ```bash
   # MySQL migrations (Submission Service)
   docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql
   ```

4. **Setup environment files:**

   ```bash
   # Linux/Mac
   chmod +x setup-env.sh
   ./setup-env.sh

   # Windows PowerShell
   .\setup-env.ps1
   ```

5. **Access the services:**

   - API Gateway: http://localhost
   - Auth Service: http://localhost:8081
   - Submission Service: http://localhost:8082
   - Guidance Service: http://localhost:8083
   - Monitoring Service: http://localhost:8084

6. **Access Database Web Interfaces:**

   - phpMyAdmin (MySQL): http://localhost:8080
   - pgAdmin (PostgreSQL): http://localhost:5050
   - Mongo Express (MongoDB): http://localhost:8085
   - Redis Commander (Redis): http://localhost:8086

   See [DATABASE_WEB_INTERFACES.md](DATABASE_WEB_INTERFACES.md) for detailed access information.

## API Endpoints

### Auth Service (`/api/auth`)

- `POST /api/auth/register` - Register a new user

  ```json
  {
    "identity_number": "1234567890",
    "password": "password123",
    "role": "Mahasiswa"
  }
  ```

- `POST /api/auth/login` - Login and get JWT token

  ```json
  {
    "identity_number": "1234567890",
    "password": "password123"
  }
  ```

- `POST /api/auth/validate-token` - Validate JWT token (for other services)
  ```json
  {
    "token": "jwt_token_here"
  }
  ```

### Submission Service (`/api/academic`)

- `GET /api/academic/submissions` - Get all submissions
- `POST /api/academic/submissions` - Create a new submission

  ```json
  {
    "student_id": "user_uuid",
    "title": "Thesis Title"
  }
  ```

- `GET /api/academic/submissions/{ticket_number}` - Get submission details
- `PUT /api/academic/submissions/{ticket_number}/milestones/{number}` - Update milestone

  ```json
  {
    "content": "Milestone content here"
  }
  ```

- `POST /api/academic/submissions/{ticket_number}/milestones/{number}/review` - Review milestone
  ```json
  {
    "status": "ACC",
    "notes": "Review notes"
  }
  ```

### Guidance Service (`/api/guidance`)

- `POST /api/guidance/sessions` - Create a guidance session

  ```json
  {
    "submission_id": "SKR/2026/001",
    "lecturer_id": "lecturer_uuid",
    "title": "Session Title"
  }
  ```

- `POST /api/guidance/sessions/{session_id}/messages` - Add a message

  ```json
  {
    "content": "Message content",
    "files": [
      {
        "file_name": "document.pdf",
        "s3_url": "https://s3...",
        "file_size": 1024,
        "mime_type": "application/pdf"
      }
    ]
  }
  ```

- `GET /api/guidance/sessions/submission/{submission_id}` - Get sessions by submission
- `POST /api/guidance/sessions/{session_id}/verify` - Verify a session (lecturer only)

### Monitoring Service (`/api/monitor`)

- `GET /api/monitor/stats/global` - Get global statistics (cached)
- `GET /api/monitor/stats/risk/{student_id}?submission_id={id}` - Get student risk score

## Database Schemas

### PostgreSQL (Auth Service)

- `users` table with UUID, identity_number, password (bcrypt), role

### MySQL (Submission Service)

- `submissions` - Main submission records
- `submission_milestones` - Milestone tracking (Bab 1-5)
- `submission_logs` - Audit trail

### MongoDB (Guidance Service)

- `guidancesessions` - Guidance sessions with message threads

### Redis (Monitoring Service)

- Cached statistics and risk scores (5-minute TTL)

## Workflow Logic

### Submission Milestones

- Students cannot update milestone N unless milestone N-1 is "ACC"
- Milestone 1 can always be updated
- Each status change is logged in `submission_logs`

### Risk Score Calculation

- **High Risk**: No guidance session in 14+ days
- **Medium Risk**: No verified sessions or other issues
- **Low Risk**: Active guidance (sessions within 14 days)

## Development

### Building Individual Services

```bash
# Auth Service (Go)
cd auth-service
go mod tidy
go build -o auth-service ./cmd/main.go

# Submission Service (PHP)
cd submission-service
composer install

# Guidance Service (Node.js)
cd guidance-service
npm install

# Monitoring Service (Python)
cd monitoring-service
pip install -r requirements.txt
```

### Environment Variables

Each service has a `.env.example` file. Copy and customize as needed:

```bash
cp auth-service/.env.example auth-service/.env
cp submission-service/.env.example submission-service/.env
cp guidance-service/.env.example guidance-service/.env
cp monitoring-service/.env.example monitoring-service/.env
```

## Testing

### Test Authentication Flow

1. Register a user:

   ```bash
   curl -X POST http://localhost/api/auth/register \
     -H "Content-Type: application/json" \
     -d '{"identity_number":"123456","password":"pass123","role":"Mahasiswa"}'
   ```

2. Login:

   ```bash
   curl -X POST http://localhost/api/auth/login \
     -H "Content-Type: application/json" \
     -d '{"identity_number":"123456","password":"pass123"}'
   ```

3. Use the token in subsequent requests:
   ```bash
   curl -X GET http://localhost/api/auth/protected/profile \
     -H "Authorization: Bearer YOUR_TOKEN_HERE"
   ```

## Production Considerations

1. **Security:**

   - Change JWT_SECRET in production
   - Use strong database passwords
   - Enable HTTPS/TLS
   - Implement rate limiting

2. **Scalability:**

   - Use load balancers for services
   - Implement service discovery
   - Use message queues for async operations

3. **Monitoring:**

   - Add logging aggregation (ELK stack)
   - Implement distributed tracing
   - Set up health check monitoring

4. **Database:**
   - Regular backups
   - Connection pooling
   - Read replicas for read-heavy services

## Troubleshooting

### Services not starting

- Check Docker logs: `docker-compose logs [service-name]`
- Verify database connections
- Check port conflicts

### Database connection errors

- Ensure databases are healthy: `docker-compose ps`
- Check environment variables
- Verify network connectivity

### API Gateway issues

- Check Nginx logs: `docker logs nginx-gateway`
- Verify service endpoints are accessible
- Check routing configuration

## License

This project is for educational purposes.

## Contributors

Created for Microservices Architecture course project.
