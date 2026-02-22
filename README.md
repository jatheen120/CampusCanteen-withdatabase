# Canteen Management System

A comprehensive and efficient management system for educational institutions or workplace canteens. This application streamlines the food ordering process, inventory management, and user interaction through a modern web-based interface.

## Table of Contents

- [Project Overview](#project-overview)
- [Key Features](#key-features)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Installation Guide](#installation-guide)
- [Database Configuration](#database-configuration)
- [User Interface](#user-interface)

## Project Overview

The Canteen Management System is designed to replace traditional manual ordering processes with a robust digital solution. It provides users with a seamless experience to browse menus, track their nutritional mood, manage orders, and complete transactions securely. The system also includes backend logic for inventory tracking to ensure availability of items.

## Key Features

- **User Authentication**: Secure signup and login system for users to maintain personal profiles and order history.
- **Dynamic Menu Browsing**: A responsive dashboard displaying categorized food items, including special sections for beverages and bakery products.
- **Shopping Cart System**: Integrated cart functionality allowing users to manage their selections before proceeding to checkout.
- **Inventory Management**: Real-time updates to item quantities in the database upon successful orders.
- **Mood-Based Recommendations**: A unique feature that suggests food items based on the user's current mood.
- **Search Functionality**: Advanced search bar for quick access to specific dishes or categories.
- **Profile Management**: Users can view and update their profile details, including order statistics and favorites.
- **Payment Processing**: A streamlined checkout flow for completing food orders.

## Technology Stack

### Frontend

- HTML5 (Semantic Structure)
- Vanilla CSS3 (Custom Design System)
- Vanilla JavaScript (Dynamic UI and Client-side Logic)

### Backend

- PHP (Server-side Scripting)
- PostgreSQL (Relational Database Management)

### Database Integration

- PHP pg_connect for database communication
- Prepared SQL statements for enhanced security

## System Architecture

The application follows a client-server model:

1. **Presentation Layer**: Handles user interaction through HTML/CSS/JS files.
2. **Logic Layer**: Processes user requests and business rules using PHP scripts.
3. **Data Layer**: Manages persistent data such as user credentials, inventory levels, and order records in PostgreSQL.

## Installation Guide

To set up the project locally, follow these steps:

1. **Clone the Repository**:

   ```bash
   git clone [repository-url]
   ```

2. **Web Server Setup**:
   Ensure you have a local server environment like XAMPP, WAMP, or any PHP-enabled server installed.

3. **PostgreSQL Installation**:
   Install PostgreSQL and ensure the service is running on your machine.

4. **Project Deployment**:
   Move the project folder to your server's root directory (e.g., `htdocs` for XAMPP).

5. **Start Server**:
   Access the application via `http://localhost/[project-folder-name]/login.php`.

## Database Configuration

Update the `config.php` file with your local PostgreSQL credentials:

```php
$connection = pg_connect("host=localhost dbname=YOUR_DATABASE_NAME user=YOUR_USERNAME password=YOUR_PASSWORD");
```

### Required Tables

- **Users**: Stores user profile information.
- **Inventory**: Manages stock levels of food items.
- **Item**: Contains details about specific dishes.
- **Orders**: Tracks user transactions and order history.

## User Interface

The system features a clean, professional aesthetic with a sidebar-based navigation system. The interface is designed to be intuitive, allowing users to switch between the dashboard, order history, and profile settings effortlessly.
