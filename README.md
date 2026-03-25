# Inventory Management System

A comprehensive web-based inventory management system designed for small to medium businesses. Built with PHP MVC architecture, featuring role-based access control, real-time analytics, and advanced security measures.

## 📋 Core Modules

### 1. Product Management
- Complete CRUD operations (Create, Read, Update, Delete)
- Product image upload with validation (JPG, PNG, WEBP, max 2MB)
- Category and supplier linking
- Stock quantity tracking
- Reorder level monitoring
- Price management
- Search functionality
- Soft delete implementation

### 2. Supplier Management
- Full CRUD operations
- Contact information management (person, email, phone, address)
- Duplicate name validation
- Integration with product module
- Supplier count tracking

### 3. Stock Monitoring
- Stock movement tracking (IN/OUT/ADJUSTMENT)
- Transaction logging with user attribution
- Low stock alerts (configurable threshold)
- Out of stock detection
- Recent activity tracking
- Total stock value calculation
- Filter by product and movement type
- Transaction validation (prevents negative stock)

### 4. User Role Management
- **Admin**: Full system access (all CRUD operations)
- **Staff**: Can manage stock movements and view data
- **Viewer**: Read-only access to all modules
- User CRUD operations (Admin only)
- Active/inactive user status
- Username and email uniqueness validation

## ✨ Key Features

### Dashboard Analytics
- Total products count
- Low stock items alert
- Total inventory value (₱)
- Out of stock count
- Total categories
- Total suppliers
- Recent stock activity log (last 10 transactions)
- Low stock list (top 5 items)
- Quick action buttons (Admin only)

### Additional Features
- Category management (CRUD)
- User profile management
- Change password functionality
- Flash messages for user feedback
- Responsive design (mobile-friendly)
- Clean and intuitive UI with Bootstrap 5
- Real-time data updates

## 🔒 Security Features

- **Password Security**: Bcrypt hashing (PASSWORD_DEFAULT)
- **CSRF Protection**: Token-based form validation
- **SQL Injection Prevention**: Prepared statements with PDO
- **XSS Prevention**: Input sanitization and output escaping
- **Role-Based Access Control (RBAC)**: Granular permission system
- **Session Security**: Session regeneration on login
- **Rate Limiting**: Max 5 login attempts per 15 minutes
- **reCAPTCHA Integration**: Bot protection on login
- **Input Validation**: Server-side validation for all forms

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **Architecture**: MVC (Model-View-Controller)
- **Database Access**: PDO (PHP Data Objects)
- **Session Management**: PHP Sessions

## 📁 Project Structure

```
inventory_management_system/
├── App/
│   ├── Config/          # Database configuration
│   ├── Controllers/     # Business logic
│   ├── Core/           # Core framework files (Router, View, DB)
│   ├── Models/         # Database models
│   └── Views/          # UI templates
├── public/
│   ├── bootstrap/      # Bootstrap 5 framework
│   ├── fontawesome/    # Font Awesome icons
│   ├── css/           # Custom styles
│   ├── uploads/       # Product images
│   └── index.php      # Entry point
└── README.md
```

## 🚀 Installation

### Prerequisites
- XAMPP/WAMP/LAMP (Apache + PHP + MySQL)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Edge)

### Setup Steps

1. **Clone or Download Repository**
   ```bash
   git clone <repository-url>
   cd inventory_management_system
   ```

2. **Import Database**
   - Open phpMyAdmin
   - Create new database: `inventory_db`
   - Import `inventory_db.sql` file

3. **Run Application**
   - Start XAMPP/WAMP
   - Navigate to: `http://localhost/inventory_management_system/`

## 👤 Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Staff | staff | staff123 |
| Viewer | viewer | viewer123 |

**⚠️ Important**: Change default password after first login!

## 📊 Database Schema

### Main Tables
- `users` - User accounts and authentication
- `roles` - User role definitions
- `products` - Product information and inventory
- `categories` - Product categories
- `suppliers` - Supplier information
- `stock_movements` - Stock transaction history

## 🎯 Usage Guide

### For Admin Users
1. Manage all products, categories, and suppliers
2. Create and manage user accounts
3. Perform stock movements (IN/OUT/ADJUSTMENT)
4. View comprehensive analytics
5. Access all system features

### For Staff Users
1. View products, categories, and suppliers
2. Perform stock movements
3. View dashboard analytics
4. Update own profile

### For Viewer Users
1. View-only access to all data
2. View dashboard analytics
3. Update own profile



