<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "dbConfig.php";

if(!isset($_SESSION['delivery_logged_in'])){
    die("Please login first.");
}

$delivery_id = $_SESSION['delivery_logged_in'];

// Fetch unique completed or canceled orders
$stmt = $DB_con->prepare("
    SELECT DISTINCT o.global_order_id, o.user_name, o.phone, o.address, o.status, o.order_date
    FROM orders o
    WHERE o.delivery_man_id=? AND o.status IN ('completed','canceled')
    ORDER BY o.order_date DESC
");
$stmt->execute([$delivery_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- SweetAlert2 for Admin Notification -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if(isset($_SESSION['success'])): ?>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '<?= $_SESSION['success'] ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php unset($_SESSION['success']); endif; ?>
</script>

<h3 class="mt-4">📜 Order History</h3>

<?php if(!empty($orders)): ?>
<table class="table table-striped mt-3">
  <thead class="table-dark">
    <tr>
      <th>Order ID</th>
      <th>User</th>
      <th>Phone</th>
      <th>Address</th>
      <th>Status</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($orders as $order): ?>
      <tr>
        <td><?= htmlspecialchars($order['global_order_id']) ?></td>
        <td><?= htmlspecialchars($order['user_name']) ?></td>
        <td><?= htmlspecialchars($order['phone']) ?></td>
        <td><?= htmlspecialchars($order['address']) ?></td>
        <td><?= ucfirst($order['status']) ?></td>
        <td><?= htmlspecialchars($order['order_date']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
<div class="alert alert-info mt-3">No order history found.</div>
<?php endif; ?>
