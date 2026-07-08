# Deployment Guide - AK Gym Management System

## Table of Contents
1. [Local Development Setup](#local-development-setup)
2. [Shared Hosting Deployment](#shared-hosting-deployment)
3. [VPS Deployment](#vps-deployment)
4. [Environment Variables](#environment-variables)
5. [SSL/HTTPS Setup](#sslhttps-setup)
6. [Database Backup & Recovery](#database-backup--recovery)

## Local Development Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Git
- Composer (optional)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/SPARK-RITHISH/ak-gym-management.git
   cd ak-gym-management
   ```

2. **Create environment file**
   ```bash
   cp .env.example .env
   ```

3. **Create MySQL database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

4. **Update config/database.php**
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_db_user');
   define('DB_PASSWORD', 'your_db_password');
   define('DB_NAME', 'gym_management');
   ```

5. **Set file permissions**
   ```bash
   chmod 755 public/
   chmod 755 public/css/
   chmod 755 public/js/
   chmod 755 public/images/
   ```

6. **Start development server**
   ```bash
   php -S localhost:8000 -t public
   ```

7. **Access application**
   - Open http://localhost:8000 in your browser

## Shared Hosting Deployment

### Using cPanel

1. **Create FTP Account**
   - Log in to cPanel
   - Go to FTP Accounts
   - Create a new account

2. **Upload files**
   - Use FileZilla or similar FTP client
   - Upload all files to `public_html/ak-gym/`

3. **Create database**
   - Go to MySQL Databases
   - Create new database: `ak_gym_management`
   - Create database user with all privileges

4. **Import schema**
   - Go to phpMyAdmin
   - Select your database
   - Click Import
   - Upload `database/schema.sql`
   - Click Go

5. **Update configuration**
   - Edit `config/database.php`
   - Update with your database credentials
   - Edit `config/constants.php`
   - Update APP_URL to your domain

6. **Set permissions** (via SSH or File Manager)
   ```bash
   chmod 755 public/
   chmod 755 config/
   chmod 644 config/database.php
   ```

7. **Enable .htaccess**
   - In cPanel, go to "MultiPHP INI Editor"
   - Select your domain
   - Ensure mod_rewrite is enabled

8. **Access application**
   - Visit http://yourdomain.com/ak-gym/

## VPS Deployment

### Ubuntu/Debian Server Setup

1. **Install dependencies**
   ```bash
   sudo apt update
   sudo apt install -y apache2 php php-mysql php-curl php-json php-xml php-mbstring mysql-server
   ```

2. **Enable required Apache modules**
   ```bash
   sudo a2enmod rewrite
   sudo a2enmod headers
   sudo systemctl restart apache2
   ```

3. **Create application directory**
   ```bash
   sudo mkdir -p /var/www/ak-gym
   cd /var/www/ak-gym
   ```

4. **Clone repository**
   ```bash
   sudo git clone https://github.com/SPARK-RITHISH/ak-gym-management.git .
   ```

5. **Set permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/ak-gym
   sudo chmod -R 755 /var/www/ak-gym
   ```

6. **Create MySQL database**
   ```bash
   sudo mysql -u root -p < database/schema.sql
   ```

7. **Configure Apache VirtualHost**
   ```bash
   sudo nano /etc/apache2/sites-available/ak-gym.conf
   ```

   Add:
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       ServerAlias www.yourdomain.com
       DocumentRoot /var/www/ak-gym/public
       
       <Directory /var/www/ak-gym/public>
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/ak-gym-error.log
       CustomLog ${APACHE_LOG_DIR}/ak-gym-access.log combined
   </VirtualHost>
   ```

8. **Enable site and restart**
   ```bash
   sudo a2ensite ak-gym.conf
   sudo apache2ctl configtest
   sudo systemctl restart apache2
   ```

9. **Update database configuration**
   ```bash
   sudo nano /var/www/ak-gym/config/database.php
   ```

## Environment Variables

Create `.env` file in root directory:

```env
# Database
DB_HOST=localhost
DB_PORT=3306
DB_USER=gym_user
DB_PASSWORD=secure_password
DB_NAME=gym_management

# Application
APP_ENV=production
APP_URL=https://yourdomain.com

# Email
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password

# Security
SESSION_TIMEOUT=3600
SESSION_COOKIE_SECURE=true
```

## SSL/HTTPS Setup

### Using Let's Encrypt (Free SSL)

1. **Install Certbot**
   ```bash
   sudo apt install certbot python3-certbot-apache
   ```

2. **Generate certificate**
   ```bash
   sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
   ```

3. **Auto-renewal**
   ```bash
   sudo systemctl enable certbot.timer
   sudo systemctl start certbot.timer
   ```

### Update .htaccess

Uncomment in `.htaccess`:
```apache
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## Database Backup & Recovery

### Backup

```bash
# Full backup
mysqldump -u gym_user -p gym_management > gym_backup_$(date +%Y%m%d_%H%M%S).sql

# With gzip compression
mysqldump -u gym_user -p gym_management | gzip > gym_backup_$(date +%Y%m%d_%H%M%S).sql.gz
```

### Restore

```bash
# From SQL file
mysql -u gym_user -p gym_management < gym_backup_20240115_120000.sql

# From gzipped file
gunzip < gym_backup_20240115_120000.sql.gz | mysql -u gym_user -p gym_management
```

### Automated Backups (Cron)

```bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * mysqldump -u gym_user -pYOUR_PASSWORD gym_management | gzip > /backups/gym_backup_$(date +\%Y\%m\%d).sql.gz
```

## Troubleshooting

### 404 Errors
- Ensure mod_rewrite is enabled: `sudo a2enmod rewrite`
- Check .htaccess file is in public directory
- Verify DocumentRoot points to public/ directory

### Database Connection Errors
- Verify database credentials in config/database.php
- Check MySQL service is running
- Ensure database user has correct privileges

### Permission Denied Errors
- Check file ownership: `sudo chown -R www-data:www-data /path/to/app`
- Set correct permissions: `sudo chmod -R 755 /path/to/app`

### Blank Page
- Enable PHP error logging in php.ini
- Check Apache error logs: `tail -f /var/log/apache2/error.log`
- Verify PHP version meets requirements (7.4+)

## Performance Optimization

1. **Enable Gzip compression**
   ```apache
   <IfModule mod_deflate.c>
       AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
   </IfModule>
   ```

2. **Enable caching**
   ```apache
   <IfModule mod_expires.c>
       ExpiresActive On
       ExpiresByType image/jpeg "access plus 30 days"
       ExpiresByType image/gif "access plus 30 days"
       ExpiresByType image/png "access plus 30 days"
       ExpiresByType text/css "access plus 7 days"
       ExpiresByType application/javascript "access plus 7 days"
   </IfModule>
   ```

3. **Use CDN for static files**
   - Consider using CloudFlare or similar service

## Support

For deployment assistance, please contact support or open an issue on GitHub.
