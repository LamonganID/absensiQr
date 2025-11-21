# Absensi QR

A Laravel-based attendance system using QR codes for exams.

## Features

- User authentication with Laravel Fortify
- QR code generation for exam attendance
- Proctor management for exams
- Room and subject management
- Attendance tracking
 
## Installation

1. Clone the repository
2. Run `composer install`
3. Run `npm install`
4. Copy `.env.example` to `.env` and configure your database
5. Run `php artisan migrate`
6. Run `php artisan db:seed`
7. Run `php artisan serve`

## Usage

- Register/Login as a user
- Create exams and generate QR codes
- Proctor can scan QR codes for attendance


## Erorror
- Code ExampQr.php  line 42 create