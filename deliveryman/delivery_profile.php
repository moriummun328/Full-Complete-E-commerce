
<?php
require_once "dbConfig.php";

if(!isset($_SESSION['delivery_man_id'])){
    die("Please login first.");
}

$delivery_id = $_SESSION['delivery_man_id'];

// Fetch delivery man info
$stmt = $DB_con->prepare("SELECT * FROM delivery_men WHERE id = ?");
$stmt->execute([$delivery_id]);
$delivery = $stmt->fetch(PDO::FETCH_ASSOC);

$successMsg = '';
$errorMsg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // Update basic info
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Check if profile image is uploaded
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0){
        $imgName = time().'_'.basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/$imgName");
    } else {
        $imgName = $delivery['photo']; // keep old image if not uploaded
    }

    // Update DB
    $stmt = $DB_con->prepare("UPDATE delivery_men SET name=?, phone=?, email=?, photo=? WHERE id=?");
    $stmt->execute([$name, $phone, $email, $imgName, $delivery_id]);

    // Update password if provided
    if(!empty($_POST['new_password'])){
        if($_POST['new_password'] === $_POST['confirm_password']){
            $hashedPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $DB_con->prepare("UPDATE delivery_men SET password=? WHERE id=?");
            $stmt->execute([$hashedPassword, $delivery_id]);
            $successMsg = "Profile & password updated successfully!";
        } else {
            $errorMsg = "New password and confirm password do not match!";
        }
    } else {
        $successMsg = "Profile updated successfully!";
    }

    // Update local array for immediate reflection
    $delivery['name'] = $name;
    $delivery['phone'] = $phone;
    $delivery['email'] = $email;
    $delivery['photo'] = $imgName;
}
?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<h3>👤 My Profile</h3>

<?php if($successMsg): ?>
  <div class="alert alert-success"><?= $successMsg ?></div>
<?php endif; ?>
<?php if($errorMsg): ?>
  <div class="alert alert-danger"><?= $errorMsg ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="mt-3 p-3 border rounded" style="max-width:600px;">
  
  <!-- Profile Image -->
  <?php if(!empty($delivery['photo'])): ?>
    <div class="mb-3 text-center">
      <img src="../uploads/<?= $delivery['photo'] ?>" class="rounded-circle" width="120">
    </div>
  <?php endif; ?>
  
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($delivery['name']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($delivery['phone']) ?>" class="form-control" pattern="\d{11}" title="11 digit phone number" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($delivery['email']) ?>" class="form-control" required>
  </div>
  
  <!-- Profile Image Upload -->
  <div class="mb-3">
    <label>Profile Image</label>
    <input type="file" name="photo" class="form-control">
  </div>
  
  <!-- Password Change -->
  <h5 class="mt-4">Change Password</h5>
  <div class="mb-3">
    <label>New Password</label>
    <input type="password" name="new_password" class="form-control">
  </div>
  <div class="mb-3">
    <label>Confirm Password</label>
    <input type="password" name="confirm_password" class="form-control">
  </div>
  
  <button class="btn btn-primary">Update Profile</button>
</form>

<style>
.alert {
    transition: opacity 0.5s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
</style>

<script>
// Success/Error fade out
setTimeout(() => {
  let alerts = document.querySelectorAll('.alert');
  alerts.forEach(a => a.style.opacity = '0');
}, 3000);
</script>
