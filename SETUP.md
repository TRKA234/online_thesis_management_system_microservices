# Setup Guide - Online Thesis Management System

Panduan lengkap untuk setup dan menjalankan sistem microservices.

## Prerequisites

- Docker Desktop (Windows/Mac) atau Docker + Docker Compose (Linux)
- Git
- Minimal 4GB RAM
- Port yang tersedia: 80, 5050, 5432, 3307, 6379, 8080, 8081-8086, 27017

## Langkah-langkah Setup

### 1. Clone Repository (jika belum)

```bash
git clone <repository-url>
cd online_thesis_management_system_microservices
```

### 2. Setup Environment Files

**Windows (PowerShell):**

```powershell
.\setup-env.ps1
```

**Linux/Mac:**

```bash
chmod +x setup-env.sh
./setup-env.sh
```

**Manual (jika script tidak berjalan):**

```bash
# Copy template files
cp env-templates/auth-service.env auth-service/.env
cp env-templates/submission-service.env submission-service/.env
cp env-templates/guidance-service.env guidance-service/.env
cp env-templates/monitoring-service.env monitoring-service/.env
```

### 3. Build dan Start Services

```bash
docker-compose up -d --build
```

Proses ini akan:

- Download semua Docker images
- Build semua microservices
- Start semua database containers
- Start semua service containers
- Start web interfaces untuk database

**Waktu yang dibutuhkan:** 5-15 menit (tergantung koneksi internet)

### 4. Initialize Database

**MySQL (Submission Service):**

```bash
# Tunggu MySQL siap (sekitar 30 detik)
docker exec -i submission-db mysql -u submission_user -psubmission_pass submission_db < submission-service/migrations/001_create_tables.sql
```

**Atau menggunakan script:**

```bash
# Linux/Mac
./init-db.sh

# Windows
.\init-db.ps1
```

### 5. Verify Services

**Check status semua services:**

```bash
docker-compose ps
```

Semua services harus berstatus "Up" dan "healthy".

**Check logs jika ada masalah:**

```bash
docker-compose logs -f [service-name]
```

## Akses Services

### API Services

| Service            | URL                   | Port | Description                    |
| ------------------ | --------------------- | ---- | ------------------------------ |
| API Gateway        | http://localhost      | 80   | Entry point untuk semua API    |
| Auth Service       | http://localhost:8081 | 8081 | Authentication & Authorization |
| Submission Service | http://localhost:8082 | 8082 | Thesis Submission Management   |
| Guidance Service   | http://localhost:8083 | 8083 | Guidance Logbook               |
| Monitoring Service | http://localhost:8084 | 8084 | Analytics & Monitoring         |

### Database Web Interfaces

| Database   | Interface       | URL                   | Port | Login                       |
| ---------- | --------------- | --------------------- | ---- | --------------------------- |
| MySQL      | phpMyAdmin      | http://localhost:8080 | 8080 | root/root_pass              |
| PostgreSQL | pgAdmin         | http://localhost:5050 | 5050 | admin@thesis.local/admin123 |
| MongoDB    | Mongo Express   | http://localhost:8085 | 8085 | admin/admin123              |
| Redis      | Redis Commander | http://localhost:8086 | 8086 | No login required           |

**Detail lengkap:** Lihat [DATABASE_WEB_INTERFACES.md](DATABASE_WEB_INTERFACES.md)

## Testing

### 1. Test Health Checks

```bash
curl http://localhost:8081/health
curl http://localhost:8082/health
curl http://localhost:8083/health
curl http://localhost:8084/health
```

### 2. Test Registration

```bash
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "identity_number": "1234567890",
    "password": "password123",
    "role": "Mahasiswa"
  }'
```

### 3. Test Login

```bash
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "identity_number": "1234567890",
    "password": "password123"
  }'
```

## Troubleshooting

### Port Already in Use

Jika ada port yang sudah digunakan:

1. **Cek port yang digunakan:**

   ```bash
   # Windows
   netstat -ano | findstr :8080

   # Linux/Mac
   lsof -i :8080
   ```

2. **Ubah port di docker-compose.yml:**
   ```yaml
   ports:
     - "NEW_PORT:80" # atau port container yang sesuai
   ```

### Services Tidak Start

1. **Check logs:**

   ```bash
   docker-compose logs [service-name]
   ```

2. **Restart service:**

   ```bash
   docker-compose restart [service-name]
   ```

3. **Rebuild service:**
   ```bash
   docker-compose up -d --build [service-name]
   ```

### Database Connection Error

1. **Pastikan database sudah healthy:**

   ```bash
   docker-compose ps
   ```

2. **Check database logs:**

   ```bash
   docker-compose logs auth-db
   docker-compose logs submission-db
   docker-compose logs guidance-db
   docker-compose logs redis
   ```

3. **Test koneksi dari container:**
   ```bash
   docker exec -it auth-service sh
   # Test connection dari dalam container
   ```

### Build Errors

1. **Clear Docker cache:**

   ```bash
   docker system prune -a
   ```

2. **Rebuild tanpa cache:**
   ```bash
   docker-compose build --no-cache
   ```

## Stop Services

```bash
docker-compose down
```

**Hapus semua data (volumes):**

```bash
docker-compose down -v
```

⚠️ **PERINGATAN:** Perintah di atas akan menghapus semua data database!

## Update Services

```bash
# Pull latest images
docker-compose pull

# Rebuild dan restart
docker-compose up -d --build
```

## Production Deployment

Untuk production, pastikan:

1. ✅ Ganti semua password default
2. ✅ Update JWT_SECRET dengan nilai yang kuat
3. ✅ Enable HTTPS/TLS
4. ✅ Setup backup untuk database
5. ✅ Configure firewall rules
6. ✅ Setup monitoring dan logging
7. ✅ Use environment-specific .env files
8. ✅ Disable atau secure database web interfaces

## Support

Jika ada masalah, check:

- [README.md](README.md) - Dokumentasi lengkap
- [DATABASE_WEB_INTERFACES.md](DATABASE_WEB_INTERFACES.md) - Database web interfaces
- [QUICKSTART.md](QUICKSTART.md) - Quick start guide
