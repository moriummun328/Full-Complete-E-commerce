<?php
if(session_status() == PHP_SESSION_NONE) session_start();

// Admin check
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../dbConfig.php';

$successMsg = '';
$errorMsg = '';

// Fetch Delivery Men
$stmt = $DB_con->query("SELECT * FROM delivery_men ORDER BY id ASC");
$deliveryMen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h3 class="mt-4">📦 Assigned Orders</h3>

    <?php if($successMsg): ?>
        <div class="alert alert-success"><?= $successMsg ?></div>
    <?php endif; ?>
    <?php if($errorMsg): ?>
        <div class="alert alert-danger"><?= $errorMsg ?></div>
    <?php endif; ?>

    <!-- Delivery Men Table -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Assigned Orders</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($deliveryMen as $d): 
                // Count assigned orders
                $stmtOrders = $DB_con->prepare("SELECT * FROM orders WHERE delivery_man_id = ?");
                $stmtOrders->execute([$d['id']]);
                $orders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);
                $orderCount = count($orders);
            ?>
                <tr>
                    <td><?= $d['id'] ?></td>
                    <td>
                        <img src="../uploads/delivery_men/<?= htmlspecialchars($d['photo']) ?>" 
                             width="50" height="50" class="rounded-circle">
                    </td>
                    <td><?= htmlspecialchars($d['name']) ?></td>
                    <td><?= htmlspecialchars($d['phone']) ?></td>
                    <td><?= htmlspecialchars($d['email']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-info view-orders-btn" 
                                data-orders='<?= json_encode($orders) ?>'>
                            <?= $orderCount ?>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Orders Modal -->
<div class="modal fade" id="ordersModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Assigned Orders</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered" id="ordersTable">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>User</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Product ID</th>
              <th>Quantity</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 & jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    $('.view-orders-btn').on('click', function(){
        var orders = $(this).data('orders');
        var $tbody = $('#ordersTable tbody');
        $tbody.empty();

        if(orders.length === 0) {
            $tbody.append('<tr><td colspan="7" class="text-center">No orders assigned</td></tr>');
        } else {
            orders.forEach(function(o){
                $tbody.append('<tr>'+
                    '<td>'+o.global_order_id+'</td>'+
                    '<td>'+o.user_name+'</td>'+
                    '<td>'+o.phone+'</td>'+
                    '<td>'+o.address+'</td>'+
                    '<td>'+o.product_id+'</td>'+
                    '<td>'+o.quantity+'</td>'+
                    '<td>'+o.status+'</td>'+
                    '</tr>');
            });
        }

        var modal = new bootstrap.Modal(document.getElementById('ordersModal'));
        modal.show();
    });
});
</script>

<style>
    img { object-fit: cover; }
</style>
