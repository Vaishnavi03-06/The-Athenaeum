<?php
// Library analytics dashboard
include 'db.php';

// total books
$totalBooks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM books"))['total'];

// total copies
$totalCopies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_copies) as total FROM books"))['total'];

// available copies
$availableCopies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(available_copies) as total FROM books"))['total'];

// currently issued
$totalIssued = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transactions WHERE status='Issued'"))['total'];

// overdue books
$totalOverdue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transactions WHERE status='Issued' AND due_date < CURDATE()"))['total'];

// total fines collected
$totalFines = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(fine_amount) as total FROM transactions WHERE status='Returned'"))['total'];
$totalFines = $totalFines ? round($totalFines, 2) : 0;

// most borrowed books
$mostBorrowed = mysqli_query($conn, "SELECT book_title, COUNT(*) as count FROM transactions GROUP BY book_title ORDER BY count DESC LIMIT 5");

// category wise inventory
$categorywise = mysqli_query($conn, "SELECT category, COUNT(*) as books, SUM(total_copies) as copies FROM books GROUP BY category ORDER BY books DESC");

// monthly borrowing stats
$monthly = mysqli_query($conn, "SELECT DATE_FORMAT(issue_date, '%b %Y') as month, COUNT(*) as total FROM transactions GROUP BY DATE_FORMAT(issue_date, '%Y-%m') ORDER BY issue_date DESC LIMIT 6");

// fine collection report
$fineReport = mysqli_query($conn, "SELECT member_name, book_title, fine_amount, return_date FROM transactions WHERE fine_amount > 0 AND status='Returned' ORDER BY fine_amount DESC LIMIT 5");

// overdue list
$overdueList = mysqli_query($conn, "SELECT * FROM transactions WHERE status='Issued' AND due_date < CURDATE() ORDER BY due_date ASC");

include 'header.php';
?>

<main>
<div class="wrapper">

    <!-- stat cards -->
    <div class="cards">
        <div class="card">
            <h4>Total Books</h4>
            <p><?= $totalBooks ?></p>
        </div>
        <div class="card">
            <h4>Total Copies</h4>
            <p><?= $totalCopies ?></p>
        </div>
        <div class="card">
            <h4>Currently Issued</h4>
            <p><?= $totalIssued ?></p>
        </div>
        <div class="card highlight">
            <h4>Overdue Books</h4>
            <p><?= $totalOverdue ?></p>
        </div>
        <div class="card">
            <h4>Fines Collected</h4>
            <p>Rs <?= $totalFines ?></p>
        </div>
    </div>

    <!-- most borrowed + category wise -->
    <div class="two-col">

        <div class="section">
            <h3>Most Borrowed Books</h3>
            <?php if(mysqli_num_rows($mostBorrowed) == 0): ?>
                <p class="no-results">No data yet</p>
            <?php else: ?>
                <?php
                $booksArr = [];
                while($b = mysqli_fetch_assoc($mostBorrowed)) $booksArr[] = $b;
                $maxCount = $booksArr[0]['count'] ?? 1;
                foreach($booksArr as $b):
                ?>
                <div class="bar-row">
                    <span class="bar-label"><?= htmlspecialchars(substr($b['book_title'], 0, 15), ENT_QUOTES) ?>...</span>
                    <div class="bar-track">
                        <div class="bar-fill" style="width:<?= round($b['count']/$maxCount*100) ?>%"></div>
                    </div>
                    <span class="bar-count"><?= $b['count'] ?></span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>Category-wise Inventory</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Books</th>
                            <th>Copies</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($categorywise) == 0): ?>
                            <tr><td colspan="3" class="no-results">No data yet</td></tr>
                        <?php else: ?>
                            <?php while($c = mysqli_fetch_assoc($categorywise)): ?>
                            <tr>
                                <td><?= htmlspecialchars($c['category'], ENT_QUOTES) ?></td>
                                <td><?= $c['books'] ?></td>
                                <td><?= $c['copies'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- monthly stats + fine report -->
    <div class="two-col">

        <div class="section">
            <h3>Monthly Borrowing Statistics</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Books Borrowed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($monthly) == 0): ?>
                            <tr><td colspan="2" class="no-results">No data yet</td></tr>
                        <?php else: ?>
                            <?php while($m = mysqli_fetch_assoc($monthly)): ?>
                            <tr>
                                <td><?= htmlspecialchars($m['month'], ENT_QUOTES) ?></td>
                                <td><?= $m['total'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h3>Fine Collection Report</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Fine</th>
                            <th>Return Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($fineReport) == 0): ?>
                            <tr><td colspan="4" class="no-results">No fines yet</td></tr>
                        <?php else: ?>
                            <?php while($f = mysqli_fetch_assoc($fineReport)): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['member_name'], ENT_QUOTES) ?></td>
                                <td><?= htmlspecialchars(substr($f['book_title'], 0, 15), ENT_QUOTES) ?>...</td>
                                <td>Rs <?= $f['fine_amount'] ?></td>
                                <td><?= htmlspecialchars($f['return_date'], ENT_QUOTES) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- overdue tracker -->
    <div class="section full-width">
        <h3>Overdue Book Tracker</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Member</th>
                        <th>Due Date</th>
                        <th>Days Overdue</th>
                        <th>Fine Due</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $today = date('Y-m-d');
                    $hasOverdue = false;
                    while($o = mysqli_fetch_assoc($overdueList)):
                        $hasOverdue = true;
                        $daysOverdue = round((strtotime($today) - strtotime($o['due_date'])) / 86400);
                        $fineDue = $daysOverdue * 5;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($o['book_id'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($o['book_title'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($o['member_name'], ENT_QUOTES) ?></td>
                        <td><?= htmlspecialchars($o['due_date'], ENT_QUOTES) ?></td>
                        <td><span class="status-overdue"><?= $daysOverdue ?> days</span></td>
                        <td>Rs <?= $fineDue ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(!$hasOverdue): ?>
                        <tr><td colspan="6" class="no-results">No overdue books!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</main>

<?php include 'footer.php'; ?>