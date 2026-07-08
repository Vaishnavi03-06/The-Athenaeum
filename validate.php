<?php
//Validation functions for all forms
//Validate book form inputs
function validateBook($book_id, $title, $author, $category, $total_copies){
    $errors = [];
    if(empty($book_id)) $errors[] = "Book ID is required";
    if(empty($title)) $errors[] = "Title is required";
    if(empty($author)) $errors[] = "Author is required";
    if(empty($category)) $errors[] = "Category is required";
    if(empty($total_copies)) $errors[] = "Total copies is required";
    if(!is_numeric($total_copies) || $total_copies < 1) $errors[] = "Total copies must be a valid number";
    return $errors;
}
//Validate issue form inputs
function validateIssue($book_id, $member_id, $member_name, $issue_date){
    $errors = [];
    if(empty($book_id)) $errors[] = "Book ID is required";
    if(empty($member_id)) $errors[] = "Member ID is required";
    if(empty($member_name)) $errors[] = "Member name is required";
    if(empty($issue_date)) $errors[] = "Issue date is required";
    return $errors;
}
//Validate return form
function validateReturn($transaction_id, $return_date){
    $errors = [];

    if(empty($transaction_id)) $errors[] = "Transaction ID is required";
    if(empty($return_date)) $errors[] = "Return date is required";

    return $errors;
}
?>