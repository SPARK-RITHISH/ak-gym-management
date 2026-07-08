# AK Gym Management System

A modern web-based application for automating and simplifying gym operations.

## Features

### For Administrators
- Member registration and management
- Membership plan creation and assignment
- Trainer scheduling and monitoring
- Equipment maintenance tracking
- Payment and revenue management
- Real-time analytics dashboard
- Automated membership expiry notifications

### For Members
- Secure login and profile management
- View membership details and renewal
- Download payment receipts
- QR Code attendance tracking
- Access workout schedules
- BMI and fitness progress tracking

### For Trainers
- Monitor assigned members
- Update workout plans
- Track member progress
- Communication with clients

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache with mod_rewrite

## Project Structure

```
ak-gym-management/
├── config/
│   ├── database.php
│   └── constants.php
├── public/
│   ├── index.php
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   ├── images/
│   └── views/
├── src/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── classes/
├── database/
│   └── schema.sql
├── .gitignore
├── composer.json
├── .htaccess
├── DEPLOYMENT.md
└── README.md
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite
- Composer (optional, for dependency management)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/SPARK-RITHISH/ak-gym-management.git
   cd ak-gym-management
   ```

2. **Configure database**
   - Update `config/database.php` with your MySQL credentials
   - Create a new MySQL database
   - Import the schema: `mysql -u root -p your_database < database/schema.sql`

3. **Set up web server**
   - Point your Apache DocumentRoot to the `public/` directory
   - Enable mod_rewrite: `a2enmod rewrite`

4. **Configure file permissions**
   ```bash
   chmod 755 public/
   chmod 644 public/index.php
   ```

5. **Access the application**
   - Open `http://localhost/ak-gym-management` in your browser

## Deployment

### Deployment to Shared Hosting (cPanel)

1. Create an FTP account in cPanel
2. Upload all files to your public_html directory
3. Update database credentials in `config/database.php`
4. Import database schema via phpMyAdmin
5. Access your domain

### Deployment to Heroku

1. Install Heroku CLI
2. Create a new Heroku app: `heroku create your-app-name`
3. Add MySQL add-on: `heroku addons:create cleardb:ignite`
4. Push to Heroku: `git push heroku main`
5. Run migrations: `heroku run php database/migrate.php`

### Environment Variables

Create a `.env` file (not tracked in git):
```
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password
DB_NAME=gym_management
APP_ENV=production
```

## Default Credentials

- **Admin Username**: admin@akgym.com
- **Admin Password**: Admin@123
- **Demo Member**: member@akgym.com / Member@123
- **Demo Trainer**: trainer@akgym.com / Trainer@123

## API Endpoints

### Authentication
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout
- `POST /api/auth/register` - New member registration

### Members
- `GET /api/members` - List all members
- `POST /api/members` - Create new member
- `GET /api/members/{id}` - Get member details
- `PUT /api/members/{id}` - Update member
- `DELETE /api/members/{id}` - Delete member

### Attendance
- `POST /api/attendance/checkin` - Mark attendance
- `GET /api/attendance/{member_id}` - Get attendance history

### Payments
- `POST /api/payments` - Record payment
- `GET /api/payments/{member_id}` - Get payment history

## Security Features

- Role-based access control (RBAC)
- Password hashing using bcrypt
- SQL injection prevention with prepared statements
- XSS protection with output encoding
- CSRF token validation
- Session management with secure cookies
- Encrypted sensitive data

## Database Schema

Key tables:
- `users` - User accounts (admin, trainers, members)
- `members` - Member profiles
- `memberships` - Membership plans
- `member_subscriptions` - Active subscriptions
- `trainers` - Trainer profiles
- `attendance` - Attendance records
- `payments` - Payment transactions
- `equipment` - Equipment inventory
- `maintenance` - Equipment maintenance logs
- `workouts` - Workout plans
- `classes` - Group fitness classes

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature`
3. Commit changes: `git commit -m 'Add your feature'`
4. Push to branch: `git push origin feature/your-feature`
5. Submit a pull request

## License

MIT License - feel free to use for personal and commercial projects.

## Support

For issues, questions, or suggestions, please open an issue on GitHub.

## Roadmap

- [ ] Mobile app (React Native)
- [ ] AI-powered fitness recommendations
- [ ] Wearable device integration
- [ ] Biometric authentication
- [ ] Cloud deployment (AWS/GCP)
- [ ] Online payment gateway integration
- [ ] Real-time notifications (WebSocket)
- [ ] Advanced analytics and reporting
- [ ] Multi-language support

## Author

Developed by SPARK-RITHISH
