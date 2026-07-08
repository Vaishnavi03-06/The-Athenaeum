<?php
//Database connection file
//Included in every page that needs DB access
//Two tables used instead of one:
//'books' stores book inventory (title, author, copies)
//'transactions' stores borrowing activity (who borrowed what, when)
//Reason:avoids repeating book details for every borrow transaction
$conn = mysqli_connect("localhost", "root", "", "library_db");
if(!$conn){
    die("Connection failed");
}
?>