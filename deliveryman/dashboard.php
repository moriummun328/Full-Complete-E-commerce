<?php
require_once "dbConfig.php";

if(!isset($_SESSION['delivery_man_id'])){
    die("Please login first.");
}

$delivery_id = $_SESSION['delivery_man_id'];

// Pending orders
$stmt = $DB_con->prepare("SELECT COUNT(*) FROM orders WHERE delivery_man_id=? AND status='pending'");
$stmt->execute([$delivery_id]);
$pendingOrders = $stmt->fetchColumn();

// Delivered orders
$stmt = $DB_con->prepare("SELECT COUNT(*) FROM orders WHERE delivery_man_id=? AND status='delivered'");
$stmt->execute([$delivery_id]);
$deliveredOrders = $stmt->fetchColumn();

// Completed orders
$stmt = $DB_con->prepare("SELECT COUNT(*) FROM orders WHERE delivery_man_id=? AND status='completed'");
$stmt->execute([$delivery_id]);
$completedOrders = $stmt->fetchColumn();

// Canceled orders
$stmt = $DB_con->prepare("SELECT COUNT(*) FROM orders WHERE delivery_man_id=? AND status='canceled'");
$stmt->execute([$delivery_id]);
$canceledOrders = $stmt->fetchColumn();

// Recent Orders
$stmt = $DB_con->prepare("SELECT * FROM orders WHERE delivery_man_id=? ORDER BY id DESC LIMIT 5");
$stmt->execute([$delivery_id]);
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<h3 class="fw-bold mb-4">🚚 Delivery Dashboard</h3>

<!-- Stat Cards -->
<div class="row g-3">
  <div class="col-md-3 col-6">
    <div class="card shadow-sm text-center p-3 stat-card bg-warning text-dark">
      <div class="fs-3">⏳</div>
      <h6>Pending</h6>
      <h3><?= $pendingOrders ?></h3>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card shadow-sm text-center p-3 stat-card bg-info text-white">
      <div class="fs-3">🚚</div>
      <h6>Delivered</h6>
      <h3><?= $deliveredOrders ?></h3>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card shadow-sm text-center p-3 stat-card bg-success text-white">
      <div class="fs-3">✅</div>
      <h6>Completed</h6>
      <h3><?= $completedOrders ?></h3>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card shadow-sm text-center p-3 stat-card bg-danger text-white">
      <div class="fs-3">❌</div>
      <h6>Canceled</h6>
      <h3><?= $canceledOrders ?></h3>
    </div>
  </div>
</div>

<!-- Chart -->
<div class="row mt-5">
  <div class="col-md-6">
    <div class="card shadow-sm p-3">
      <h6 class="fw-bold mb-3">📊 Order Summary</h6>
      <canvas id="orderChart"></canvas>
    </div>
  </div>
</div>

<script>
var ctx = document.getElementById('orderChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Delivered', 'Completed', 'Canceled'],
        datasets: [{
            data: [<?= $pendingOrders ?>, <?= $deliveredOrders ?>, <?= $completedOrders ?>, <?= $canceledOrders ?>],
            backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        plugins: { 
          legend: { position: 'bottom', labels: { font: { size: 14 } } }
        }
    }
});
</script>

<!-- Recent Orders Table -->
<div class="row mt-5">
  <div class="col-md-12">
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h6 class="mb-0">🆕 Recent Orders</h6>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($recentOrders)): ?>
              <?php foreach($recentOrders as $order): ?>
                <tr>
                  <td>#<?= $order['id'] ?></td>
                  <td><?= isset($order['customer']) ? htmlspecialchars($order['customer']) : '-' ?></td>
                  <td>
                    <?php
                      $badgeClass = match($order['status']){
                        'pending'   => 'warning',
                        'delivered' => 'info',
                        'completed' => 'success',
                        'canceled'  => 'danger',
                        default     => 'secondary'
                      };
                    ?>
                    <span class="badge bg-<?= $badgeClass ?>">
                      <?= ucfirst($order['status']) ?>
                    </span>
                  </td>
                  <td><?= isset($order['order_date']) ? $order['order_date'] : '-' ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center text-muted">কোনো অর্ডার নেই</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
.stat-card {
  border-radius: 15px;
  transition: all .3s;
}
.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}
</style>
