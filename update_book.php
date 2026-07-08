<?php
// Handles editing an existing book
session_start();
include 'db.php';
include 'validate.php';

// handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = intval($_POST['id']);
    $book_id = trim($_POST['book_id']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $total_copies = intval($_POST['total_copies']);

    $errors = validateBook($book_id, $title, $author, $category, $total_copies);

    if(empty($errors)){
        // recalculate available copies
        $chk = mysqli_prepare($conn, "SELECT total_copies, available_copies FROM books WHERE id=?");
        mysqli_stmt_bind_param($chk, "i", $id);
        mysqli_stmt_execute($chk);
        $old = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));

        // difference between old and new total
        $diff = $total_copies - $old['total_copies'];
        $available = $old['available_copies'] + $diff;
        if($available < 0) $available = 0;

        $status = $available > 0 ? "Available" : "Unavailable";

        $stmt = mysqli_prepare($conn, "UPDATE books SET book_id=?, title=?, author=?, category=?, total_copies=?, available_copies=?, status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssiisi", $book_id, $title, $author, $category, $total_copies, $available, $status, $id);
        mysqli_stmt_execute($stmt);
        header('Location: books.php?updated=1');
        exit();
    }
}

// fetch book to edit
$editRow = null;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $editRow = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

include 'header.php';
?>

<main>
<?php if($editRow): ?>
<div class="full-wrap">
    <div class="form-container">
        <h2>Edit Book</h2>

        <?php if(!empty($errors)): ?>
            <div class="error-box">
                <?php foreach($errors as $e): ?>
                    <p><?= htmlspecialchars($e, ENT_QUOTES) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="update_book.php">
            <input type="hidden" name="id" value="<?= $editRow['id'] ?>">

            <label>Book ID</label>
            <input type="text" name="book_id" value="<?= htmlspecialchars($editRow['book_id'], ENT_QUOTES) ?>" required>

            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($editRow['title'], ENT_QUOTES) ?>" required>

            <label>Author</label>
            <input type="text" name="author" value="<?= htmlspecialchars($editRow['author'], ENT_QUOTES) ?>" required>

            <label>Category</label>
            <select name="category" required>
                <option value="Fiction" <?= $editRow['category'] == 'Fiction' ? 'selected' : '' ?>>Fiction</option>
                <option value="Non-Fiction" <?= $editRow['category'] == 'Non-Fiction' ? 'selected' : '' ?>>Non-Fiction</option>
                <option value="Science" <?= $editRow['category'] == 'Science' ? 'selected' : '' ?>>Science</option>
                <option value="Technology" <?= $editRow['category'] == 'Technology' ? 'selected' : '' ?>>Technology</option>
                <option value="History" <?= $editRow['category'] == 'History' ? 'selected' : '' ?>>History</option>
                <option value="Biography" <?= $editRow['category'] == 'Biography' ? 'selected' : '' ?>>Biography</option>
                <option value="Mathematics" <?= $editRow['category'] == 'Mathematics' ? 'selected' : '' ?>>Mathematics</option>
                <option value="Literature" <?= $editRow['category'] == 'Literature' ? 'selected' : '' ?>>Literature</option>
            </select>

            <label>Total Copies</label>
            <input type="number" name="total_copies" min="1" value="<?= htmlspecialchars($editRow['total_copies'], ENT_QUOTES) ?>" required>

            <button type="submit">Update Book</button>
            <a href="books.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
</main>

<?php include 'footer.php'; ?>