<?php
//Issue a book to a member
session_start();
include 'db.php';
include 'validate.php';

$success = "";
$error = "";

//handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $book_id = trim($_POST['book_id']);
    $member_id = trim($_POST['member_id']);
    $member_name = trim($_POST['member_name']);
    $issue_date = $_POST['issue_date'];

    $errors = validateIssue($book_id, $member_id, $member_name, $issue_date);

    if(empty($errors)){
        //check if book exists and is available
        $chk = mysqli_prepare($conn, "SELECT * FROM books WHERE book_id=?");
        mysqli_stmt_bind_param($chk, "s", $book_id);
        mysqli_stmt_execute($chk);
        $book = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));

        if(!$book){
            $error = "Book ID not found!";
        } elseif($book['available_copies'] < 1){
            $error = "No copies available for this book!";
        } else {
            //calculate due date (14 days after issue)
            $due_date = date('Y-m-d', strtotime($issue_date . ' +14 days'));

            // insert transaction
            $stmt = mysqli_prepare($conn, "INSERT INTO transactions(book_id, book_title, member_id, member_name, issue_date, due_date, return_date, fine_amount, status) VALUES(?,?,?,?,?,?,NULL,0.00,'Issued')");
            mysqli_stmt_bind_param($stmt, "ssssss", $book_id, $book['title'], $member_id, $member_name, $issue_date, $due_date);
            mysqli_stmt_execute($stmt);

            //update available copies in books table
            $newAvailable = $book['available_copies'] - 1;
            $newStatus = $newAvailable > 0 ? "Available" : "Unavailable";
            $upd = mysqli_prepare($conn, "UPDATE books SET available_copies=?, status=? WHERE book_id=?");
            mysqli_stmt_bind_param($upd, "iss", $newAvailable, $newStatus, $book_id);
            mysqli_stmt_execute($upd);

            $success = "Book issued successfully! Due date: " . date('d M Y', strtotime($due_date));
        }
    } else {
        $error = implode(", ", $errors);
    }
}

//fetch available books for dropdown
$booksStmt = mysqli_prepare($conn, "SELECT book_id, title FROM books WHERE available_copies > 0 ORDER BY title ASC");
mysqli_stmt_execute($booksStmt);
$availableBooks = mysqli_stmt_get_result($booksStmt);

// fetch recent transactions
$recent = mysqli_prepare($conn, "SELECT * FROM transactions ORDER BY id DESC LIMIT 10");
mysqli_stmt_execute($recent);
$recentTrans = mysqli_stmt_get_result($recent);

include 'header.php';
?>

<main>

<?php if($success): ?>
    <div class="alert-success"><?= htmlspecialchars($success, ENT_QUOTES) ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
<?php endif; ?>

<div class="layout">

    <div class="form-container">
        <h2>Issue Book</h2>
        <form method="POST" action="issue.php">

            <label>Book ID</label>
            <select name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php while($b = mysqli_fetch_assoc($availableBooks)): ?>
                    <option value="<?= htmlspecialchars($b['book_id'], ENT_QUOTES) ?>"
                        <?= isset($_GET['book_id']) && $_GET['book_id'] == $b['book_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['book_id'], ENT_QUOTES) ?> - <?= htmlspecialchars($b['title'], ENT_QUOTES) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Member ID</label>
            <input type="text" name="member_id" placeholder="e.g. MEM001" required>

            <label>Member Name</label>
            <input type="text" name="member_name" placeholder="Member full name" required>

            <label>Issue Date</label>
            <input type="date" name="issue_date" value="<?= date('Y-m-d') ?>" required>

            <button type="submit">Issue Book</button>
        </form>
    </div>

    <!-- recent transactions -->
    <div class="table-container">
        <h2>Recent Transactions</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Member</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($t = mysqli_fetch_assoc($recentTrans)): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['book_id'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['book_title'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['member_name'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['issue_date'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['due_date'], ENT_QUOTES) ?></td>
                        <td>
                            <span class="status-<?= strtolower($t['status']) ?>">
                                <?= htmlspecialchars($t['status'], ENT_QUOTES) ?>
                            </span>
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