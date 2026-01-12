<?php 
// include('../connection.php');
require('../connection.php');

$id = $_POST["id"];

$update_qry = "UPDATE booking_master SET Status = 'Booking Cancelled' where SLN='".$id."'";

$result2 = mysqli_query($con, $update_qry);
        echo 1;