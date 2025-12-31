## 🏥 Hospital Management System (HMS)
A full-featured Hospital Management System built with Laravel, designed to streamline doctor, patient, appointment, and staff management.

## 📸 Screenshots & Demo

## ✨ Features
👨‍⚕️ Doctors Management    
Add new doctors with detailed profiles (add_doctor)

View all doctors in organized layout (view_doctor)

Update doctor information (update_doctor)

Delete/archive doctor records

Real-time statistics and analytics

Total doctors count

Total patients count

Appointment overview

System health monitoring


👤 User Dashboard
Personal appointment management

View upcoming appointments

Appointment history

Doctor availability checking


📅 Appointment System
Book appointments with doctors

Cancel/reschedule appointments

Appointment reminders

Calendar view


🔐 Authentication & Security
Laravel Authentication system

Role-based access control (Admin/User)

Secure password hashing

Session management


## 🛠️ Tech Stack
Backend
Laravel 12 - PHP framework
MySQL - Database
Eloquent ORM - Database management
Laravel Breeze - Authentication scaffolding


Frontend
Blade Templates - Server-side rendering
dashboard.blade.php
maindesign.blade.php (Main layout)
JavaScript - Interactive functionality
Bootstrap 5 - Responsive design framework
CSS3 - Custom styling
Chart.js - Dashboard charts (if used)


Development Tools
Composer - PHP dependency management
Git - Version control
Appointment overview



## 🚀 Installation & Setup
Follow these steps to run the project locally:

1. Clone the Repository
bash
git clone https://github.com/samijanghori/hospital-management-system.git
cd hospital-management-system


2. Install Dependencies
bash
composer install
npm install

4. Environment Configuration
bash
cp .env.example .env
php artisan key:generate


5. Database Setup
Create a MySQL database
Update .env file with database credentials:


5. Run Migrations & Seeders
bash
php artisan migrate
php artisan db:seed

6. Compile Assets
bash
npm run dev

# or for production: npm run build
7. Start Development Server
bash
php artisan serve
Visit http://localhost:8000 in your browser.


## 👥 Default Accounts
Admin Account
Email: asad@gmail.com

Password: 123456

User Account
Email: hamedhamed@gmail.com
Password: 12345678

🔧 Key Functionalities Explained
Admin Features
Doctor Management: Full CRUD operations for doctors
Dashboard Analytics: Real-time statistics and charts
User Management: View and manage system users
System Configuration: Basic system settings
User Features
Appointment Booking: Book appointments with available doctors
Profile Management: Update personal information
Appointment History: View past and upcoming appointments

Doctor Search: Find doctors by specialization
System health monitoring
