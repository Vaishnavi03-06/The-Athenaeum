<?php
// Search books by title, author, category or book ID
session_start();
include 'db.php';

$results = [];
$query = "";

if(isset($_GET['query'])){
    $query = trim($_GET['query']);
    $searchTerm = "%$query%";

    // search across multiple fields
    $stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR book_id LIKE ? OR category LIKE ?");
    mysqli_stmt_bind_param($stmt, "ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while($row = mysqli_fetch_assoc($res)){
        $results[] = $row;
    }
}

include 'header.php';
?>

<main>
<div class="full-wrap">

    <div class="form-container">
        <h2>Search Books</h2>
        <form method="GET" action="search.php">
            <label>Search by Title, Author, Book ID or Category</label>
            <input type="text" name="query" value="<?= htmlspecialchars($query, ENT_QUOTES) ?>" placeholder="Type to search...">
            <button type="submit">Search</button>
        </form>
    </div>

    <?php if(isset($_GET['query'])): ?>
    <div class="table-container" style="margin-top:20px">
        <h2>Search Results (<?= count($results) ?>)</h2>
        <?php if(empty($results)): ?>
            <p class="no-results">No books found for "<?= htmlspecialchars($query, ENT_QUOTES) ?>"</p>
        <?php else: ?>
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
                    <?php foreach($results as $row): ?>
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
                            <?php if($row['status'] == 'Available'): ?>
                                <a href="issue.php?book_id=<?= htmlspecialchars($row['book_id'], ENT_QUOTES) ?>" class="btn-issue">Issue</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>
</main>

<?php include 'footer.php'; ?>