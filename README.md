# Healthcare Management System

A web-based healthcare management system for managing patient appointments, prescriptions, and staff interactions.

## About

This project was completed as part of the Web-Based Information Systems Development module for the MSc Computer Science course at the University of Kent.

## Features

- **Dual Login System**: Separate authentication for patients and staff
- **Appointment Management**: View and delegate appointments to other staff members
- **Prescription Management**: View and delete prescriptions
- **Session Management**: Secure session handling with logout functionality

## Technologies

- **Backend**: PHP with PDO for database operations
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript

## Database Setup

Run the `settingTheDatabase.sql` script to create and populate the required tables:
- Patient
- Staff
- Appointment
- Medication
- Prescription

## Configuration

Update the database connection details in `DBconnect.php`:
```php
$host = 'your_host';
$dbname = 'your_database';
$user = 'your_username';
$pwd = 'your_password';
```

## Usage

1. Access `index.php` to reach the login page
2. Choose either Patient or Staff login
3. Staff members can view appointments and prescriptions, move appointments to colleagues, and delete prescriptions

## Project Structure

- `index.php` - Main login page
- `staff.php` - Staff dashboard
- `delegate.php` - Appointment delegation
- `move.php` - Move appointments
- `delete.php` - Delete prescriptions
- `DBconnect.php` - Database connection handler
- `settingTheDatabase.sql` - Database schema and sample data
- `style.css` - Stylesheet
