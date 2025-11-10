# 🎓 E-Learning App - Learning Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-8.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-7.3%2B-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/Status-Active-brightgreen.svg" alt="Status">
</p>

<p align="center">
  <strong>Comprehensive digital learning platform for school education systems</strong>
</p>

---

## 📋 About Project

**E-Learning App** is a **Learning Management System (LMS)** built on Laravel 8, specifically designed for school education systems. This application provides a complete digital learning solution with modern features for classroom management, assessment, and communication.

## ✨ Key Features

### 🏫 Academic Management
- **Virtual Classroom** - Digital classroom with video conference
- **Subject Management** - Curriculum and competency management
- **Lesson Planning (RPP)** - Structured learning planning
- **Class System** - Student grouping and class management

### 📚 Learning System
- **Learning Materials** - Upload and distribute digital teaching materials
- **Digital Assignments** - Knowledge and skill assessment
- **Interactive Quiz** - Quiz system with various question types
- **Semester Assessment** - Comprehensive evaluation with detailed reports

### 📱 Digital Attendance
- **QR Code Attendance** - Attendance system with QR code
- **Real-time Tracking** - Real-time attendance monitoring
- **Attendance Reports** - Export attendance data in various formats

### 💬 Communication & Notifications
- **WhatsApp Broadcast** - WhatsApp notification integration
- **Announcement System** - School information broadcast
- **Real-time Notifications** - Instant notifications for important updates

### 📊 Reports & Analytics
- **Dashboard Analytics** - Performance statistics and charts
- **Excel/PDF Export** - Reports in various formats
- **Activity Monitoring** - User activity tracking

## 🏗️ Architecture & Technology

### Backend Stack
- **Framework**: Laravel 8.x
- **Database**: MySQL with structured migrations
- **Authentication**: Laravel Sanctum + Spatie Permission
- **API**: RESTful API with Laravel Sanctum

### Frontend Stack
- **Templates**: Blade with Bootstrap 5
- **JavaScript**: Modular JavaScript with DataTables
- **Icons**: Boxicons for UI consistency
- **Responsive**: Mobile-first design approach

### Package Dependencies
```json
{
  "barryvdh/laravel-dompdf": "PDF generation",
  "maatwebsite/excel": "Excel import/export",
  "simplesoftwareio/simple-qrcode": "QR Code generation",
  "spatie/laravel-permission": "Role & Permission management",
  "yajra/laravel-datatables-oracle": "Interactive DataTables",
  "mtvs/eloquent-hashids": "Secure URL encoding"
}
```

## 👥 Role & Permission System

### 🔐 Role Hierarchy
```
Developer (Super Admin)
├── Administrator (System Admin)
├── Teacher
└── Student
```

### 🎯 Permission System
- **Role-based Access Control** - Different access based on user roles
- **Granular Permissions** - Detailed access control
- **Security First** - Guaranteed data security

## 🚀 Quick Start

### Prerequisites
- PHP 7.3 or higher
- MySQL 5.7 or higher
- Composer
- Node.js & NPM

### Installation
```bash
# Clone repository
git clone https://github.com/your-username/e-learning-app.git
cd e-learning-app

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Serve application
php artisan serve
```

### Default Seeder for Development Login Credentials
```
Administrator:
- Username: admin
- Password: 1234

Teacher:
- Username: suyono
- Password: guru

Student:
- Username: ridho
- Password: siswa
```

## 🐳 Docker Setup

### Prerequisites
- Docker & Docker Compose
- MySQL/MariaDB database (external or separate container)
- Port 8080 available

### Quick Start with Docker
```bash
# 1. Copy environment file for Docker
cp env.example .env

# 2. Edit .env file and configure:
#    - DB_HOST: use host.docker.internal (Docker Desktop) or host IP (Linux)
#    - DB_DATABASE, DB_USERNAME, DB_PASSWORD: match your database settings
#    - APP_URL: http://localhost:8080
#    - ASSET_URL: if using SSL/HTTPS, set to https://your-domain.com, otherwise leave empty or use http
#    - Email configuration and others as needed

# 3. Build and run container
docker compose build
docker compose up -d

# 4. Setup application (enter container)
docker compose exec app sh

# 5. Inside the container, run:
php artisan migrate
php artisan db:seed

# 6. Access application in browser
# http://localhost:8080 (or adjust as your domain configuration)
```

### Docker Configuration Details
- **Container Name**: `elearning-app`
- **Port Mapping**: `8080:80` (host:container)
- **PHP Version**: 8.0-FPM with Alpine Linux
- **Web Server**: Nginx
- **Process Manager**: Supervisor
- **Storage Volumes**: 
  - `./storage` → Laravel storage
  - `./public/storages` → File uploads
  - `./public/quiz-answers` → Quiz answers

### Docker Commands
```bash
# View logs
docker compose logs -f app

# Stop container
docker compose down

# Restart container
docker compose restart

# Rebuild container (after Dockerfile changes)
docker compose build --no-cache
docker compose up -d

# Enter container
docker compose exec app sh

# Optimize for production
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### Database Configuration for Docker
The application uses an external database. Ensure:
- Database is running and accessible
- For Docker Desktop: use `host.docker.internal` as `DB_HOST`
- For Linux: use host IP or `172.17.0.1` as `DB_HOST`
- Ensure firewall allows connections from container to database

### Troubleshooting Docker
```bash
# Check container status
docker compose ps

# Check logs for errors
docker compose logs app

# Fix permission issues
sudo chown -R $USER:$USER storage/
sudo chmod -R 755 storage/
```

For complete Docker documentation, see [docker/README.md](docker/README.md)

## 📁 Project Structure

```
e-learning-app/
├── app/
│   ├── Http/Controllers/     # Controllers for all features
│   ├── Models/              # Eloquent models with relationships
│   ├── Exports/             # Excel/PDF export functionality
│   ├── Imports/             # Data import management
│   └── Mail/                # Email notification system
├── database/
│   ├── migrations/          # Database schema migrations
│   └── seeders/            # Data seeding for development
├── resources/views/         # Blade templates with layout
├── routes/
│   ├── web.php             # Web routes with middleware
│   └── api.php             # API endpoints
├── public/
│   ├── assets/             # CSS, JS, images
│   └── mods/               # Custom JavaScript modules
└── docs/                   # Documentation
```

### Dashboard Overview
- **Admin Dashboard** - System overview and user management
- **Teacher Dashboard** - Class management and student tracking  
- **Student Dashboard** - Course enrollment and assignment tracking

### Key Features
- **Virtual Classroom** - Video conference interface
- **Assignment Management** - Knowledge & skill assessment
- **Attendance System** - QR code based attendance
- **Reporting System** - Comprehensive analytics

## 🔧 Development

### Code Standards
- **PSR-12** coding standards
- **Laravel Best Practices** - Controller, Model, Route conventions
- **English Naming** - All variables, functions, classes in English
- **Modular JavaScript** - Custom modules in `public/mods/`

### Database Conventions
- **Table Names**: plural, snake_case (e.g., `users`, `student_classes`)
- **Column Names**: snake_case (e.g., `user_id`, `created_at`)
- **Foreign Keys**: `{table}_id` (e.g., `user_id`, `course_id`)

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - Amazing PHP framework
- [Bootstrap](https://getbootstrap.com) - Frontend framework
- [Spatie](https://spatie.be) - Laravel packages
- [DataTables](https://datatables.net) - Interactive tables

---
