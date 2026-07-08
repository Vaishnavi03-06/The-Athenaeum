<?php
// Handles deleting a book from the database
session_start();
include 'db.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // check if book is currently issued before deleting
    $chk = mysqli_prepare($conn, "SELECT available_copies, total_copies FROM books WHERE id=?");
    mysqli_stmt_bind_param($chk, "i", $id);
    mysqli_stmt_execute($chk);
    $book = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));

    if($book && $book['available_copies'] < $book['total_copies']){
        // some copies are issued, cant delete
        header('Location: books.php?error=issued');
        exit();
    }

    // safe to delete
    $stmt = mysqli_prepare($conn, "DELETE FROM books WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header('Location: books.php?deleted=1');
exit();
?>