<?php
// Main books page - shows add form and all books (CRUD: Create + Read)
session_start();
include 'db.php';
include 'validate.php';

// get errors and old data from session
$errors = [];
$old = [];
if(isset($_SESSION['errors'])){
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
}
if(isset($_SESSION['old'])){
    $old = $_SESSION['old'];
    unset($_SESSION['old']);
}

// fetch all books
$stmt = mysqli_prepare($conn, "SELECT * FROM books ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include 'header.php';
?>

<main>

<?php if(isset($_GET['success'])): ?>
    <div class="alert-success">Book added successfully!</div>
<?php endif; ?>
<?php if(isset($_GET['updated'])): ?>
    <div class="alert-success">Book updated successfully!</div>
<?php endif; ?>
<?php if(isset($_GET['deleted'])): ?>
    <div class="alert-success">Book deleted successfully!</div>
<?php endif; ?>
<?php if(isset($_GET['error']) && $_GET['error'] == 'issued'): ?>
    <div class="alert-error">Cannot delete book - some copies are currently issued!</div>
<?php endif; ?>
<div class="layout">

    <!-- add book form -->
    <div class="form-container">
        <h2>Add New Book</h2>

        <?php if(!empty($errors)): ?>
            <div class="error-box">
                <?php foreach($errors as $e): ?>
                    <p><?= htmlspecialchars($e, ENT_QUOTES) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="create_book.php">

            <label>Book ID</label>
            <input type="text" name="book_id" placeholder="e.g. LIB001"
                value="<?= isset($old['book_id']) ? htmlspecialchars($old['book_id'], ENT_QUOTES) : '' ?>" required>

            <label>Title</label>
            <input type="text" name="title" placeholder="Book title"
                value="<?= isset($old['title']) ? htmlspecialchars($old['title'], ENT_QUOTES) : '' ?>" required>

            <label>Author</label>
            <input type="text" name="author" placeholder="Author name"
                value="<?= isset($old['author']) ? htmlspecialchars($old['author'], ENT_QUOTES) : '' ?>" required>

            <label>Category</label>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Fiction" <?= isset($old['category']) && $old['category'] == 'Fiction' ? 'selected' : '' ?>>Fiction</option>
                <option value="Non-Fiction" <?= isset($old['category']) && $old['category'] == 'Non-Fiction' ? 'selected' : '' ?>>Non-Fiction</option>
                <option value="Science" <?= isset($old['category']) && $old['category'] == 'Science' ? 'selected' : '' ?>>Science</option>
                <option value="Technology" <?= isset($old['category']) && $old['category'] == 'Technology' ? 'selected' : '' ?>>Technology</option>
                <option value="History" <?= isset($old['category']) && $old['category'] == 'History' ? 'selected' : '' ?>>History</option>
                <option value="Biography" <?= isset($old['category']) && $old['category'] == 'Biography' ? 'selected' : '' ?>>Biography</option>
                <option value="Mathematics" <?= isset($old['category']) && $old['category'] == 'Mathematics' ? 'selected' : '' ?>>Mathematics</option>
                <option value="Literature" <?= isset($old['category']) && $old['category'] == 'Literature' ? 'selected' : '' ?>>Literature</option>
            </select>

            <label>Total Copies</label>
            <input type="number" name="total_copies" min="1" placeholder="e.g. 5"
                value="<?= isset($old['total_copies']) ? htmlspecialchars($old['total_copies'], ENT_QUOTES) : '' ?>" required>

            <button type="submit">Add Book</button>
        </form>
    </div>

    <!-- all books table -->
    <div class="table-container">
        <h2>All Books</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Total</th>
                        <th>Available</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['book_id'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($row['title'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($row['author'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($row['category'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($row['total_copies'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($row['available_copies'], ENT_QUOTES) ?></td>
                        <td>
                            <span class="status-<?= strtolower($row['status']) ?>">
                                <?= htmlspecialchars($row['status'], ENT_QUOTES) ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="update_book.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="delete_book.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Delete this book?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</main>

<?php include 'footer.php'; ?>