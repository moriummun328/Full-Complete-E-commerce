<?php
include "dbConfig.php";

$action = $_POST['action'] ?? '';

if($action == "fetch"){
    $stmt = $DB_con->query("SELECT * FROM delivery_men ORDER BY id DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if($rows){
        foreach($rows as $dm){
            echo "<tr>
                <td>{$dm['id']}</td>
                <td>{$dm['name']}</td>
                <td>{$dm['phone']}</td>
                <td>{$dm['email']}</td>
                <td><img src='uploads/{$dm['photo']}' width='60'></td>
                <td>
                    <button onclick='editDeliveryMan({$dm['id']})' class='btn btn-sm btn-warning'>Edit</button>
                    <button onclick='deleteDeliveryMan({$dm['id']})' class='btn btn-sm btn-danger'>Delete</button>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>No delivery men found.</td></tr>";
    }
}

// Add / Update Delivery Man
if($_SERVER['REQUEST_METHOD']=="POST" && !empty($_POST['name'])){
    $id = $_POST['id'] ?? 0;
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_BCRYPT) : '';

    // ✅ Check unique email
    $stmtCheck = $DB_con->prepare("SELECT id FROM delivery_men WHERE email=?");
    $stmtCheck->execute([$email]);
    $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);
    if($existing && $existing['id'] != $id){
        echo "This email is already in use!";
        exit;
    }

    // photo upload
    $photo = "default.jpg";
    if(!empty($_FILES['photo']['name'])){
        $photo = time()."_".rand(100,999).".jpg";
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".$photo);
    }

    if($id > 0){
        // Update
        if($password){
            $stmt = $DB_con->prepare("UPDATE delivery_men SET name=?, phone=?, email=?, photo=?, password=? WHERE id=?");
            $stmt->execute([$name,$phone,$email,$photo,$password,$id]);
        } else {
            $stmt = $DB_con->prepare("UPDATE delivery_men SET name=?, phone=?, email=?, photo=? WHERE id=?");
            $stmt->execute([$name,$phone,$email,$photo,$id]);
        }
        echo "Updated Successfully!";
    } else {
        // Insert
        $stmt = $DB_con->prepare("INSERT INTO delivery_men (name,phone,email,photo,password) VALUES (?,?,?,?,?)");
        $stmt->execute([$name,$phone,$email,$photo,$password]);
        echo "Added Successfully!";
    }
}

// Fetch single Delivery Man for Edit
if($action == "edit"){
    $id = $_POST['id'];
    $stmt = $DB_con->prepare("SELECT * FROM delivery_men WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}

// Delete Delivery Man
if($action == "delete"){
    $id = $_POST['id'];
    $stmt = $DB_con->prepare("DELETE FROM delivery_men WHERE id=?");
    $stmt->execute([$id]);
    echo "Deleted Successfully!";
}
?>
