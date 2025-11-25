
<?php
session_start();
if(!isset($_SESSION['delivery_man_id'])) {
    header("Location: delivery_login.php");
    exit;
}

include "includes/delivery_sidebar.php";
?>

<div id="content">
<?php
$page = $_GET['page'] ?? 'dashboard';
$page = basename($page); // নিরাপত্তা
$pagePath = __DIR__ . "/" . $page . ".php";

if(file_exists($pagePath)) {
    include $pagePath;
} else {
    echo "<h3 class='text-danger'>Page not found!</h3>";
}
?>
</div>
