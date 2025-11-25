<?php
session_start();
include "dbConfig.php";

$errorMsg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if($email && $password) {
        $stmt = $DB_con->prepare("SELECT * FROM delivery_men WHERE email=?");
        $stmt->execute([$email]);
        $dm = $stmt->fetch(PDO::FETCH_ASSOC);

        if($dm && password_verify($password, $dm['password'])) {
            $_SESSION['delivery_logged_in'] = $dm['id'];
            $_SESSION['delivery_man_id'] = $dm['id'];
            $_SESSION['delivery_man'] = $dm['id'];
            $_SESSION['delivery'] = $dm['id'];
                header("Location: index.php");
                
            exit;
        } else {
            $errorMsg = "Invalid email or password!";
        }
    } else {
        $errorMsg = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delivery Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center">Delivery Men Login</div>
                <div class="card-body">
                    <?php if($errorMsg): ?><div class="alert alert-danger"><?= $errorMsg ?></div><?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
