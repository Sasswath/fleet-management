# Fleet Management System

A comprehensive, responsive Enterprise Resource Planner (ERP) and logistics coordination platform designed to optimize transportation workflows, fleet tracking, driver dispatch, and financial reporting. Built using PHP, MySQL, and modern Vanilla CSS.

---

## 🚀 Features

- **📊 Centralized Dashboard**: Real-time counters showing total active companies, customers, drivers, vehicles, and orders with quick links to revenue reports.
- **🏢 Company Registry**: Full CRUD support for managing logistics partners and transportation companies.
- **👥 Customer Management**: Simple client onboarding and contact directories.
- **🚚 Driver Tracking**: Comprehensive profile logs for drivers, including contact info, license validation, and employer linking.
- **🚘 Vehicle Logs**: Track fleet capacities, license plates, and dispatch status.
- **📦 Order Dispatch**: Manage client orders, destination details, tracking pipelines, and status workflows.
- **📈 Financial Reports**: Automated daily metrics and billing charts showing revenue insights.
- **🔐 Secure Authentication**: Integrated user registration, login, and secure session management.

---

## 🛠️ Tech Stack

- **Backend**: PHP (Session management, MySQLi Database Integration)
- **Database**: MySQL
- **Frontend**: HTML5, Vanilla CSS3 (Custom design system, Inter & Outfit Google Fonts, fully responsive)

---

## 💻 Installation & Local Setup

### Prerequisites
- A local web server environment (e.g., **XAMPP**, **WAMP**, or **MAMP**).
- **PHP 7.4+** or **PHP 8.x**
- **MySQL / MariaDB**

### 1. Database Setup
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or your preferred MySQL client.
2. Create a new database named `fleet_management`.
3. Create the required tables. You can infer the structure from the PHP model files:
   - `Company` (columns: `id`, `company_name`, `company_ph`, `company_email`, `company_add`)
   - `Customer` (columns: `id`, `customer_name`, `customer_ph`, `customer_email`, `customer_add`)
   - `driver` (columns: `id`, `company_id`, `driver_name`, `driver_ph`, `licence_no`)
   - `Vehicle` (columns: `id`, `vehicle_no`, `capacity`, `company_id`)
   - `Orders` (columns: `id`, `company_id`, `customer_id`, `driver_id`, `vehicle_id`, `order_date`, `source`, `destination`, `amount`, `status`)

### 2. Configure Database Connection
Update the database connection details in `db.php`:
```php
$conn = new mysqli("localhost", "YOUR_DB_USER", "YOUR_DB_PASSWORD", "fleet_management");
```

### 3. Deploying locally on Apache (e.g. XAMPP)
Move the project folder to your local server directory, or link it:
```bash
# Example directory for XAMPP on Windows:
C:\xampp\htdocs\fleet_management
```
Access the application by navigating to:
```
http://localhost/fleet_management/index.php
```

---

## 📁 Project Directory Structure

```text
├── check_login.php         # Validates user login credentials
├── company.php             # Add company form
├── customer.php            # Add customer form
├── dashboard.php           # Core application dashboard
├── db.php                  # Database connection setup
├── delete_*.php            # PHP action scripts for deleting records
├── driver.php              # Add driver form
├── edit_*.php              # PHP edit/update forms for records
├── footer.php              # Shared site footer
├── header.php              # Shared navigation header with dropdowns
├── index.php               # Main entry point (session checker/router)
├── insert_*.php            # Database action scripts for inserting records
├── login.php               # User login page
├── logout.php              # Session destroyer
├── orders.php              # Add order/dispatch form
├── register.php            # Handles user account registration
├── revenue.php             # Revenue reports and metrics
├── signup.php              # User registration page
├── style.css               # Main application stylesheet
├── update_*.php            # Database action scripts for updating records
├── vehicle.php             # Add vehicle form
└── view_*.php              # List and search view pages for records
```

---

## 📄 License
This project is open-source and available under the [MIT License](LICENSE).
