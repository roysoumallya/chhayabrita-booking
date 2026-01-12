<?php
require('connection.php');

$bid = $_REQUEST['id'];

$updatepayment = "update booking_master set Status='Booked' where Booking_Id='".$bid."'";

$result = mysqli_query($con, $updatepayment);

?>

<script>
window.location.href="thank-you.php?id=<?php echo $bid; ?>";
</script>

