


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta charset="utf-8" /><meta http-equiv="X-UA-Compatible" content="IE=edge" /><meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />

    <title>Chhayabrita</title>
    <!-- Bootstrap -->


    <link rel="Shortcut Icon" href="images/favicon.png" />
    <link href="https://fonts.googleapis.com/css?family=Fira+Sans:200,300,400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="../use.fontawesome.com/releases/v5.1.0/css/all.css" integrity="sha384-lKuwvrZot6UHsBSfcMvOkWwlCMgc0TaWr+30HWe3a4ltaBwTZhyTEggF5tJv8tbt" crossorigin="anonymous" />
    <link href="css/owl.carousel.css" rel="stylesheet" />
    <link href="css/owl.theme.default.min.css" rel="stylesheet" />
    <link href="css/bootstrap.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
</head>
<body class="bg">
    <form method="post">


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
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="text-center">
                    <span id="ContentPlaceHolder1_lblMsg" style="color:Red;">No room available!</span>
                </div>
                <div id="ContentPlaceHolder1_UpdatePanel1">
	
                <ul class="booking_list clearfix">
                    <li class="bookinghdr">
                        <div class="occupancy">
                            <h5 class="subhdr">OCCUPANCY</h5>
                        </div>
                        <div class="nights">
                            <h5 class="subhdr">NIGHTS</h5>
                            <a href='#' class='edit_date'>Edit dates</a>
                        </div>
                        <div class="tariff">
                            <h5 class="subhdr">TARIFF</h5>
                        </div>
                    </li>
                    
                    
                    
                    
                </ul>
                <div class="total_box clearfix">
                    <span class="total">Total</span>
                    <span class="inrsymbl">
                        <i class="fas fa-rupee-sign"></i>
                        <input name="ctl00$ContentPlaceHolder1$txtTotalAmount" type="text" value="0.00" readonly="readonly" id="ContentPlaceHolder1_txtTotalAmount" class="total_bill" style="text-align: right" />
                    </span>
                </div>
                
</div>
                <div class="meal">
                    <ol type="1">
                        <li>
                            <p>
                                Meals are home cooked and charged extra at <i class="fas fa-rupee-sign"></i> 850 per guest per day.<br>
                                Includes complimentary breakfast, lunch and dinner. Tea or coffee is served twice daily. 
                            </p>
                        </li>
                        <li>
                            <p>
                                Special food requests may have additional charges.
                            </p>
                        </li>
                        <li>
                            <p>
                                Extra bed is <i class="fas fa-rupee-sign"></i> 500 per night.
                            </p>
                        </li>                        
                    </ol>
                </div>
                <div class="policies">
                    <ul class="polisy_list">
                        <li>
                            <a href="#" data-toggle="modal" data-target="#HouseRules">House Rules</a>
                        </li>
                        <!-- Modal -->
                        <div id="HouseRules" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header text-center">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <img src="images/popup.svg" alt="" class="popup_img">
                                    </div>
                                    <div class="modal-body">
                                        <h4>HOUSE RULES</h4>
                                        <ul class="nrml_list">
                                            <li>Not suitable for pets</li>
                                            <li>No parties or events</li>
                                            <li>Check in is anytime after 11 am</li>
                                            <li>Check out by 12 pm (noon)</li>
                                             <li>We do not encourage guest to carry outside food at Chhayabrita.</li>
                                        </ul>
                                        <h4>MEAL TIMINGS</h4>
                                        <ul class="nrml_list">
                                            <li>Breakfast timings 9 am to 11 am</li>
                                            <li>Lunch timing from 1 pm to 2:30 pm</li>
                                            <li>Dinner timing from 9 pm to 11:30 pm</li>
                                        </ul>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <!-- Modal End-->
                        <li>
                            <a href="#" data-toggle="modal" data-target="#cancellationPolicy">Cancellation Policy</a>
                        </li>
                        <!-- Modal -->
                        <div id="cancellationPolicy" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header text-center">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <img src="images/popup.svg" alt="" class="popup_img">
                                    </div>
                                    <div class="modal-body">
                                        <h4>CANCELLATION POLICY</h4>
                                        <ul class="nrml_list">
                                            <li>Free cancellation within 48 hours of booking</li>
                                             <li>75% will be deducted and 25% will be refund of total amount before 14 days of booking.</li>
                                           
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal End-->
                    </ul>
                </div>
                <div class="text-center">
                    <input type="button" name="ctl00$ContentPlaceHolder1$btnNext" value="Next" id="ContentPlaceHolder1_btnNext" class="stay_btn2" />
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
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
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
