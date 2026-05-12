<?php
session_start();
include 'connect.php';

if(isset($_POST['btnLogin'])){
    $username = mysqli_real_escape_string($conn, $_POST['txtusername']);
    $password = $_POST['txtpassword'];

    $sql = "SELECT * FROM tbluseraccount WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if($row = mysqli_fetch_array($result)){
        if($password == $row['password'] || password_verify($password, $row['password'])){
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // REDIRECT LOGIC
            if($row['role'] == 'admin'){
                // Change this to admin_requests.php to see/accept bookings
                header("Location: admin_requests.php");
            } else {
                header("Location: reserve_facility.php");
            }
            exit(); 
        } else {
            $error = "Incorrect Password";
        }
    } else {
        $error = "User not found";
    }
}

// NOW include the header after the redirect logic
require_once 'includes/header.php'; 
?>

<div class="container mt-5">
    <?php if(isset($error)) echo "<script>alert('$error');</script>"; ?>
    
    <div class="col-md-4 offset-md-4 card p-4 shadow" style="border: 2px solid #800000;">
        <h3 class="text-center" style="color: #800000;">LOGIN</h3>
        <form method="post">
            <input type="text" name="txtusername" class="form-control mb-3" placeholder="Username / ID" required>
            <input type="password" name="txtpassword" class="form-control mb-3" placeholder="Password" required>
            <button type="submit" name="btnLogin" class="btn btn-maroon btn-block" style="background-color: #800000; color: #FFD700;">ENTER</button>
        </form>
    </div>
</div>