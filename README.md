# PHP & MySQL CRUD System (User Management) | HTML5, CSS3, JAVASCRIPT, SQL and Core PHP

A simple PHP & MySQL CRUD (Create, Read, Update, Delete) application for managing users.
Built using Core PHP (MySQLi) with a clean and beginner‑friendly structure.

This project is ideal for learning PHP–MySQL integration, CRUD operations, and basic database management.


- 
👨‍💻 Author
Virendra D. Verma
<a href="https://www.linkedin.com/in/dharmendraverma95/" target="_blank">🧑‍💻 LinkedIn Profile </a> | <a href="https://www.behance.net/dhirukumar" target="_blank">🧑‍💻 Behance Profile </a>

- 

### 🚀 Features

- Add new users
- View all users
- Edit user details
- Delete users with confirmation
- Uses MySQL database (user_db)
- Clean UI with CSS
- phpMyAdmin compatible SQL dump included


### 🛠️ Technologies Used

- PHP 8+
- MySQL / MariaDB
- HTML5
- CSS3
- MySQLi
- phpMyAdmin

### 📂 Project Structure
project-folder/
│
├── index.php        # Display user list
├── add.php          # Add user form
├── edit.php         # Edit user form
├── action.php       # Handles add, update, delete logic
├── config.php       # Database connection
├── style.css        # Application styling
├── user_db.sql      # Database SQL dump
└── README.md

### 🗄️ Database Details
Database Name
user_db

#### Table: users

| Column  | Type         | Description       |
| ------- | ------------ | ----------------- |
| id      | INT (PK)     | Auto increment ID |
| name    | VARCHAR(100) | User name         |
| email   | VARCHAR(100) | User email        |
| phone   | VARCHAR(20)  | Phone number      |
| address | TEXT         | User address      |


### 📥 Database Import (Recommended)

- Open phpMyAdmin
- Create a database named:
- user_db
- Import the provided user_db.sql file
- Done ✅
- This will automatically:
- Create the users table
- Add sample user data
- Set primary key & auto increment


### ⚙️ Database Configuration

- Edit config.php if needed:
- $conn = mysqli_connect("localhost", "root", "", "user_db");

Make sure:
- MySQL service is running
- Credentials match your local setup


### ▶️ How to Run the Project

- Install XAMPP / WAMP / LAMP
- Copy the project folder into:
- htdocs/
- Start Apache and MySQL
- Import user_db.sql into phpMyAdmin
- Open browser and visit:
- http://localhost/project-folder/index.php


### 🔄 CRUD Flow

- Create → add.php → action.php
- Read → index.php
- Update → edit.php → action.php
- Delete → action.php