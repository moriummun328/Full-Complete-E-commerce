<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delivery Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body {
    overflow-x: hidden;
  }
  #sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background-color: #212529; /* একই রঙ যেমন Admin Panel */
    color: white;
    overflow-y: auto;
  }
  #sidebar h4, #sidebar h5 {
    color: white; /* heading text white */
  }
  #sidebar .nav-link {
    color: white; /* links white */
  }
  #sidebar .nav-link:hover {
    background-color: rgba(255,255,255,.2);
    border-radius: 4px;
    color: #fff; /* hover text white */
  }
  #content {
    margin-left: 250px;
    padding: 20px;
  }
  /* Mobile responsive */
  @media (max-width: 992px) {
    #sidebar {
      margin-left: -250px;
      transition: margin .3s;
    }
    #sidebar.active {
      margin-left: 0;
    }
    #content {
      margin-left: 0;
    }
  }
  /* Scrollbar style */
  #sidebar::-webkit-scrollbar {
    width: 6px;
  }
  #sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.3);
    border-radius: 10px;
  }
</style>
</head>
<body>
<div id="sidebar" class="p-3">
  <div class="text-center mb-4">
    <?php
      if(!isset($_SESSION)) session_start();
      require_once __DIR__.'/../dbConfig.php';
      $delivery_id = $_SESSION['delivery_man_id'] ?? null;

      $dPhoto = 'default.jpg';  // এখানে default image থাকবে
      $dName  = 'Delivery Man';

      if($delivery_id) {
        $stmt = $DB_con->prepare("SELECT * FROM delivery_men WHERE id =?");
        $stmt->execute([$delivery_id]);
        $delivery = $stmt->fetch(PDO::FETCH_ASSOC);

        if($delivery) {
          $dPhoto = !empty($delivery['photo']) ? $delivery['photo'] : 'default.jpg';
          $dName  = $delivery['name'];
        }
      }
    ?>
    <img src="../uploads/<?= htmlspecialchars($dPhoto) ?>" 
         class="rounded-circle mb-2 border border-light" width="80" height="80" alt="Delivery Man">
    <h5><?= htmlspecialchars($dName) ?></h5>
  </div>

  <h4 class="mb-3">Delivery Panel</h4>
  <ul class="nav flex-column">
    <li class="nav-item"><a href="index.php?page=dashboard" class="nav-link">🏠 Dashboard</a></li>
    <li class="nav-item"><a href="index.php?page=my_orders" class="nav-link">📦 My Orders</a></li>
    <li class="nav-item"><a href="index.php?page=order_history" class="nav-link">📜 Order History</a></li>
    <li class="nav-item"><a href="index.php?page=delivery_profile" class="nav-link">👤 My Profile</a></li>
    <li class="nav-item"><a href="delivery_logout.php" class="nav-link">🚪 Logout</a></li>
  </ul>
</div>

<!-- Toggle button for mobile -->
<button class="btn btn-success d-lg-none m-2" id="menu-toggle">☰ Menu</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById("menu-toggle").addEventListener("click", function() {
    document.getElementById("sidebar").classList.toggle("active");
  });
</script>
</body>
</html>
