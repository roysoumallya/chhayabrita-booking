<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta charset="utf-8" /><meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<title> Chhayabrita Details Form </title>

        
                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->

</head>
<body class="bg">
    <form method="post" id="form1">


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
                            <span id="ContentPlaceHolder1_lblMsg" style="color:Red;"></span>
                        </div>
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtFirstName" type="text" id="ContentPlaceHolder1_txtFirstName" class="input_100" placeholder="First name" AutoComplete="off" required />
                        </div>
                    
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtLastName" type="text" id="ContentPlaceHolder1_txtLastName" class="input_100" placeholder="Last name" AutoComplete="off" required />
                        </div>
                    
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtEmail" type="text" id="ContentPlaceHolder1_txtEmail" class="input_100" class="form-group" placeholder="Email" AutoComplete="off" required />
                        </div>
                    
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtPhoneNumber" type="text" id="ContentPlaceHolder1_txtPhoneNumber" class="input_100" placeholder="Phone number" AutoComplete="off" required />
                        </div>
                    
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtStreetAddress" type="text" id="ContentPlaceHolder1_txtStreetAddress" class="input_100" placeholder="Street address" AutoComplete="off" required />
                        </div>
                       
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtCity" type="text" id="ContentPlaceHolder1_txtCity" class="input_100" placeholder="City" AutoComplete="off" required />
                        </div>
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtState" type="text" id="ContentPlaceHolder1_txtState" class="input_100" placeholder="State" AutoComplete="off" required />
                        </div>
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtCountry" type="text" id="ContentPlaceHolder1_txtCountry" class="input_100" placeholder="Country" AutoComplete="off" required />
                        </div>
                        <div class="form-group">
                             <input name="ctl00$ContentPlaceHolder1$txtPinCode" type="text" id="ContentPlaceHolder1_txtPinCode" class="input_100" placeholder="Pin code" AutoComplete="off" required />
                        </div>
                        <div class="text-center btn_box">
                             <input type="submit" name="ctl00$ContentPlaceHolder1$btnEditBooking" value="EDIT BOOKING" id="ContentPlaceHolder1_btnEditBooking" class="stay_btn3" />
                             <input type="button" name="ctl00$ContentPlaceHolder1$btnMakePayment" value="MAKE PAYMENT" id="ContentPlaceHolder1_btnMakePayment" class="stay_btn3" />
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
