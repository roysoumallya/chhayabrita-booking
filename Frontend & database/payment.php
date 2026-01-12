<?php
require('connection.php');

$bid = $_REQUEST['id'];

$getbookeddates = "select * from booking_master where Booking_Id='".$bid."'";

$result = mysqli_query($con, $getbookeddates);

$fetchbookeddates = mysqli_fetch_assoc($result);


?>
<html>
<head>
<title></title>
</head>
<body>
    <form action="https://www.paypal.com/us/cgi-bin/webscr" method="post" id="payment_form">
    <input type="hidden" value="_xclick" name="cmd">
        <input type="hidden" value="chhayabritachhayabrita@gmail.com" name="business" id="business">
        <input type="hidden" value="Booking" name="item_name" id="item_name">
        <input type="hidden" value="1" name="quantity" id="quantity">
        <input type="hidden" value="<?php echo $fetchbookeddates['Total_Price']; ?>" name="amount" id="amount">
        <input type="hidden" value="<?php echo $fetchbookeddates['Email']; ?>" name="payer_email" id="payer_email">
        <input type="hidden" value="chhayabritachhayabrita@gmail.com" name="receiver_email" id="receiver_email">
        <input type="hidden" value="INR" name="currency_code" id="currency_code">
        <input type="hidden" value="http://chhayabrita.care/payment.php?id=<?php echo $bid; ?>" name="return" id="return">
        <input type="hidden" value="http://chhayabrita.care/error.php?id=<?php echo $bid; ?>" name="cancel_return" id="cancel_return">
        <!-- <input type="button" onclick="myFunction()" value="Submit form"> -->
    </form>
    <script>
window.onload = function(){
  document.forms['payment_form'].submit();
}
</script>
</body>
</html>