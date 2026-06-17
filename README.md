# KM Dress Shop - E-Commerce Web Application

A modern, full-featured e-commerce platform for a dress shop, built with **PHP (Core)**, **MySQL**, **JavaScript**, and **CSS3**. This project features a responsive frontend for customers and a secure administrative dashboard for shop owners.

## 🚀 Features

### **Customer Interface**
- **Home Page**: Hero banner and featured collections.
- **Product Listing**: Search and advanced filters (Category, Price, Size, Color, Fabric).
- **Product Details**: Multi-angle image gallery with zoom effect and size selection.
- **Review System**: User ratings and reviews with dynamic average scoring.
- **Shopping Cart**: Real-time cart management using PHP Sessions.
- **Checkout**: Secure checkout process with Cash on Delivery (COD).
- **User Profiles**: Order history, status tracking, and profile management.

### **Admin Dashboard (Owner Panel)**
- **Sales Analytics**: Overview of total revenue, orders, products, and users.
- **Product Management**: Complete CRUD functionality with multi-image uploads.
- **Order Tracking**: Manage customer orders and update shipping/delivery status.
- **User Management**: View registered customer data and order counts.
- **Advanced Security**: 
    - One-time admin registration protected by a **Super Key**.
    - Secured settings for credential resets.
    - Password hashing (Bcrypt) and session-based authentication.

## 🛠️ Technology Stack
- **Frontend**: HTML5, CSS3, Vanilla JavaScript, Font Awesome.
- **Backend**: Core PHP 8.x.
- **Database**: MySQL (relational schema).
- **Server**: Apache (XAMPP/WAMP compatible).

## 📂 Project Structure
- `/admin`: Backend management pages.
- `/assets`: CSS and JavaScript files.
- `/database`: SQL schema and seed data.
- `/includes`: Header, Footer, Database connection, and Helper functions.
- `/uploads`: Storage for product and profile images.
- Roots: Main customer-facing pages.

## ⚙️ Setup Instructions
1. **Initialize Database**:
   - Open **phpMyAdmin**.
   - Create a database named `km_dress`.
   - Import the file located at `database/schema.sql` (Final Schema).
2. **Configure Connection**:
   - Ensure `includes/db.php` has your correct MySQL credentials (default: root/no password).
3. **Login**:
   - **Customer**: Register a new account or use any registered email.
   - **Admin**: Visit `/admin`. If no admin exists, use the **Super Key** (`KM_SHOP_2026`) on the registration page.

---
*Created as a College Project for Web Development.*
