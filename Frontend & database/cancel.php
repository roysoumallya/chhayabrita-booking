<?php
require('connection.php');

$bid = $_REQUEST['id'];

$updatepayment = "update booking_master set Status='Booking Cancelled' where Booking_Id='".$bid."'";

$result = mysqli_query($con, $updatepayment);

?>

<script>
window.location.href="failed.php?id=<?php echo $bid; ?>";
</script>