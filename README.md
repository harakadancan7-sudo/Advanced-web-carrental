# 🚗 Car Rental System

![PHP](https://img.shields.io/badge/PHP-8.x-blue?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange?logo=mysql)
![phpMyAdmin](https://img.shields.io/badge/phpMyAdmin-Management-green)
![License](https://img.shields.io/badge/License-MIT-yellow)
![Status](https://img.shields.io/badge/Status-Completed-brightgreen)

---

## 📖 Overview

The **Car Rental System** is a web-based application developed using **PHP**, **MySQL**, and **phpMyAdmin**. It allows users to register, log in, browse available cars, and manage their accounts. Administrators can manage cars, upload car images, and oversee system operations through an admin dashboard.

This project is suitable for learning database-driven web applications and demonstrates user authentication, CRUD operations, file uploads, and database management.

---

## ✨ Features

### User Features

* User registration
* User login and logout
* View available cars
* Browse car details
* Secure account management

### Admin Features

* Admin login
* Add new cars
* Edit car information
* Delete cars
* Upload car images
* Manage car listings

### System Features

* MySQL database integration
* Secure authentication system
* Image upload functionality
* Responsive and user-friendly interface
* SQL migration file included

---

## 🛠 Technologies Used

* **PHP**
* **MySQL**
* **phpMyAdmin**
* **HTML5**
* **CSS3**
* **JavaScript**
* **Apache Server (XAMPP/WAMP/LAMP)**

---

## 🗄 Database Setup Installation Steps

### Step 1: Create Database

1. Start **Apache** and **MySQL** in XAMPP.
2. Open phpMyAdmin:

   ```
   http://localhost/phpmyadmin
   ```
3. Create a new database:

   ```sql
   car_rental_system
   ```

### Step 2: Import SQL File

1. Select the newly created database.
2. Click the **Import** tab.
3. Choose the provided SQL migration file:

   ```
   database.sql
   ```
4. Click **Go** to import the database structure and data.

> ⚠️ Important: The SQL file must be imported into phpMyAdmin before running the project.

---

## 🚀 How to Run the Project

1. Install XAMPP or WAMP.

2. Start Apache and MySQL services.

3. Copy the project folder into:

   ```
   htdocs
   ```

   Example:

   ```
   C:\xampp\htdocs\car-rental-system
   ```

4. Import the SQL database file into phpMyAdmin.

5. Open your browser and visit:

   ```
   http://localhost/car-rental-system
   ```

6. Log in using the default credentials below.

---

## 🔐 Default Login Details

### Admin Account

```text
Username: admin
Password: Admin@123
```

### User Account

```text
Username: user
Password: User@123
```

> Change these credentials after installation for better security.

---

## 📁 Folder/File Structure

```text
car-rental-system/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── uploads/
│   └── car-images/
│
├── admin/
│   ├── dashboard.php
│   ├── add_car.php
│   ├── edit_car.php
│   └── delete_car.php
│
├── config/
│   └── database.php
│
├── includes/
│
├── migrations/
│   └── database.sql
│
├── login.php
├── register.php
├── logout.php
├── index.php
└── README.md
```

### Image Storage

All uploaded car images are stored inside the:

```text
uploads/
```

folder.

Ensure this folder has write permissions enabled.

---

## 👨‍💼 Notes for Admin and Users

### For Admin

* Log in using admin credentials.
* Add, edit, or remove car listings.
* Upload car images when creating new listings.
* Keep database backups regularly.

### For Users

* Register a new account.
* Log in to view available cars.
* Browse car information.
* Keep login credentials secure.

---

## 🔧 Troubleshooting

### Database Connection Error

Check database settings in:

```php
config/database.php
```

Ensure:

* Database name is correct
* Username is correct
* Password is correct
* MySQL service is running

### Images Not Uploading

Verify that:

```text
uploads/
```

folder exists and has write permissions.

### Page Not Loading

Make sure:

* Apache is running
* MySQL is running
* Project is inside the `htdocs` folder

### SQL Import Issues

* Confirm the database exists before importing.
* Import the provided SQL file through phpMyAdmin.
* Check for any SQL syntax errors during import.

---

## 📄 License

This project is licensed under the MIT License.

You are free to use, modify, and distribute this project for educational and personal purposes.

---

### 👨‍💻 Author

Developed as a PHP & MySQL Car Rental System project for learning and academic purposes.
