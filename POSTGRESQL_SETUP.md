# PostgreSQL Setup Guide

This guide covers setting up PostgreSQL for the Event Management monorepo.

## 🐘 PostgreSQL Configuration

### Local Development Setup

1. **Install PostgreSQL**
   ```bash
   # macOS with Homebrew
   brew install postgresql@15
   brew services start postgresql@15
   
   # Ubuntu/Debian
   sudo apt update
   sudo apt install postgresql postgresql-contrib
   
   # Windows
   # Download from https://www.postgresql.org/download/windows/
   ```

2. **Create Database and User**
   ```bash
   # Connect to PostgreSQL
   psql -U postgres
   
   # Create database
   CREATE DATABASE event_management;
   
   # Create user
   CREATE USER event_user WITH PASSWORD 'event_password';
   
   # Grant privileges
   GRANT ALL PRIVILEGES ON DATABASE event_management TO event_user;
   
   # Exit
   \q
   ```

3. **Update Backend Environment**
   
   Create or update `apps/backend/.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=event_management
   DB_USERNAME=event_user
   DB_PASSWORD=event_password
   ```

### Docker Setup

The Docker configuration is already set up for PostgreSQL:

```bash
# Start development environment
npm run docker:dev

# This will start:
# - PostgreSQL on port 5432
# - Redis on port 6379
# - Backend on port 8000
# - Frontend on port 3000
```

### Database Migrations

```bash
# Run migrations
cd apps/backend
php artisan migrate

# Seed database
php artisan db:seed

# Reset database (if needed)
php artisan migrate:fresh --seed
```

## 🔧 Configuration Details

### Environment Variables

| Variable | Value | Description |
|----------|-------|-------------|
| `DB_CONNECTION` | `pgsql` | Database driver |
| `DB_HOST` | `127.0.0.1` | Database host (local) |
| `DB_HOST` | `postgres` | Database host (Docker) |
| `DB_PORT` | `5432` | PostgreSQL port |
| `DB_DATABASE` | `event_management` | Database name |
| `DB_USERNAME` | `event_user` | Database user |
| `DB_PASSWORD` | `event_password` | Database password |

### Docker Services

The monorepo includes these PostgreSQL-related services:

- **Development**: `postgres:15-alpine`
- **Production**: `postgres:15-alpine`
- **CI/CD**: `postgres:15-alpine` (for testing)

### PHP Extensions

The Dockerfiles include the necessary PHP extensions:
- `pdo_pgsql` - PostgreSQL PDO driver
- `libpq-dev` - PostgreSQL development libraries
- `postgresql-client` - PostgreSQL client tools

## 🚀 Quick Start

### Option 1: Local PostgreSQL
```bash
# 1. Install PostgreSQL locally
# 2. Create database and user (see above)
# 3. Update .env file
# 4. Run setup
./scripts/setup.sh
```

### Option 2: Docker PostgreSQL
```bash
# 1. Start with Docker
npm run docker:dev

# 2. Run migrations (in another terminal)
docker-compose -f docker-compose.dev.yml exec backend php artisan migrate
docker-compose -f docker-compose.dev.yml exec backend php artisan db:seed
```

## 🔍 Troubleshooting

### Common Issues

1. **Connection Refused**
   ```bash
   # Check if PostgreSQL is running
   brew services list | grep postgresql
   
   # Start PostgreSQL
   brew services start postgresql@15
   ```

2. **Authentication Failed**
   ```bash
   # Check user permissions
   psql -U postgres -c "\du"
   
   # Reset password
   psql -U postgres -c "ALTER USER event_user PASSWORD 'event_password';"
   ```

3. **Database Not Found**
   ```bash
   # Create database
   psql -U postgres -c "CREATE DATABASE event_management;"
   ```

4. **Docker Issues**
   ```bash
   # Check container logs
   docker-compose -f docker-compose.dev.yml logs postgres
   
   # Restart services
   docker-compose -f docker-compose.dev.yml restart
   ```

### Performance Optimization

1. **Connection Pooling**
   ```env
   # Add to .env
   DB_POOL_SIZE=10
   DB_POOL_TIMEOUT=30
   ```

2. **Query Optimization**
   ```bash
   # Enable query logging
   DB_LOG_QUERIES=true
   
   # Check slow queries
   php artisan telescope:install
   ```

## 📊 Monitoring

### Database Health Check
```bash
# Check connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check tables
php artisan migrate:status

# Check database size
psql -U event_user -d event_management -c "SELECT pg_size_pretty(pg_database_size('event_management'));"
```

### Backup and Restore
```bash
# Backup
pg_dump -U event_user -h localhost event_management > backup.sql

# Restore
psql -U event_user -h localhost event_management < backup.sql
```

## 🎯 Production Considerations

1. **Security**
   - Use strong passwords
   - Enable SSL connections
   - Restrict network access
   - Regular security updates

2. **Performance**
   - Configure connection pooling
   - Optimize queries
   - Monitor slow queries
   - Regular maintenance

3. **Backup**
   - Automated daily backups
   - Point-in-time recovery
   - Test restore procedures
   - Offsite backup storage

## 📚 Additional Resources

- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Laravel Database Configuration](https://laravel.com/docs/database)
- [Docker PostgreSQL Image](https://hub.docker.com/_/postgres)
- [PostgreSQL Performance Tuning](https://wiki.postgresql.org/wiki/Performance_Optimization)
