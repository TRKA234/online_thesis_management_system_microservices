# Cara Rebuild Semua Microservices

## Windows (PowerShell)

```powershell
.\rebuild.ps1
```

## Linux/Mac (Bash)

```bash
chmod +x rebuild.sh
./rebuild.sh
```

## Manual Rebuild

```bash
# Stop semua containers
docker-compose down

# Build dan start semua services
docker-compose up -d --build

# Initialize MySQL database
docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql
```

## Verifikasi Services

Setelah rebuild, cek status semua services:

```bash
docker-compose ps
```

Semua services harus berstatus "Up" dan "healthy".

## Akses Database UIs

Setelah rebuild, semua database UI dapat diakses:

1. **phpMyAdmin (MySQL)**: http://localhost:8080
   - Server: `submission-db`
   - Username: `root`
   - Password: `root_pass`

2. **pgAdmin (PostgreSQL)**: http://localhost:5050
   - Email: `admin@admin.com`
   - Password: `admin123`
   - Setelah login, tambahkan server baru:
     - Host: `auth-db`
     - Port: `5432`
     - Username: `auth_user`
     - Password: `auth_pass`
     - Database: `auth_db`

3. **Mongo Express (MongoDB)**: http://localhost:8085
   - Username: `admin`
   - Password: `admin123`

4. **Redis Commander (Redis)**: http://localhost:8086
   - Tidak perlu login, langsung bisa akses

## Service Web UIs

Setiap microservice juga memiliki web UI untuk melihat data:

1. **Auth Service**: http://localhost:8081/web
2. **Submission Service**: http://localhost:8082/web
3. **Guidance Service**: http://localhost:8083/web
4. **Monitoring Service**: http://localhost:8084/web

## Troubleshooting

Jika ada masalah:

1. **Cek logs**: `docker-compose logs [service-name]`
2. **Restart service**: `docker-compose restart [service-name]`
3. **Rebuild service tertentu**: `docker-compose up -d --build [service-name]`
4. **Hapus volumes dan rebuild**: 
   ```bash
   docker-compose down -v
   docker-compose up -d --build
   ```
