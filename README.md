# 🏥 Old Home Management System

> A comprehensive web-based platform for managing elderly care facilities, connecting staff, family members, and administrators for better care coordination.

[![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Installation](#installation)
- [User Roles](#user-roles)
- [Screenshots](#screenshots)
- [Database Schema](#database-schema)
- [API Documentation](#api-documentation)
- [Security](#security)
- [Contributing](#contributing)
- [License](#license)

---

## 🎯 Overview

The **Old Home Management System** is a full-featured web application designed to streamline operations in elderly care facilities. It provides a centralized platform for managing elderly members, staff schedules, medical records, daily activities, and family communication.

### Why This Project?

In today's busy lifestyle, families often cannot be physically present to monitor their elderly relatives. This system bridges that gap by providing:

- ✅ **Real-time Health Monitoring** - Family members can check vital signs and health updates remotely
- ✅ **Activity Tracking** - View daily routines, meals, and social activities
- ✅ **Medical Records** - Centralized health records with medication tracking
- ✅ **Staff Management** - Efficient duty assignment and attendance tracking
- ✅ **Donation Transparency** - Track financial contributions and their usage
- ✅ **Emergency Alerts** - Instant notifications for critical health conditions

---

## ✨ Features

### 👨‍💼 Admin Panel
- **User Management**: Complete control over staff, family, and donor accounts
- **Elderly Management**: Register, update, and monitor all residents
- **Staff Scheduling**: Assign duties, manage shifts, track attendance
- **Medical Records**: View and maintain comprehensive health records
- **Activity Planning**: Schedule daily routines, meals, and events
- **Donation Tracking**: Monitor financial contributions with full transparency
- **Report Generation**: Generate health, performance, and financial reports
- **Role-Based Access**: Granular permission system

### 👨‍⚕️ Staff Panel
- **Resident Information**: Access medical history and care plans
- **Health Updates**: Record vital signs, medications, checkups
- **Activity Management**: Update meal schedules, track participation
- **Emergency Reporting**: Quick alerts for critical situations
- **Daily Logs**: Document observations and care activities

### 💰 Donor Panel
- **Easy Donations**: Multiple payment options (online/offline)
- **Contribution History**: Complete record of past donations
- **Impact Reports**: See how donations are being used
- **Receipts**: Automatic receipt generation
- **Acknowledgments**: Appreciation messages and updates

### 👨‍👩‍👧 Family Member Portal
- **Registration**: Add elderly relatives with complete details
- **Daily Monitoring**: View real-time schedules and activities
- **Health Dashboard**: Access medical reports and vital signs
- **Medication Tracking**: See current medications and schedules
- **Visit Scheduling**: Request appointments and virtual meetings
- **Smart Notifications**: Alerts for health updates, activities, emergencies
- **Communication**: Direct messaging with staff

---

## 🛠️ Technology Stack

### Backend
- **PHP 7.4+** - Server-side programming
- **MySQL 5.7+** - Database management
- **XAMPP** - Local development server

### Frontend
- **HTML5** - Structure
- **CSS3** - Styling with responsive design
- **JavaScript (ES6+)** - Client-side interactivity
- **Bootstrap** (optional) - UI framework

### Development Tools
- **Visual Studio Code** - Code editor
- **phpMyAdmin** - Database administration
- **Git** - Version control
- **Postman** - API testing

---

## 📥 Installation

### Prerequisites

Before you begin, ensure you have:
- XAMPP (includes Apache, MySQL, PHP)
- Modern web browser
- Text editor (VS Code recommended)

### Quick Start (15 minutes)

#### 1. Install XAMPP
```bash
# Download from: https://www.apachefriends.org/
# Install to default location: C:\xampp
```

#### 2. Clone/Download Project
```bash
# Option 1: Clone repository
git clone https://github.com/yourusername/old-home-management.git

# Option 2: Download ZIP and extract
# Extract to: C:\xampp\htdocs\old_home_management
```

#### 3. Create Database
1. Start XAMPP Control Panel
2. Start **Apache** and **MySQL**
3. Open browser: `http://localhost/phpmyadmin`
4. Create database: `old_home_management`
5. Import SQL file: `old_home_management_schema.sql`

#### 4. Configure Database Connection
Edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Usually empty for XAMPP
define('DB_NAME', 'old_home_management');
```

#### 5. Launch Application
```
Open browser: http://localhost/old_home_management/login.php
```

### Default Login Credentials

**Admin Account:**
- Email: `admin@oldhome.com`
- Password: `admin123`

⚠️ **Important**: Change the default password immediately after first login!

---

## 👥 User Roles

### 1. Admin
**Full system control with access to:**
- All user management
- Complete elderly member database
- Staff scheduling and performance
- Medical record oversight
- Financial reporting
- System configuration

### 2. Staff
**Daily operations including:**
- Assigned elderly care
- Health record updates
- Activity completion tracking
- Emergency reporting
- Work schedule viewing

### 3. Donors
**Contribution management:**
- Make donations
- View history
- Download receipts
- Impact reports

### 4. Family Members
**Remote monitoring:**
- Daily activity viewing
- Health status tracking
- Medical reports access
- Visit scheduling
- Real-time notifications

---

## 📊 Database Schema

### Core Tables

**User Management:**
- `users` - Authentication (email, password, role)
- `admins` - Administrator details
- `staff` - Staff member information
- `family_members` - Family contact details
- `donors` - Donor profiles

**Elderly Care:**
- `elderly_members` - Resident information
- `elderly_family_relation` - Family connections
- `medical_records` - Health history
- `medications` - Current medications
- `health_vitals` - Vital signs tracking

**Operations:**
- `activity_schedules` - Daily activities
- `meal_schedules` - Meal planning
- `staff_duties` - Work assignments
- `staff_attendance` - Attendance tracking
- `donations` - Financial contributions

**Communication:**
- `notifications` - System alerts
- `emergency_alerts` - Critical notifications
- `appointments` - Visit scheduling
- `system_logs` - Audit trail

### Database Diagram
```
┌─────────────┐     ┌──────────────────┐     ┌─────────────────┐
│    Users    │────▶│ Elderly Members  │◀────│ Family Members  │
└─────────────┘     └──────────────────┘     └─────────────────┘
      │                      │                         │
      ▼                      ▼                         ▼
┌─────────────┐     ┌──────────────────┐     ┌─────────────────┐
│    Staff    │     │ Medical Records  │     │  Appointments   │
└─────────────┘     └──────────────────┘     └─────────────────┘
      │                      │
      ▼                      ▼
┌─────────────┐     ┌──────────────────┐
│Staff Duties │     │   Medications    │
└─────────────┘     └──────────────────┘
```

---

## 🔌 API Documentation

### Authentication Endpoints

**Login**
```http
POST /api/login.php
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "user_id": 1,
  "role": "admin",
  "token": "jwt_token_here"
}
```

**Register Family Member**
```http
POST /api/register_family.php
Content-Type: application/json

{
  "email": "family@example.com",
  "password": "SecurePass123",
  "full_name": "John Doe",
  "phone": "555-0123",
  "address": "123 Main St"
}
```

### Elderly Management

**Get Elderly Member**
```http
GET /api/elderly/get.php?id=1

Response:
{
  "elderly_id": 1,
  "full_name": "Jane Smith",
  "age": 75,
  "room_number": "101",
  "health_status": "Stable",
  "medications": [...]
}
```

**Update Health Vitals**
```http
POST /api/vitals/add.php
Content-Type: application/json

{
  "elderly_id": 1,
  "blood_pressure": "120/80",
  "heart_rate": 72,
  "temperature": 98.6,
  "blood_sugar": 110
}
```

---

## 🔒 Security

### Implemented Security Measures

✅ **Password Hashing**: All passwords hashed using `password_hash()` with bcrypt
✅ **SQL Injection Prevention**: Prepared statements for all database queries
✅ **XSS Protection**: Input sanitization with `htmlspecialchars()`
✅ **CSRF Protection**: Token-based form validation
✅ **Session Management**: Secure session configuration
✅ **Role-Based Access Control**: Authorization checks on every page
✅ **Input Validation**: Server-side validation for all user inputs
✅ **Audit Logging**: Complete activity tracking

### Security Best Practices

```php
// Password Hashing
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Prepared Statements
$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

// Input Sanitization
$name = sanitize_input($_POST['name']);

// Session Security
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => true,
    'cookie_samesite' => 'Strict'
]);
```

---

## 📁 Project Structure

```
old_home_management/
│
├── admin/                      # Admin panel
│   ├── dashboard.php
│   ├── elderly_management.php
│   ├── staff_management.php
│   ├── reports.php
│   └── includes/
│       ├── header.php
│       └── sidebar.php
│
├── staff/                      # Staff panel
│   ├── dashboard.php
│   ├── health_records.php
│   ├── activities.php
│   └── includes/
│
├── family/                     # Family portal
│   ├── dashboard.php
│   ├── daily_schedule.php
│   ├── health_monitoring.php
│   ├── appointments.php
│   └── includes/
│
├── donor/                      # Donor panel
│   ├── dashboard.php
│   ├── donate.php
│   ├── history.php
│   └── includes/
│
├── assets/                     # Static files
│   ├── css/
│   │   ├── style.css
│   │   └── responsive.css
│   ├── js/
│   │   ├── main.js
│   │   └── validation.js
│   └── images/
│
├── uploads/                    # User uploads
│   ├── elderly/
│   ├── documents/
│   └── receipts/
│
├── includes/                   # Shared files
│   ├── functions.php
│   └── helpers.php
│
├── config.php                  # Database config
├── login.php                   # Login page
├── index.php                   # Landing page
├── old_home_management_schema.sql
├── README.md
└── LICENSE
```

---

## 🧪 Testing

### Manual Testing Checklist

**User Authentication:**
- [ ] Admin can login
- [ ] Staff can login
- [ ] Family members can register and login
- [ ] Donors can register and login
- [ ] Invalid credentials rejected
- [ ] Session timeout works

**Elderly Management:**
- [ ] Admin can add elderly member
- [ ] View elderly details
- [ ] Update information
- [ ] Link with family members
- [ ] Search functionality works

**Health Records:**
- [ ] Staff can add vitals
- [ ] Medical records are created
- [ ] Medications tracked
- [ ] Family can view health data

**Activities:**
- [ ] Daily schedules created
- [ ] Activities completed/tracked
- [ ] Meal schedules work
- [ ] Notifications sent

---

## 🚀 Deployment

### Production Checklist

- [ ] Change default admin password
- [ ] Update database credentials
- [ ] Enable HTTPS/SSL
- [ ] Configure email settings
- [ ] Set up automated backups
- [ ] Configure error logging
- [ ] Test all user roles
- [ ] Security audit completed
- [ ] Performance optimization
- [ ] Documentation updated

### Hosting Requirements

**Minimum Server Requirements:**
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache 2.4+
- 512MB RAM
- 1GB disk space
- SSL certificate (recommended)

---

## 📈 Roadmap

### Version 2.0 (Planned Features)
- [ ] Mobile app (iOS/Android)
- [ ] Video calling for virtual visits
- [ ] AI-powered health insights
- [ ] Multi-language support
- [ ] Advanced analytics dashboard
- [ ] Integration with medical devices
- [ ] Automated medication reminders
- [ ] Telemedicine integration

---

## 🤝 Contributing

We welcome contributions! Here's how you can help:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add comments for complex logic
- Test before submitting PR
- Update documentation

---

## 📞 Support

### Getting Help

- **Documentation**: See `PROJECT_DOCUMENTATION.md`
- **Quick Start**: See `QUICK_START_GUIDE.md`
- **Issues**: Submit via GitHub Issues
- **Email**: support@oldhome.com
- **FAQ**: Check Wiki section

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

```
MIT License

Copyright (c) 2025 Old Home Management System

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files...
```

---

## 👏 Acknowledgments

- **Icons**: Font Awesome
- **UI Components**: Bootstrap
- **Inspiration**: Real-world elderly care facilities
- **Testing**: Alpha testers from ABC Elderly Care Home
- **Contributors**: All amazing developers who contributed

---

## 📊 Project Statistics

![GitHub Stars](https://img.shields.io/github/stars/yourusername/old-home-management)
![GitHub Forks](https://img.shields.io/github/forks/yourusername/old-home-management)
![GitHub Issues](https://img.shields.io/github/issues/yourusername/old-home-management)
![GitHub License](https://img.shields.io/github/license/yourusername/old-home-management)

---

## 🌟 Star History

[![Star History Chart](https://api.star-history.com/svg?repos=yourusername/old-home-management&type=Date)](https://star-history.com/#yourusername/old-home-management&Date)

---

**Made with ❤️ for better elderly care**

---

## Quick Links

- [Installation Guide](#installation)
- [User Manual](docs/USER_MANUAL.md)
- [API Documentation](docs/API.md)
- [Database Schema](docs/DATABASE.md)
- [Security Guide](docs/SECURITY.md)
- [Contributing Guidelines](CONTRIBUTING.md)
- [Changelog](CHANGELOG.md)

---

*For detailed implementation guide, see [PROJECT_DOCUMENTATION.md](PROJECT_DOCUMENTATION.md)*
*For quick setup, see [QUICK_START_GUIDE.md](QUICK_START_GUIDE.md)*
