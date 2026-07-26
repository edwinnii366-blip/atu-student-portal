# ATU Student Portal - Offline Progressive Web App

A comprehensive offline-first Progressive Web App (PWA) designed for Accra Technical University students, lecturers, and administrators. The portal works entirely without an internet connection after installation and synchronizes data when connectivity is restored.

## Features

### 1. **Secure Authentication**
- Role-based access control (Admin, Lecturer, Student)
- Password hashing using bcrypt
- Session management with secure tokens
- CSRF protection on all forms
- SQL injection prevention with prepared statements

### 2. **Student Dashboard**
- Personal profile with photo
- Real-time GPA and CGPA calculation
- Credit tracking and balance
- Semester information
- Fee balance display

### 3. **Course Management**
- Course registration with credit-limit validation
- Course catalogue with lecturer allocation
- Prerequisites checking
- Course drop functionality with deadlines

### 4. **Results & Grades**
- Quiz scores
- Mid-semester exam results
- Final exam results
- Automatic GPA/CGPA calculation
- Transcript generation

### 5. **Assignment Management**
- Assignment submissions with offline support
- File uploads (cached locally via IndexedDB)
- Submission status tracking
- Grade viewing
- Deadline tracking

### 6. **Timetable**
- Course schedule display
- Lecturer information
- Venue details
- Semester-based filtering

### 7. **Lecturer Directory**
- Lecturer profiles with photos
- Contact information (email, phone, office)
- Assigned courses
- Office hours

### 8. **Fee Management**
- Payment history
- Outstanding balance tracking
- Payment plans
- Receipts generation

### 9. **Notifications & Announcements**
- System notifications
- Academic announcements
- Payment reminders
- Deadline alerts

### 10. **Admin Dashboard**
- Student management (CRUD operations)
- Lecturer management
- Department management
- Programme management
- Course management
- Results management
- Bulk CSV import from university database
- Payment processing
- System settings

## Technology Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Framework:** Bootstrap 5
- **Offline Storage:** IndexedDB
- **Service Worker:** For offline functionality and caching
- **Server:** Apache (XAMPP)

## Installation & Setup

See [INSTALLATION.md](INSTALLATION.md) for detailed step-by-step instructions.

## Database Schema

See [DATABASE.md](DATABASE.md) for complete schema documentation.

## Security Features

✅ Password Security, Session Management, CSRF Protection, SQL Injection Prevention, XSS Prevention, File Upload Security

## Offline Functionality

- Service Worker for asset caching
- IndexedDB for local data persistence
- Automatic sync when online

## Browser Support

Chrome 50+, Firefox 44+, Safari 11.1+, Edge 15+, Opera 37+

## License

MIT License
