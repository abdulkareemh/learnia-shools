# Leen Learning Platform

<div align="center">

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-purple.svg)
![Filament](https://img.shields.io/badge/Filament-4.0-orange.svg)

**An Arabic-first (RTL) e-learning platform built with Laravel 11 and Filament**

</div>

---

## About

**Leen Learning** is an open-source e-learning platform for Arabic-speaking students and educators. Built with Laravel 11 and Filament, it provides course management, video streaming, assessments, and analytics.

### Key Features

**For Students:**
- OTP-based authentication
- Course browsing and enrollment
- HLS video streaming
- Progress tracking
- Exams with automatic scoring
- Course ratings and reviews

**For Teachers:**
- Course and lesson management
- Analytics dashboard
- Student messaging
- Content upload (videos, PDFs)

**For Administrators:**
- User management
- Content moderation
- Platform analytics
- Activity logging
- Session management

---

## Tech Stack

- **Backend**: Laravel 11, Filament PHP 4.0
- **Authentication**: Laravel Sanctum
- **Database**: MySQL/PostgreSQL
- **Cache/Queue**: Redis
- **Storage**: S3/MinIO
- **Testing**: Pest PHP
- **Architecture**: Clean Architecture (Controllers → Services → Repositories → Models)

---

## System Requirements

**Minimum:**
- PHP 8.2+ with extensions (BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PDO, XML, Zip, GD, Redis)
- Composer 2.5+
- Node.js 18+
- MySQL 8.0+ or PostgreSQL 13+
- Redis 6.0+

**Install PHP Extensions (Ubuntu/Debian):**
```bash
sudo apt-get install -y php8.2-cli php8.2-fpm php8.2-mysql php8.2-redis \
    php8.2-gd php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-bcmath
```

---

## Quick Start (Docker)

```bash
# Clone and start
git clone https://github.com/yourusername/leen-learning.git
cd leen-learning
cp .env.example .env
docker-compose up -d

# Setup
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate:fresh --seed
docker-compose exec app php artisan make:filament-user
```

**Access:**
- Application: http://localhost:8000
- Admin Panel: http://localhost:8000/admin
- Teacher Panel: http://localhost:8000/teacher
- MinIO: http://localhost:9001 (minio/minio123)

**Useful Commands:**
```bash
docker-compose logs -f                    # View logs
docker-compose exec app php artisan test  # Run tests
docker-compose down -v                    # Stop and remove all
```

---

## Manual Installation

```bash
# 1. Clone repository
git clone https://github.com/yourusername/leen-learning.git
cd leen-learning

# 2. Install dependencies
composer install
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Configure .env file
# Set database, Redis, and S3 credentials

# 5. Database setup
php artisan migrate:fresh --seed

# 6. Create admin user
php artisan make:filament-user

# 7. Start development server
composer run dev
# Or individually:
# php artisan serve
# php artisan queue:listen
# npm run dev
```

---

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
```
Authorization: Bearer {token}
```

### Key Endpoints

**Authentication:**
```
POST   /auth/register
POST   /auth/verify-otp
POST   /auth/login
POST   /auth/logout
```

**Courses:**
```
GET    /courses
GET    /courses/{id}
POST   /courses/{id}/enroll
```

**Learning:**
```
GET    /my/courses/{id}/lessons
GET    /lessons/{id}/video-url
POST   /lessons/{id}/progress
```

**Exams:**
```
GET    /exams/{id}
POST   /exams/{id}/attempts
POST   /attempts/{id}/submit
```

For complete documentation, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md).

---

## Testing

```bash
composer run test
php artisan test --coverage
```

---

## Security

We take security seriously. Key features:
- OTP authentication
- Single device sessions
- Video watermarking
- Signed URLs
- Activity logging
- RBAC

**Report vulnerabilities:** See [SECURITY.md](SECURITY.md)

---

## Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/name`)
3. Make changes and test (`composer run test`)
4. Format code (`./vendor/bin/pint`)
5. Commit changes (`git commit -m 'Add feature'`)
6. Push to branch (`git push origin feature/name`)
7. Open Pull Request

---

## License

MIT License - see [LICENSE](LICENSE) file.

---

## Links

- [Documentation](docs/)
- [Issues](https://github.com/yourusername/leen-learning/issues)
- [Security Policy](SECURITY.md)

---

<div align="center">

**Made for the Arabic education community**

</div>
