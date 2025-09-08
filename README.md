# Dairy Product Management System

A complete PHP-based dairy product management system with user and admin functionality.

## Features

### User Features
- User registration and login
- Product browsing with search and filter
- Shopping cart management
- Order placement and tracking
- Profile management
- Product selling capabilities

### Admin Features
- Admin dashboard with analytics
- Complete product management (CRUD)
- Category management
- Order management with status updates
- User management
- Inventory tracking and low stock alerts

## Installation

1. **Setup XAMPP**
   - Install and start XAMPP
   - Start Apache and MySQL services

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `dairy_product`

3. **Setup Project**
   - Extract project files to `htdocs/dairy_product/`
   - Run database setup: Execute `scripts/database_setup.sql` in phpMyAdmin
   - Insert sample data: Visit `http://localhost/dairy_product/scripts/run_sample_data.php`

4. **Set Permissions**
   - Ensure `uploads/products/` folder is writable
   - Set appropriate file permissions for image uploads

## Default Login Credentials

### Admin Access
- **Email:** admin@dairy.com
- **Password:** admin123

### User Access
- **Email:** john@example.com
- **Password:** password123

## Project Structure

\`\`\`
dairy_product/
├── admin/                  # Admin panel files
├── assets/css/            # Stylesheets
├── config/                # Database configuration
├── includes/              # Header and footer files
├── scripts/               # Database scripts
├── uploads/products/      # Product images
├── index.php             # Homepage
├── products.php          # Product listing
├── login.php             # User login
├── register.php          # User registration
└── README.md             # This file
\`\`\`

## Technologies Used

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** Apache (XAMPP)

## Sample Data

The system includes 10 sample dairy products:
- Fresh Whole Milk
- Organic Skimmed Milk
- Mozzarella Cheese
- Aged Cheddar Cheese
- Greek Yogurt
- Fresh Curd
- Salted Butter
- Pure Ghee
- Vanilla Ice Cream
- Chocolate Ice Cream

## Security Features

- Password hashing using PHP's password_hash()
- SQL injection prevention with prepared statements
- Session management for authentication
- Input sanitization and validation
- File upload security with type and size validation

## Support

For any issues or questions, please check the setup instructions or contact the administrator.
