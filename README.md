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
- Secure password hashing using PHP password hashing functions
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

- **Superadmin** – Access to user management.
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
- Success and validation alerts
- Clean and reusable page structure

## Default Superadmin Account

The included database backup comes with a preconfigured Superadmin account.

| Field | Value |
|---|---|
| Username | `dev.superadmin` |
| Password | `Super123!` |
| Role | Superadmin |

**Important:** Change the default password immediately after your first login. Do not use these credentials in a production environment.

## Database Backup

A prefilled MySQL database backup is included in the root directory of this repository.

**Filename:** `ci4-user-management-boilerplate-db.sql`

The backup includes the database structure and initial Superadmin account.

### Importing the Database

1. Open phpMyAdmin.
2. Create a new MySQL database.
3. Select the newly created database.
4. Open the Import tab.
5. Select `ci4-user-management-boilerplate-db.sql` from the project root.
6. Click Import.

## Installation

1. Clone or download the repository.
2. Install dependencies using Composer:

   `composer install`

3. Create a MySQL database or import the included SQL backup.
4. Configure the database connection in `.env`.
5. Start the CodeIgniter development server:

   `php spark serve`

6. Open `http://localhost:8080` in your browser.

**Note:** If you imported the included SQL backup, do not run migrations against the already populated database unless you have verified which migrations remain pending.

## Project Structure

The project follows the standard CodeIgniter 4 application structure:

- `app/Controllers` – Application controllers
- `app/Models` – Database models
- `app/Views` – Application views and layouts
- `app/Filters` – Authentication and access control filters
- `app/Libraries` – Reusable application libraries
- `app/Database/Migrations` – Database migration files
- `public` – Public assets and application entry point

## Project Purpose

This project is intended to serve as a reusable authentication and user management foundation for future CodeIgniter 4 applications.

It can be extended with additional modules such as dashboards, activity logs, reports, settings, and application-specific features.

## License

Specify your preferred license before distributing or reusing this project.
