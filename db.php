<?php
// Two tables used instead of one:
// 'books' stores book inventory (title, author, copies)
// 'transactions' stores borrowing activity (who borrowed what, when)
// Reason: avoids repeating book details for every borrow transaction

// connect without database first
$conn = mysqli_connect("localhost", "root", "");
if(!$conn) die("Connection failed");

// create database if not exists
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS library_db");

// select the database
mysqli_select_db($conn, "library_db");

// create books table if not exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS books(
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id VARCHAR(20) NOT NULL,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    total_copies INT NOT NULL,
    available_copies INT NOT NULL,
    status VARCHAR(20) NOT NULL
)");

// create transactions table if not exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS transactions(
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id VARCHAR(20) NOT NULL,
    book_title VARCHAR(200) NOT NULL,
    member_id VARCHAR(20) NOT NULL,
    member_name VARCHAR(100) NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    status VARCHAR(20) NOT NULL
)");
?>