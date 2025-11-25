<?php 
include 'dbConfig.php';

$errmsg = '';
$successmsg = '';

if (isset($_GET['id'])) {
    $decoded_id = base64_decode(urldecode($_GET['id']));
    $stmt = $DB_con->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$decoded_id]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        $errmsg = "Category not found.";
    } else {
        // Delete category
        $stmtDel = $DB_con->prepare("DELETE FROM categories WHERE id=?");
        if ($stmtDel->execute([$decoded_id])) {
            $successmsg = "Category '" . htmlspecialchars($category['category_name']) . "' deleted successfully.";
        } else {
            $errmsg = "Failed to delete category.";
        }
    }
} else {
    $errmsg = "Invalid request. ID not found.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Category</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width: 500px;">
  <?php if (!empty($successmsg)): ?>
    <div class="alert alert-success"><?php echo $successmsg;?></div>
    <a href="index.php?page=categories" class="btn btn-primary mt-3">Back to Categories</a>
  <?php elseif (!empty($errmsg)): ?>
    <div class="alert alert-danger"><?php echo $errmsg; ?></div>
    <a href="index.php?page=categories" class="btn btn-secondary mt-3">Back</a>
  <?php endif; ?>
</div>

</body>
</html>
