# 🛹 Skate Shop – PHP & MySQL E-Commerce Website

A **full-stack e-commerce web application** for an online skate shop built using **HTML, CSS, JavaScript, PHP, and MySQL**.
The project implements essential online store features including **user authentication, product catalog, cart system, and checkout functionality**.

This project demonstrates **backend development with PHP**, **database integration with MySQL**, and **dynamic web functionality**, making it a solid portfolio project for learning **full-stack web development**.

---

# 📌 Features

### 👤 User Authentication

* User Registration
* Secure Login System
* Session-based Authentication
* Password hashing for security

### 🛍 Product Catalog

* Display of multiple skate products
* Product images, names, and prices
* Add products to cart functionality

### 🛒 Cart System

* Add items to cart
* View cart items
* Remove items from cart
* Automatic total price calculation

### 💳 Checkout System

* Checkout process with order summary
* Orders stored in MySQL database
* Cart cleared after successful checkout

### 🗄 Database Integration

* MySQL database connection using PHP
* Dynamic data storage for:

  * Users
  * Cart items
  * Orders

---

# 🧑‍💻 Technologies Used

### Frontend

* HTML5
* CSS3
* JavaScript
* jQuery

### Backend

* PHP

### Database

* MySQL

### Development Environment

* XAMPP

### Version Control

* Git
* GitHub

---

# 📂 Project Structure

```
skateshop/
│
├── home.php
├── login.php
├── register.php
├── cart.php
├── checkout.php
├── add_to_cart.php
├── remove_cart.php
├── connection.php
│
├── css/
│   ├── home.css
│   ├── cart.css
│   └── style.css
│
├── js/
│   └── home.js
│
├── images/
│   └── skate images
│
└── README.md
```

---

# 🗄 Database Structure

### users

```
id
username
email
password
```

### cart

```
id
user_id
product_name
price
quantity
```

### purchases

```
id
customer_name
skate_names
total_amount
```

---

# ⚙️ Installation & Setup

### 1️⃣ Clone Repository

```
git clone https://github.com/yourusername/skate-shop-php-mysql.git
```

### 2️⃣ Move Project Folder

Move the folder to:

```
xampp/htdocs/
```

### 3️⃣ Start Server

Open **XAMPP Control Panel** and start:

* Apache
* MySQL

### 4️⃣ Create Database

Open **phpMyAdmin**

Create database:

```
skate
```

Create required tables (`users`, `cart`, `purchases`).

### 5️⃣ Run Project

Open in browser:

```
http://localhost/skateshop
```

---

# 🚀 Future Improvements

Possible enhancements for the project:

* Admin dashboard
* Product management system
* Order history page
* Payment gateway integration
* Product search and filtering
* Responsive mobile design
* User profile system

---

# 🎯 Learning Outcomes

This project demonstrates:

* Backend development using PHP
* Database design and integration
* User authentication systems
* Session management
* CRUD operations with MySQL
* Basic e-commerce architecture

---

# 👨‍💻 Author

**Aarya Kshirsagar**

Aspiring software developer focused on **full-stack web development, backend systems, and cybersecurity concepts**.

---

