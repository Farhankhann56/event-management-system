# GDC Events Portal — Event Management System

An event management system built with PHP and MySQL, with public event pages,
a user dashboard and an admin panel.

## Features

- **Public:** home page, events listing and event details
- **Users:** signup, login, dashboard, registrations, profile and tickets
- **Admin:** manage events, categories and users, view registrations

## Tech Stack

PHP (PDO), MySQL, HTML, CSS, JavaScript

## Project Structure

```
event-management-system/
│
├── index.php               ← Home page (public)
├── events.php              ← All events listing (public)
├── events-details.php      ← Event detail page (public)
├── login.php               ← User login
├── signup.php              ← User registration
│
├── admin/
│   ├── dashboard.php       ← Admin dashboard
│   ├── events.php          ← Manage events
│   ├── categories.php      ← Manage categories
│   ├── registrations.php   ← View registrations
│   ├── users.php           ← Manage users
│   └── login.php           ← Admin login
│
├── user/
│   ├── dashboard.php       ← User dashboard
│   ├── my-registrations.php← User's registrations
│   ├── profile.php         ← User profile
│   └── ticket.php          ← View/download ticket
│
├── assets/
│   ├── css/
│   │   ├── global.css      ← Shared CSS (sidebar, topbar, buttons, modals)
│   │   ├── admin.css       ← Admin panel specific styles
│   │   ├── user.css        ← User dashboard specific styles
│   │   ├── auth.css        ← Admin login page styles
│   │   ├── base.css        ← Public pages base (navbar, inputs)
│   │   ├── style.css       ← Home page styles
│   │   ├── login.css       ← Login page styles
│   │   ├── signup.css      ← Signup page styles
│   │   ├── events.css      ← Events listing styles
│   │   └── events-details.css ← Event detail styles
│   │
│   ├── js/
│   │   ├── global.js       ← Shared JS (sidebar toggle, toast, modal close)
│   │   ├── admin.js        ← Admin panel JS (CRUD modals, filters, etc.)
│   │   ├── user.js         ← User dashboard JS (registrations, profile tabs)
│   │   ├── script.js       ← Public pages JS (countdown, scroll animations)
│   │   ├── events.js       ← Events page JS
│   │   └── events-details.js ← Event detail JS
│   │
│   ├── images/             ← Upload images here
│   └── uploads/            ← User/event image uploads go here
│
└── includes/
    └── db.php              ← Database connection (PDO)
```

## Setup Instructions

### 1. XAMPP/WAMP Setup
- Copy this folder to `htdocs/` (XAMPP) or `www/` (WAMP)
- Start Apache + MySQL

### 2. Database Setup
- Open phpMyAdmin
- Create database: `gdc_events_portal`
- Import the SQL file from `database/gdc_events_portal.sql`
- Copy `includes/db.example.php` to `includes/db.php` and add your credentials

### 3. Access
- Public site: `http://localhost/event-management-system/`
- Admin panel: `http://localhost/event-management-system/admin/login.php`
- User login: `http://localhost/event-management-system/login.php`

## CSS Structure Logic
- **global.css** — sidebar, topbar, buttons, modals, tables, forms → ALL dashboard pages
- **admin.css** — admin-specific components → admin pages only
- **user.css** — user-specific components → user pages only
- **Page-specific CSS** — events.css, events-details.css etc → that page only

## JS Structure Logic
- **global.js** — sidebar toggle, toast, modal close, password toggle → all pages
- **admin.js** — CRUD modals, filters, emoji picker → admin pages only
- **user.js** — registration filter, profile tabs, ticket download → user pages only
- **script.js** — countdown timers, scroll animations → public pages only