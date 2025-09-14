<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php'); exit;
}

$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user_id = $stmt->get_result()->fetch_assoc()['id'];

$invoices = $conn->prepare("SELECT * FROM invoices WHERE user_id = ? ORDER BY created_at DESC");
$invoices->bind_param("i", $user_id);
$invoices->execute();
$result = $invoices->get_result();

// Simulate payment
if (isset($_POST['pay_id'])) {
    $pay_id = $_POST['pay_id'];
    $stmt = $conn->prepare("UPDATE invoices SET status='paid' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $pay_id, $user_id);
    $stmt->execute();
    header('Location: view_invoices.php');
    exit;
}
?>

<h3>My Invoices</h3>
<table border="1" cellpadding="8">
<tr><th>Amount</th><th>Status</th><th>Action</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td>$<?= number_format($row['amount'],2) ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <?php if ($row['status']=='unpaid'): ?>
        <form method="POST" style="display:inline">
            <input type="hidden" name="pay_id" value="<?= $row['id'] ?>">
            <button type="submit">Pay</button>
        </form>
        <?php else: ?>Paid<?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>
