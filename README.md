# NuSocial - Professional PHP MVC Social Media

NuSocial is a mini-Twitter social media platform built using a professional PHP MVC (Model-View-Controller) architecture. It features a clean separation of concerns, advanced routing, and a robust core system.

## 🚀 Features

- **Authentication**: Secure login and registration system with password hashing.
- **Feed**: Real-time post display with user interactions.
- **Posting**: Create and share thoughts with the community.
- **Interactions**: Like/Unlike posts.
- **Profiles**: Dedicated user profiles showing user-specific posts and information.
- **Clean URLs**: SEO-friendly and readable URLs (e.g., `/login`, `/profile?user_id=1`).

## 📁 Project Structure

```text
nu-social/
├── App/                # Application Core
│   ├── Controllers/    # Request Handlers
│   ├── Models/         # Data Logic & DB Interactions
│   ├── Views/          # UI Templates (HTML/PHP)
│   ├── Core/           # Framework Core (Router, App, Controller, etc.)
│   └── Database/       # DB Connection & Migration Scripts
├── config/             # Configuration Files (App, Database)
├── public/             # Public Entry Point & Assets
│   ├── index.php       # Single Entry Point
│   ├── css/            # Stylesheets
│   └── js/             # Client-side Scripts
├── routes/             # Route Definitions (web.php, api.php)
└── .htaccess           # Root redirection to public/
```

## 🛠️ Setup & Installation

1. **Database Setup**:
   - Ensure you have a MySQL server running (e.g., via XAMPP).
   - Configure your database credentials in `config/database.php`.
   - Run the setup script: 
   ```php
   php App/Database/set_database.php
   ```
   - (Optional) Seed the database with sample data: 
   ```php
   php App/Database/seed_database.php
   ```

2. **Web Server**:
   - Point your web server to the project root.
   - Ensure `mod_rewrite` is enabled in Apache.

## 🏗️ Architecture Highlights

- **Single Entry Point**: All requests are funneled through `public/index.php` for centralized processing.
- **Advanced Routing**: A custom `Router` class handles URL mapping to controllers and methods.
- **Singleton Pattern**: The database connection uses a Singleton pattern to ensure a single connection throughout the request lifecycle.
- **Base Controller**: All controllers extend a base `Controller` providing helper methods for rendering views and redirection.
- **Path Helper**: Centralized management of URLs and file paths to ensure consistency across environments.

---
Built with ❤️ for professional PHP development.
