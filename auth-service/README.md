# Auth Service

Go-based authentication and authorization service using Gin framework and PostgreSQL.

## Setup

1. Install dependencies:
```bash
go mod download
```

2. Set environment variables (copy from .env.example):
```bash
DB_HOST=localhost
DB_PORT=5432
DB_USER=auth_user
DB_PASSWORD=auth_pass
DB_NAME=auth_db
JWT_SECRET=your-secret-key
PORT=8081
```

3. Run the service:
```bash
go run cmd/main.go
```

## Features

- User registration with Identity Number (NIM/NIDN)
- JWT-based authentication
- Role-Based Access Control (RBAC)
- Token validation endpoint for other services
- Clean architecture (Controller, Service, Repository)

## API Endpoints

- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login and get JWT token
- `POST /api/auth/validate-token` - Validate JWT token
- `GET /api/auth/protected/profile` - Get user profile (protected)

## Roles

- `Mahasiswa` - Student
- `Dosen` - Lecturer
- `Kaprodi` - Department Head

