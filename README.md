# 🎓 E-Learning App - Learning Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-8.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-7.3%2B-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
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

### Default Login Credentials
```
Administrator:
- Email: admin@school.com
- Password: password

Teacher:
- Email: teacher@school.com  
- Password: password

Student:
- Email: student@school.com
- Password: password
```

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

## 🎨 Screenshots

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

## 📈 Roadmap

### Version 2.0 (Planned)
- [ ] Mobile App (React Native)
- [ ] Advanced Analytics Dashboard
- [ ] AI-powered Learning Recommendations
- [ ] Integration with External LMS
- [ ] Multi-language Support

### Version 1.1 (In Progress)
- [ ] Enhanced Video Conference Features
- [ ] Advanced Quiz Types
- [ ] Improved Mobile Responsiveness
- [ ] Performance Optimizations

## 🤝 Contributing

Contributions are very welcome! Please:

1. Fork this repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the [MIT License](https://opensource.org/licenses/MIT) - see the [LICENSE](LICENSE) file for details.

## 📞 Support

If you have any questions or need help:

- 📧 Email: support@e-learning-app.com
- 🐛 Issues: [GitHub Issues](https://github.com/your-username/e-learning-app/issues)
- 📖 Documentation: [Wiki](https://github.com/your-username/e-learning-app/wiki)

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - Amazing PHP framework
- [Bootstrap](https://getbootstrap.com) - Frontend framework
- [Spatie](https://spatie.be) - Laravel packages
- [DataTables](https://datatables.net) - Interactive tables

---

<p align="center">
  Made with ❤️ for Indonesian education
</p>
