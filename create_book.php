<?php
// Handles adding a new book to the database
session_start();
include 'db.php';
include 'validate.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // collect and trim inputs (no htmlspecialchars here - only at output!)
    $book_id = trim($_POST['book_id']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $total_copies = intval($_POST['total_copies']);

    // validate inputs
    $errors = validateBook($book_id, $title, $author, $category, $total_copies);

    if(empty($errors)){
        // check duplicate book_id
        $chk = mysqli_prepare($conn, "SELECT id FROM books WHERE book_id=?");
        mysqli_stmt_bind_param($chk, "s", $book_id);
        mysqli_stmt_execute($chk);
        $chkRes = mysqli_stmt_get_result($chk);

        if(mysqli_num_rows($chkRes) > 0){
            $_SESSION['errors'] = ["Book ID already exists!"];
            $_SESSION['old'] = $_POST;
            header('Location: books.php?error=1');
            exit();
        }

        // available copies = total copies when first added
        $available = $total_copies;
        $status = "Available";

        // insert into database
        $stmt = mysqli_prepare($conn, "INSERT INTO books(book_id, title, author, category, total_copies, available_copies, status) VALUES(?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssssiis", $book_id, $title, $author, $category, $total_copies, $available, $status);
        mysqli_stmt_execute($stmt);
        header('Location: books.php?success=1');
        exit();

    } else {
        // save errors and old data to session
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header('Location: books.php?error=1');
        exit();
    }
}
?>