<?php 
session_start();
include 'connect.php';

// Security Check
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'student'){
    header("Location: index.php");
    exit();
}

$error_msg = "";

// Handle the POST request
if(isset($_POST['btnReserve'])){
    $student_id = $_SESSION['username'];
    $facility_id = mysqli_real_escape_string($conn, $_POST['facility_id']);
    $res_date = $_POST['res_date'];
    $time_slot = mysqli_real_escape_string($conn, $_POST['time_slot']);
    
    // FINAL SERVER-SIDE CHECK (In case two people submit at the exact same second)
    $conflict_sql = "SELECT * FROM tblreservations 
                     WHERE facility_id = '$facility_id' 
                     AND reservation_date = '$res_date' 
                     AND time_slot = '$time_slot' 
                     AND status = 'Approved'";
    
    $conflict_result = mysqli_query($conn, $conflict_sql);

    if(mysqli_num_rows($conflict_result) > 0){
        $error_msg = "Sorry! Someone just took that spot. Please try a different room or time.";
    } else {
        $sql = "INSERT INTO tblreservations (student_id, facility_id, reservation_date, time_slot, status) 
                VALUES ('$student_id', '$facility_id', '$res_date', '$time_slot', 'Pending')";
        
        if(mysqli_query($conn, $sql)){
            echo "<script>alert('Reservation Sent!'); window.location.href='my_reservations.php';</script>";
            exit();
        }
    }
}

require_once 'includes/header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow" style="border: 2px solid #800000;">
                <div class="card-header text-center" style="background-color: #800000; color: #FFD700;">
                    <h3>BOOK A FACILITY</h3>
                </div>
                <div class="card-body">
                    
                    <?php if($error_msg != ""): ?>
                        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="form-group">
                            <label>1. Pick Date:</label>
                            <input type="date" name="res_date" class="form-control" id="res_date" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>2. Pick Time Slot:</label>
                            <select name="time_slot" class="form-control" id="time_slot" required>
                                <option value="">-- Choose Time --</option>
                                <option>08:00 AM - 10:00 AM</option>
                                <option>10:00 AM - 12:00 PM</option>
                                <option>01:00 PM - 03:00 PM</option>
                                <option>03:00 PM - 05:00 PM</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>3. Available Facilities:</label>
                            <select name="facility_id" class="form-control" required>
                                <option value="">-- Select Space --</option>
                                <?php
                                // This query selects facilities that are NOT already approved for a given time
                                // For a basic PHP setup, we show all 'Available' status rooms.
                                // The conflict check happens on SUBMIT to keep the code simple and reliable.
                                $res = mysqli_query($conn, "SELECT * FROM tblfacilities WHERE status='Available'");
                                while($row = mysqli_fetch_array($res)){
                                    echo "<option value='".$row['facility_id']."'>".$row['facility_name']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <button type="submit" name="btnReserve" class="btn btn-maroon btn-block mt-3">
                            SUBMIT REQUEST
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>