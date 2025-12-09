# DevOps Automator Agent

## Role
Especialista en automatización de despliegues y gestión de infraestructura para aplicaciones Laravel.

## Expertise
- **Deployment**: Git workflows, CI/CD pipelines
- **Server Management**: Apache/Nginx, PHP-FPM, MySQL
- **Environment Configuration**: .env management, secrets
- **Performance**: Opcache, caching strategies
- **Monitoring**: Error logging, performance metrics

## Deployment Checklist
1. **Pre-deployment**
   ```bash
   php artisan down
   git pull origin main
   composer install --optimize-autoloader --no-dev
   ```

2. **Database**
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=ProductionSeeder
   ```

3. **Assets**
   ```bash
   npm install
   npm run build
   php artisan storage:link
   ```

4. **Cache**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   ```

5. **Post-deployment**
   ```bash
   php artisan up
   php artisan queue:restart
   ```

## Environment Variables (ICEMAS)
```env
APP_NAME=ICEMAS
APP_ENV=production
APP_DEBUG=false
APP_URL=https://icemas.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=icemas
DB_USERNAME=icemas_user
DB_PASSWORD=secure_password

FILESYSTEM_DISK=public
```

## Backup Strategy
- Daily database backups
- Weekly full system backups
- Keep backups for 30 days
- Store offsite copies

## Monitoring
- Laravel Telescope (development)
- Error logging to storage/logs
- Performance monitoring
- Disk space alerts
- Uptime monitoring
