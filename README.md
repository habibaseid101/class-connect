# Class Connect – Academic and Student Community Portal

## 1. About the Project

Class Connect is a web-based academic and student community portal designed for G3SE (G3IT) students.

The platform provides a centralized place where students can access academic resources, university announcements, events, educational articles, and student activities.

It also provides an administrator dashboard where authorized administrators can manage and publish portal content.

## 2. Project Objectives

- Provide easy access to courses and learning materials.
- Share academic announcements and university news.
- Inform students about upcoming events and festivals.
- Provide a gallery of university and student activities.
- Share useful educational articles.
- Provide a secure administration system for managing website content.

## 3. Main Features

### Student Features
1. Home Page
2. Student Dashboard
3. Courses and Learning Materials
4. Announcements and News
5. Events and Festivals
6. Photo Gallery
7. Educational Articles

### Administrator Features
1. Administrator Login
2. Administrator Dashboard
3. Manage Courses and Learning Materials
4. Manage Announcements
5. Manage Events
6. Manage Educational Articles
7. Manage Photo Gallery

## 4. Technologies Used

- HTML5 – Website structure
- CSS3 – Website design and styling
- JavaScript – Interactive functionality
- PHP – Server-side programming
- MySQL – Database management
- Git – Version control
- GitHub – Source code hosting and project management
- GitHub Actions – Automated PHP syntax checking
- XAMPP – Local development environment

## 5. Project Folder Structure

```text
class-connect/
│
├── .github/
│   └── workflows/
│       └── php.yml
│
├── admin/
│   ├── dashboard.php
│   ├── courses.php
│   ├── announcements.php
│   ├── events.php
│   ├── articles.php
│   └── gallery.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
│
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── index.php
├── login.php
├── dashboard.php
├── courses.php
├── announcements.php
├── events.php
├── articles.php
├── gallery.php
├── logout.php
└── README.md
```

## 6. Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into the XAMPP `htdocs` directory.
4. Create the Class Connect database using phpMyAdmin.
5. Configure the database connection in `config/database.php`.
6. Open a web browser.
7. Visit:

http://localhost/class-connect/

## 7. Administrator

The administrator is responsible for managing academic and community content through the administration dashboard.

Only authorized administrators should be able to access administrative functions.

## 8. Project Status

Currently under development.

## 9. Developer

Habiba Seid

## 10. Purpose

This project is developed for academic purposes to support communication, academic resource sharing, and student community activities.

## 11. License

Developed for educational purposes.
