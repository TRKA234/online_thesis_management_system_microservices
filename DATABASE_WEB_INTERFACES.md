# Database Web Interfaces

Sistem ini menyediakan web interface untuk mengelola semua database. Berikut adalah akses untuk masing-masing:

## 1. phpMyAdmin (MySQL) - Port 8080

**URL:** http://localhost:8080

**Kredensial:**

- Server: `submission-db` (atau gunakan IP container)
- Username: `root`
- Password: `root_pass`

**Atau:**

- Username: `submission_user`
- Password: `submission_pass`
- Database: `submission_db`

**Fitur:**

- Manage database MySQL untuk Submission Service
- View dan edit tables: `submissions`, `submission_milestones`, `submission_logs`
- Run SQL queries
- Import/Export data

---

## 2. pgAdmin (PostgreSQL) - Port 5050

**URL:** http://localhost:5050

**Kredensial Login:**

- Email: `admin@thesis.local`
- Password: `admin123`

**Setup Server Connection (setelah login):**

1. Klik kanan "Servers" → "Register" → "Server"
2. **General Tab:**
   - Name: `Auth Database`
3. **Connection Tab:**
   - Host name/address: `auth-db`
   - Port: `5432`
   - Maintenance database: `auth_db`
   - Username: `auth_user`
   - Password: `auth_pass`
4. Klik "Save"

**Fitur:**

- Manage database PostgreSQL untuk Auth Service
- View dan edit table: `users`
- Run SQL queries
- Database administration tools

---

## 3. Mongo Express (MongoDB) - Port 8085

**URL:** http://localhost:8085

**Kredensial:**

- Username: `admin`
- Password: `admin123`

**Fitur:**

- Browse collections di MongoDB
- View dan edit documents
- Manage database `guidance_db`
- Collection: `guidancesessions`
- Query builder
- Import/Export JSON

---

## 4. Redis Commander (Redis) - Port 8086

**URL:** http://localhost:8086

**Tidak perlu login** - langsung bisa digunakan

**Fitur:**

- View semua keys di Redis
- View cached data dari Monitoring Service
- Monitor Redis performance
- Edit/Delete keys
- Search keys
- View TTL (Time To Live) untuk cached data

**Key Patterns:**

- `global_stats` - Cached global statistics
- `risk_score:{student_id}:{submission_id}` - Cached risk scores

---

## Quick Access Summary

| Database   | Web Interface   | URL                   | Port |
| ---------- | --------------- | --------------------- | ---- |
| MySQL      | phpMyAdmin      | http://localhost:8080 | 8080 |
| PostgreSQL | pgAdmin         | http://localhost:5050 | 5050 |
| MongoDB    | Mongo Express   | http://localhost:8085 | 8085 |
| Redis      | Redis Commander | http://localhost:8086 | 8086 |

---

## Troubleshooting

### Tidak bisa akses web interface?

1. **Pastikan container sudah running:**

   ```bash
   docker-compose ps
   ```

2. **Check logs:**

   ```bash
   docker-compose logs phpmyadmin
   docker-compose logs pgadmin
   docker-compose logs mongo-express
   docker-compose logs redis-commander
   ```

3. **Restart service:**
   ```bash
   docker-compose restart phpmyadmin
   ```

### Port sudah digunakan?

Jika port conflict, edit `docker-compose.yml` dan ubah port mapping:

```yaml
ports:
  - "NEW_PORT:80" # untuk phpMyAdmin, pgAdmin
  - "NEW_PORT:8081" # untuk mongo-express, redis-commander
```

---

## Security Note

⚠️ **PENTING:** Kredensial default ini hanya untuk development. Untuk production:

- Ganti semua password
- Gunakan HTTPS
- Restrict access dengan firewall
- Gunakan authentication yang lebih kuat
