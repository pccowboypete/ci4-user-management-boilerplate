# CI4 User Management Boilerplate

A reusable **CodeIgniter 4 starter project** designed to provide a foundation for applications that require user authentication, user management, and role-based access control.

Instead of building an authentication system from scratch for every project, use this boilerplate as a starting point for your next CodeIgniter application.

## Tech Stack

| Technology | Version |
|---|---|
| PHP | 8.3.37 |
| CodeIgniter | 4.7.6 |
| Bootstrap | 5.x |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Development Environment | XAMPP |

## Features

### Authentication
- User login and logout
- Session-based authentication
- Password hashing using PHP password hashing functions
- Account status validation
- Last login tracking

### User Management
- Create user accounts
- Edit user information
- Assign user roles
- Activate and deactivate account status
- Superadmin-controlled user management

### Role-Based Access Control

Four built-in user roles:

- **Superadmin** – Full access to user management.
- **Admin** – Standard administrative access.
- **Editor** – Access based on assigned permissions.
- **Viewer** – Read-only access based on assigned permissions.

### Password Management
- Change personal password
- Verify current password before changing
- Password confirmation validation
- Password policy enforcement
- Superadmin password assignment for other users

### User Interface
- Bootstrap 5 responsive layout
- Shared header and footer
- Personal dropdown menu
- Bootstrap alerts for success and validation messages
- Clean and reusable page structure

## Project Purpose

This project is intended to serve as a reusable authentication and user management foundation for future CodeIgniter 4 applications.

It can be extended with additional modules such as dashboards, activity logs, reports, settings, and application-specific features.

## Installation

1. Clone or download the repository.
2. Install dependencies using Composer.
3. Create a MySQL database.
4. Configure the database connection in `.env`.
5. Run the database migrations.
6. Start the CodeIgniter development server.

## License

Specify your preferred license before distributing or reusing this project.
