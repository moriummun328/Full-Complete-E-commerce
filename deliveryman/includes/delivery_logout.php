<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header("Location: delivery_login.php");
exit;
