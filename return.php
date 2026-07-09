<?php
// Handle book return and fine calculation
session_start();
include 'db.php';

$success = "";
$error = "";
$transaction = null;
$fine = 0;

// look up transaction by member ID and book ID
if(isset($_GET['member_id']) && isset($_GET['book_id'])){
    $mid = trim($_GET['member_id']);
    $bid = trim($_GET['book_id']);

    $stmt = mysqli_prepare($conn, "SELECT * FROM transactions WHERE member_id=? AND book_id=? AND status='Issued' ORDER BY id DESC LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $mid, $bid);
    mysqli_stmt_execute($stmt);
    $transaction = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if(!$transaction){
        $error = "No active issue found for this member and book!";
    } else {
        // calculate fine if overdue
        $today = date('Y-m-d');
        if($today > $transaction['due_date']){
            $days_overdue = (strtotime($today) - strtotime($transaction['due_date'])) / 86400;
            $fine = round($days_overdue * 5, 2); // Rs 5 per day
        }
    }
}

// handle return submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'return'){
    $trans_id = intval($_POST['trans_id']);
    $return_date = $_POST['return_date'];
    $fine_amount = floatval($_POST['fine_amount']);
    $book_id = trim($_POST['book_id']);

    if($trans_id && $return_date){
        // update transaction
        $stmt = mysqli_prepare($conn, "UPDATE transactions SET return_date=?, fine_amount=?, status=? WHERE id=?");
        $status = $fine_amount > 0 ? "Returned" : "Returned";
        mysqli_stmt_bind_param($stmt, "sdsi", $return_date, $fine_amount, $status, $trans_id);
        mysqli_stmt_execute($stmt);

        // update book available copies
        $upd = mysqli_prepare($conn, "UPDATE books SET available_copies = available_copies + 1, status = 'Available' WHERE book_id=?");
        mysqli_stmt_bind_param($upd, "s", $book_id);
        mysqli_stmt_execute($upd);

        $success = "Book returned successfully!" . ($fine_amount > 0 ? " Fine collected: Rs " . $fine_amount : " No fine.");
    } else {
        $error = "Please fill all fields.";
    }
}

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

    <!-- search form -->
    <div class="form-container">
        <h2>Return Book</h2>

        <form method="GET" action="return.php">
            <label>Member ID</label>
            <input type="text" name="member_id" placeholder="e.g. MEM001"
                value="<?= isset($_GET['member_id']) ? htmlspecialchars($_GET['member_id'], ENT_QUOTES) : '' ?>" required>

            <label>Book ID</label>
            <input type="text" name="book_id" placeholder="e.g. LIB001"
                value="<?= isset($_GET['book_id']) ? htmlspecialchars($_GET['book_id'], ENT_QUOTES) : '' ?>" required>

            <button type="submit">Find Transaction</button>
        </form>

        <!-- show transaction details + fine -->
        <?php if($transaction): ?>
        <div style="margin-top:20px; padding:16px; background:#f0fdf4; border-radius:8px; border:1px solid #a7f3d0;">
            <h3 style="color:#1a4731; margin-bottom:12px;">Transaction Details</h3>
            <p><strong>Book:</strong> <?= htmlspecialchars($transaction['book_title'], ENT_QUOTES) ?></p>
            <p><strong>Member:</strong> <?= htmlspecialchars($transaction['member_name'], ENT_QUOTES) ?></p>
            <p><strong>Issue Date:</strong> <?= htmlspecialchars($transaction['issue_date'], ENT_QUOTES) ?></p>
            <p><strong>Due Date:</strong> <?= htmlspecialchars($transaction['due_date'], ENT_QUOTES) ?></p>
            <?php if($fine > 0): ?>
                <p style="color:#ef4444; font-weight:700; margin-top:8px;">Fine: Rs <?= $fine ?> (Rs 5/day overdue)</p>
            <?php else: ?>
                <p style="color:#065f46; margin-top:8px;">No fine  -returned on time!</p>
            <?php endif; ?>
        </div>

        <form method="POST" action="return.php" style="margin-top:16px;">
            <input type="hidden" name="action" value="return">
            <input type="hidden" name="trans_id" value="<?= $transaction['id'] ?>">
            <input type="hidden" name="book_id" value="<?= htmlspecialchars($transaction['book_id'], ENT_QUOTES) ?>">
            <input type="hidden" name="fine_amount" value="<?= $fine ?>">

            <label>Return Date</label>
            <input type="date" name="return_date" value="<?= date('Y-m-d') ?>" required>

            <button type="submit">Confirm Return</button>
        </form>
        <?php endif; ?>

    </div>

    <!-- overdue books -->
    <div class="table-container">
        <h2>Currently Issued Books</h2>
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
                    <?php
                    $issued = mysqli_prepare($conn, "SELECT * FROM transactions WHERE status='Issued' ORDER BY due_date ASC");
                    mysqli_stmt_execute($issued);
                    $issuedRes = mysqli_stmt_get_result($issued);
                    $today = date('Y-m-d');
                    while($t = mysqli_fetch_assoc($issuedRes)):
                        $isOverdue = $today > $t['due_date'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($t['book_id'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['book_title'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['member_name'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['issue_date'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($t['due_date'], ENT_QUOTES) ?></td>
                        <td>
                            <span class="<?= $isOverdue ? 'status-overdue' : 'status-issued' ?>">
                                <?= $isOverdue ? 'Overdue' : 'Issued' ?>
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