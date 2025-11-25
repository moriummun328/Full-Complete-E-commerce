<?php 

require_once "dbConfig.php";

if(!isset($_SESSION['delivery_man_id'])){
    die("Please login first.");
}

$delivery_id = $_SESSION['delivery_man_id'];

// Fetch current orders (pending or delivered)
$stmt = $DB_con->prepare("SELECT * FROM orders WHERE delivery_man_id=? AND status IN ('pending','delivered') ORDER BY order_date DESC");
$stmt->execute([$delivery_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<h3 class="mt-4">📦 My Current Orders</h3>

<?php if(!empty($orders)): ?>
<table class="table table-bordered table-striped mt-3">
  <thead class="table-dark">
    <tr>
      <th>Order ID</th>
      <th>User</th>
      <th>Phone</th>
      <th>Address</th>
      <th>Status</th>
      <th>Update</th>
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
      <td>
        <form method="post" action="update_status.php" class="d-flex">
          <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
          <select name="status" class="form-select form-select-sm me-2">
            <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="delivered" <?= $order['status']=='delivered'?'selected':'' ?>>Delivered</option>
            <option value="completed" <?= $order['status']=='completed'?'selected':'' ?>>Completed</option>
            <option value="canceled" <?= $order['status']=='canceled'?'selected':'' ?>>Canceled</option>
          </select>
          <button type="submit" class="btn btn-sm btn-success">Update</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
<div class="alert alert-info mt-3">There are no current orders.</div>
<?php endif; ?>

<style>
.table th, .table td {
    vertical-align: middle;
}
</style>
