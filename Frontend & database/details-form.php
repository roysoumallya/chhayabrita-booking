<?php
require('connection.php');
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta charset="utf-8" /><meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<title> Chhayabrita Details Form </title>

        
                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->

</head>
<script>
function validate_application() {
        //$('#img1').hide();
        //alert("123");
        
        var fname = $('#fname').val();
        var lname = $('#lname').val();
        var email = $('#payer_email').val();
        var street = $('#street').val();
        var phone = $('#phone').val();
        var city = $('#city').val();
        var state = $('#state').val();
        var country = $('#country').val();
        var pin = $('#pin').val();

        if (fname == "") {
            $('#fname').focus();
            $('#fname_text').show();
            b = 1;
            return false;
        }
        if (lname == "") {
            $('#lname').focus();
            $('#lname_text').show();
            b = 1;
            return false;
        }
        if (email == "") {
            $('#payer_email').focus();
            $('#email_text').show();
            b = 1;
            return false;
        }
        if (lname == "") {
            $('#lname').focus();
            $('#lname_text').show();
            b = 1;
            return false;
        }
        if (phone == "") {
            $('#phone').focus();
            $('#phone_text').show();
            b = 1;
            return false;
        }
        if (street == "") {
            $('#street').focus();
            $('#street_text').show();
            b = 1;
            return false;
        }
        
        if (city == "") {
            $('#city').focus();
            $('#city_text').show();
            b = 1;
            return false;
        }
        if (state == "") {
            $('#state').focus();
            $('#state_text').show();
            b = 1;
            return false;
        }
        if (country == "") {
            $('#country').focus();
            $('#country_text').show();
            b = 1;
            return false;
        }
        if (pin == "") {
            $('#pin').focus();
            $('#pin_text').show();
            b = 1;
            return false;
        }
        if (b == 1) {

        return false;
        }
        else{

        $('#form1').submit();
       
        return true;
        }
       

}


function ActiveColour(par,par2)
	{
	     
//alert(123);

     //$('#'+par).css('border', '');
	$('#'+par2).hide();
	
	
	
	
	}

</script>
<?php

$bid = $_GET['bid'];
$getbookeddates = "select * from booking_master where Booking_Id='".$bid."'";

$result = mysqli_query($con, $getbookeddates);

$fetchbookeddates = mysqli_fetch_assoc($result);



if(isset($_POST['submit'])) {

    $fname = mysqli_real_escape_string($con, $_POST['fname']);
    $lname = mysqli_real_escape_string($con, $_POST['lname']);
    $email = mysqli_real_escape_string($con, $_POST['payer_email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $street = mysqli_real_escape_string($con, $_POST['street']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $country = mysqli_real_escape_string($con, $_POST['country']);
    $pin = mysqli_real_escape_string($con, $_POST['pin']);

    // $insert_query = "INSERT INTO customer_master(First_Name, Last_Name, Address, Phone, Email, Country, State, City, Pin) 
    // VALUES ('".$fname."','".$lname."','".$street."','".$phone."','".$email."','".$country."','".$state."','".$city."','".$pin."')";
    
    $update_cust_details = "UPDATE booking_master SET First_Name='".$fname."', Last_Name='".$lname."', Email='".$email."',
    Phone='".$phone."', Address='".$street."', City='".$city."', Country='".$country."', State='".$state."', Pin='".$pin."', Status='Payment Pending'  WHERE Booking_Id='".$bid."'";
     //echo $insert_query;
    mysqli_query($con, $update_cust_details);
?>

<script>

// window.location.href = "payment.php?id=<?php //echo $bid; ?>";
</script>
<?php
}

?>
<body class="bg">
    <form method="post" onsubmit="return validate_application()" id="form1" action="https://www.paypal.com/us/cgi-bin/webscr">


        <div class="green_bg">
            <div class="main_wrapper">
                <div class="body_bg">
                                                           
				<!-- link header start -->
				<?php include 'header.php' ?>
				<!-- link header end -->

                    
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                <img src="images/reservation.svg" alt="" class="outside-1">
            </div>
        </div>
    </div>
    
    <div class="container">
        
        <div class="row">
            <div class="poem">
                <h3 class="primary_hdr text-left">YOUR DETAILS</h3>
                    <div class="deatils_form">
                        <div class="text-center">
                            <span id="ContentPlaceHolder1_lblMsg" style="color:Red;">
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="fname_text">First name field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="lname_text">Last name field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="email_text">Email field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="phone_text">Phone number field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="street_text">Street address field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="city_text">City field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="state_text">State field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="country_text">Country field is mandatory </p>
                            <p style="font-size: 16px; margin-top: -10px; display:none;" class="text-danger" id="pin_text">Pin field is mandatory </p>
                            
                            </span>
                        </div>
                        <div class="form-group">
                        <input type="hidden" class="input_100" name="Booking_Id" id="Booking_Id" value="<?php echo $fetchbookeddates['Booking_Id']; ?>">
                        </div>
                        <div class="form-group">
                        <input type="hidden" class="input_100" name="Price" id="Price" value="<?php echo $fetchbookeddates['Total_Price']; ?>">
                        </div>
                        <div class="form-group">
                             <input name="fname" type="text" id="fname" value="<?php echo $fetchbookeddates['First_Name']; ?>" class="input_100" placeholder="First name" autocomplete="off" onkeypress="ActiveColour('fname','fname_text')"/>
                        </div>
                    
                        <div class="form-group">
                             <input name="lname" type="text" id="lname" value="<?php echo $fetchbookeddates['Last_Name']; ?>" class="input_100" placeholder="Last name" autocomplete="off"  onkeypress="ActiveColour('lname','lname_text')"/>
                        </div>
                    
                        <div class="form-group">
                             <input name="email" type="payer_email" id="payer_email" value="<?php echo $fetchbookeddates['Email']; ?>" class="input_100" class="form-group" placeholder="Email" autocomplete="off"  onkeypress="ActiveColour('email','email_text')"/>
                        </div>
                    
                        <div class="form-group">
                             <input name="phone" value="<?php echo $fetchbookeddates['Phone']; ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');" type="text" id="phone" maxlength="10" class="input_100" placeholder="Phone number" AutoComplete="off"  onkeypress="ActiveColour('phone','phone_text')"/>
                        </div>
                    
                        <div class="form-group">
                             <input name="street" type="text" id="street" value="<?php echo $fetchbookeddates['Address']; ?>" class="input_100" placeholder="Street address" autocomplete="off"  onkeypress="ActiveColour('street','street_text')"/>
                        </div>
                       
                        <div class="form-group">
                             <input name="city" type="text" value="<?php echo $fetchbookeddates['City']; ?>" id="city" class="input_100" placeholder="City" autocomplete="off"   onkeypress="ActiveColour('city','city_text')"/>
                        </div>
                        <div class="form-group">
                             <input name="state" type="text" value="<?php echo $fetchbookeddates['State']; ?>" id="state" class="input_100" placeholder="State" autocomplete="off"  onkeypress="ActiveColour('state','state_text')"/>
                        </div>
                        <div class="form-group">
                             <input name="country" type="text" value="<?php echo $fetchbookeddates['Country']; ?>" id="country" class="input_100" placeholder="Country" autocomplete="off"  onkeypress="ActiveColour('country','country_text')"/>
                        </div>
                        <div class="form-group">
                             <input name="pin" type="text" value="<?php echo $fetchbookeddates['Pin']; ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');" id="pin" class="input_100" placeholder="Pin code" autocomplete="off"  onkeypress="ActiveColour('pin','pin_text')"/>
                        </div>

                        <input type="hidden" value="_xclick" name="cmd">
                        <input type="hidden" value="chhayabritachhayabrita@gmail.com" name="business" id="business">
                        <input type="hidden" value="Booking" name="item_name" id="item_name">
                        <input type="hidden" value="1" name="quantity" id="quantity">
                        <input type="hidden" value="<?php echo $fetchbookeddates['Total_Price']; ?>" name="amount" id="amount">
                        <!-- <input type="hidden" value="<?php //echo $fetchbookeddates['Email']; ?>" name="payer_email" id="payer_email"> -->
                        <input type="hidden" value="chhayabritachhayabrita@gmail.com" name="receiver_email" id="receiver_email">
                        <input type="hidden" value="INR" name="currency_code" id="currency_code">
                        <input type="hidden" value="http://chhayabrita.care/return.php?id=<?php echo $bid; ?>" name="return" id="return">
                        <input type="hidden" value="http://chhayabrita.care/cancel.php?id=<?php echo $bid; ?>" name="cancel_return" id="cancel_return">



                        <div class="text-center btn_box">
                             <input type="submit" name="editbooking" value="EDIT BOOKING" id="editbooking" class="stay_btn3" />
                             <input type="submit" name="submit" value="MAKE PAYMENT" id="ContentPlaceHolder1_btnMakePayment" class="stay_btn3" />
                        </div>
                    </div>
                           
            </div>
        </div>
    </div>


            
            <!-- link footer start -->
            <?php include 'footer.php' ?>
            <!-- link footer end -->
            

                </div>
            </div>
        </div>
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/bootstrap-datetimepicker.js"></script>
        <script src="js/owl.carousel.js"></script>
        <script src="js/custom.js"></script>

        <script>
            $('.input_100.date_pick').datepicker({
                      format: "dd-M-yyyy"
            });
        </script> 
    </form>
</body>
</html>
