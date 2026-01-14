# NuSocial (MVC Version)

A simple social media application built with PHP using a custom MVC architecture, Namespaces, and no external frameworks.

## Requirements
- PHP 7.4 or higher
- MySQL / MariaDB
- Apache Web Server (with `mod_rewrite` enabled)

## Installation

1.  **Clone/Download** the project to your web server directory (e.g., `htdocs/nu-social`).

2.  **Database Setup**:
    - Make sure your MySQL server is running.
    - Open `App/Models/Database.php` and check the credentials (default: `root`, no password).
    - Run the setup script from the terminal:
      ```bash
      php set_database.php
      php seed_database.php
      ```

3.  **Web Server Configuration**:
    - Ensure your web server points to the project root.
    - The `.htaccess` files protect the `App/` directory.
    - All requests are routed through `index.php`.

## Directory Structure
- `App/`
    - `Controllers/`: Handle page logic (e.g., `AuthController`, `PostController`).
    - `Models/`: Database interactions (e.g., `User`, `Post`).
    - `Views/`: HTML templates.
- `public/`: (Optional) Static assets like CSS/JS.
- `index.php`: Main entry point and router.
- `autoload.php`: Custom class autoloader.

## Usage
- Navigate to `http://localhost/nu-social/` (or your configured URL).
- Register a new account or login with seeded credentials (e.g., `ahmed` / `password123`).
- Post updates, like posts, and view your profile.
