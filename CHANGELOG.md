# Changelog - Perbaikan dan Update

## Update Terbaru

### ✅ Web Interfaces untuk Database

Ditambahkan web interface untuk semua database:

1. **phpMyAdmin** (MySQL) - Port 8080

   - URL: http://localhost:8080
   - Login: root/root_pass atau submission_user/submission_pass

2. **pgAdmin** (PostgreSQL) - Port 5050

   - URL: http://localhost:5050
   - Login: admin@thesis.local/admin123

3. **Mongo Express** (MongoDB) - Port 8085

   - URL: http://localhost:8085
   - Login: admin/admin123

4. **Redis Commander** (Redis) - Port 8086
   - URL: http://localhost:8086
   - No login required

### ✅ Environment Files Setup

- Dibuat template file di `env-templates/`
- Script setup otomatis: `setup-env.sh` dan `setup-env.ps1`
- File .env untuk semua service siap digunakan

### ✅ Perbaikan Kode

1. **Submission Service:**

   - Fixed `reviewMilestone` method untuk handle ticket_number
   - Improved error handling
   - Better route parameter handling

2. **Docker Configuration:**

   - Fixed port conflicts
   - Updated image tags (mysql:8, mongo:7)
   - Added health checks untuk semua services

3. **Go Service:**
   - Updated Go version ke 1.23
   - Fixed go.sum generation
   - Improved Dockerfile build process

### ✅ Dokumentasi

- **SETUP.md** - Panduan setup lengkap
- **DATABASE_WEB_INTERFACES.md** - Panduan akses web interfaces
- **README.md** - Updated dengan informasi web interfaces

## Cara Menggunakan

### 1. Setup Environment

```bash
# Windows
.\setup-env.ps1

# Linux/Mac
./setup-env.sh
```

### 2. Start Services

```bash
docker-compose up -d --build
```

### 3. Initialize Database

```bash
# Windows
.\init-db.ps1

# Linux/Mac
./init-db.sh
```

### 4. Akses Web Interfaces

- phpMyAdmin: http://localhost:8080
- pgAdmin: http://localhost:5050
- Mongo Express: http://localhost:8085
- Redis Commander: http://localhost:8086

## File Baru

- `env-templates/` - Template environment files
- `setup-env.sh` - Script setup untuk Linux/Mac
- `setup-env.ps1` - Script setup untuk Windows
- `SETUP.md` - Panduan setup lengkap
- `DATABASE_WEB_INTERFACES.md` - Dokumentasi web interfaces
- `CHANGELOG.md` - File ini

## Perubahan File

- `docker-compose.yml` - Added web interfaces, fixed ports
- `submission-service/src/Controllers/SubmissionController.php` - Fixed reviewMilestone
- `submission-service/public/index.php` - Improved routing
- `auth-service/Dockerfile` - Updated Go version, fixed go.sum
- `README.md` - Updated dengan web interfaces info

## Catatan Penting

⚠️ **Security:**

- Semua password default hanya untuk development
- Ganti semua password untuk production
- Secure web interfaces dengan firewall di production

⚠️ **Ports:**

- Pastikan port 80, 5050, 8080-8086, 3307, 5432, 6379, 27017 tersedia
- Jika ada conflict, edit `docker-compose.yml`

## Next Steps

1. ✅ Setup environment files
2. ✅ Start semua services
3. ✅ Initialize database
4. ✅ Test API endpoints
5. ✅ Akses web interfaces untuk verify data

Lihat [SETUP.md](SETUP.md) untuk panduan lengkap.
