<!DOCTYPE html>
<html>
<head>
	<title>Delivery Man Panel</title>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" 
		integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" 
		crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" 
		integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" 
		crossorigin="anonymous"></script>

	<link rel="stylesheet" 
		href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css" 
		integrity="sha512-rt/SrQ4UNIaGfDyEXZtNcyWvQeOq0QLygHluFQcSjaGB04IxWhal71tKuzP6K8eYXYB6vJV4pHkXcmFGGQ1/0w==" 
		crossorigin="anonymous" referrerpolicy="no-referrer" />

	<style type="text/css">
		body {
			margin:0;
			padding:0;
			font-family: Arial, sans-serif;
		}
		.sidebar {
			width: 220px;
			height: 100vh;
			position: fixed;
			background-color: #198754; /* Green for Delivery Panel */
			color: white;
			padding: 20px;
		}
		.sidebar h4 {
			text-align: center;
			margin-bottom: 20px;
		}
		.sidebar a {
			color: white;
			display: block;
			margin: 10px 0;
			text-decoration: none;
			padding: 8px;
			border-radius: 4px;
		}
		.sidebar a:hover {
			background-color: rgba(255,255,255,0.2);
		}
		.content {
			margin-left: 240px;
			padding: 20px;
		}
	</style>
</head>
<body>
	<div class="sidebar">
		<?php
			if(!isset($_SESSION)) session_start();
			require_once __DIR__.'/../dbConfig.php';

			$delivery_id = $_SESSION['delivery_man_id'] ?? null;
			$dName = "Delivery Man";

			if($delivery_id){
				$stmt = $DB_con->prepare("SELECT name FROM delivery_men WHERE id=?");
				$stmt->execute([$delivery_id]);
				$row = $stmt->fetch(PDO::FETCH_ASSOC);
				if($row){
					$dName = $row['name'];
				}
			}
		?>
		<h4>👋 Hello, <?= htmlspecialchars($dName) ?></h4>
		
		<a href="index.php?page=dashboard">🏠 Dashboard</a>
		<a href="index.php?page=my_orders">📦 My Orders</a>
		<a href="index.php?page=order_history">📜 Order History</a>
		<a href="index.php?page=delivery_profile">👤 My Profile</a>
		<a href="delivery_logout.php" class="text-danger">🚪 Logout</a>
	</div>

	<div class="content">
