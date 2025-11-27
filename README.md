# Warehouse Inventory Management System

A simple web-based warehouse inventory management system built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

### Admin Role
- **Dashboard**: View total items and low stock alerts
- **Item Management**: Full CRUD operations (Create, Read, Update, Delete)
- **Stock Movements**: Record IN/OUT movements with automatic quantity updates
- **Reports**: Filter and view stock movement history with totals

### User Role (View Only)
- View all items with search functionality
- View item details
- View stock movement history (read-only)

## Tech Stack

- **Frontend**: HTML, CSS, JavaScript (vanilla)
- **Backend**: PHP
- **Database**: MySQL

## Project Structure

```
Warehousing_v1/
├── public/              # Public-facing PHP files
│   ├── index.php        # Login page
│   ├── dashboard.php    # Dashboard
│   ├── items.php        # Items list
│   ├── add_item.php     # Add new item
│   ├── edit_item.php    # Edit item
│   ├── delete_item.php  # Delete item
│   ├── item_details.php # Item details view
│   ├── movements.php    # Stock movements (admin)
│   ├── reports.php      # Reports (admin)
│   ├── logout.php       # Logout handler
│   ├── css/
│   │   └── style.css    # Main stylesheet
│   └── js/
│       └── main.js      # JavaScript functions
├── templates/           # Reusable templates
│   ├── header.php       # Page header
│   └── footer.php       # Page footer
├── includes/            # PHP includes
│   ├── auth.php         # Authentication functions
│   └── functions.php    # Business logic functions
├── db/                  # Database files
│   ├── config.php       # Database configuration
│   └── init.sql         # Database initialization script
└── README.md            # This file
```

## Installation & Setup

### Prerequisites

- XAMPP (or any PHP/MySQL server)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Step 1: Database Setup

1. Start XAMPP and ensure MySQL is running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the database:
   - Click "New" to create a database
   - Or run the SQL script directly:
   ```sql
   -- Copy and paste the contents of db/init.sql
   ```

   Alternatively, you can run the SQL file from command line:
   ```bash
   mysql -u root -p < db/init.sql
   ```

### Step 2: Configure Database Connection

Edit `db/config.php` if your MySQL credentials are different:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
define('DB_NAME', 'warehouse_db');
```

### Step 3: Set Up Password Hashes

The default users in `init.sql` use a placeholder password hash. To set up proper passwords:

1. Create a temporary PHP file `setup_passwords.php` in the root:
   ```php
   <?php
   echo password_hash('admin123', PASSWORD_DEFAULT);
   ?>
   ```
2. Run it in browser to get the hash
3. Update the `init.sql` file with the new hash, or run this SQL:
   ```sql
   UPDATE users SET password_hash = '$2y$10$YOUR_HASH_HERE' WHERE username = 'admin';
   UPDATE users SET password_hash = '$2y$10$YOUR_HASH_HERE' WHERE username = 'user';
   ```

**Note**: The default password hash in `init.sql` is for `admin123`. If it doesn't work, regenerate it using the method above.

### Step 4: Access the Application

1. Place the project in your web server directory (e.g., `C:\xampp\htdocs\Warehousing_v1`)
2. Access via browser: `http://localhost/Warehousing_v1/public/index.php`

## Default Login Credentials

- **Admin**: 
  - Username: `admin`
  - Password: `admin123`

- **User**: 
  - Username: `user`
  - Password: `admin123`

**Important**: Change these passwords in production!

## Database Schema

### Users Table
- `id` (INT, PRIMARY KEY)
- `username` (VARCHAR, UNIQUE)
- `password_hash` (VARCHAR)
- `role` (ENUM: 'admin', 'user')

### Items Table
- `id` (INT, PRIMARY KEY)
- `item_code` (VARCHAR, UNIQUE)
- `item_name` (VARCHAR)
- `category` (VARCHAR)
- `location` (VARCHAR)
- `quantity` (INT)
- `unit` (VARCHAR)
- `reorder_level` (INT)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

### Stock Movements Table
- `id` (INT, PRIMARY KEY)
- `item_id` (INT, FOREIGN KEY)
- `movement_type` (ENUM: 'IN', 'OUT')
- `quantity` (INT)
- `date` (DATE)
- `reference_note` (TEXT)
- `created_at` (TIMESTAMP)

## Features in Detail

### Authentication
- Session-based authentication
- Role-based access control (Admin/User)
- Password hashing using PHP's `password_hash()`

### Item Management
- Search items by name, code, or category
- Add, edit, and delete items
- View item details with stock history
- Low stock alerts (quantity <= reorder_level)

### Stock Movements
- Record IN movements (adds to stock)
- Record OUT movements (subtracts from stock)
- Prevents negative stock on OUT movements
- Automatic quantity updates
- Reference notes for tracking

### Reports
- Filter by item, movement type, and date range
- View totals (IN, OUT, Net)
- Export-ready table format

## Security Notes

- Passwords are hashed using PHP's `password_hash()`
- SQL injection protection using prepared statements
- XSS protection using `htmlspecialchars()`
- Session-based authentication
- Role-based access control

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in `db/config.php`
- Ensure database `warehouse_db` exists

### Password Not Working
- Regenerate password hash using `password_hash()` function
- Update the database directly

### Path Issues
- Ensure all paths use `/Warehousing_v1/` prefix
- Adjust paths in files if your setup differs

## License

This is a simple educational project. Feel free to modify and use as needed.

