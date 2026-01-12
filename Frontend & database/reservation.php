<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Chhayabrita Reservation</title>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.css" />
    
        
                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->



</head>


<body class="bg">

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
    <!--<div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 pad-nill">
               <div class="video_box inner_video"> 
                    <video src="videos/mango leaves.mp4" loop autoplay></video>
                    <div class="video_caption">Frying luchi by the well</div>
               </div>
               
            </div>
        </div>
    </div>-->
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <p class="poem extra_padding pad-top-0">
                    Or should that be, don’t plan your stay? 
                    <br><br>
                    For the best things about Chhayabrita<br>
                    come unplanned and unannounced.<br>
                    A chance summer shower<br>
                    that shakes the fruit trees and puts green<br>
                    mango chutney on the lunch menu.<br>
                    The yellow, brown and white flurry<br>
                    of a Harichacha bird mid-commute.<br>
                    A book you lost midway through<br>
                    and could never find a copy of since, waiting<br>
                    for you, slightly dog-eared, in the reading<br>
                    nook of the living room.
                    <br><br>
                    The calendar is below.<br>
                    Choose your days of serinity.
                </p>
            </div>
        </div>
        <div class="row">
            <div class="love_form">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group text-center">
                            <span id="ContentPlaceHolder1_lblMsg" style="color:Red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label>Select Date</label>
                             <input id="date-range15" size="60" value="">                   
                        </div>
                    </div>
                   <!-- <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label>DEPARTURE</label>
                            <input name="ctl00$ContentPlaceHolder1$txtDeparture" type="text" id="ContentPlaceHolder1_txtDeparture" class="input_100 date_pick" placeholder="Select Date" />
                        </div>
                    </div> -->
                    <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                         <input type="button" name="ctl00$ContentPlaceHolder1$btnNext" value="Next" id="ContentPlaceHolder1_btnNext" class="stay_btn2" />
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
		<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="demo.js"></script>
<script src="jquery.daterangepicker.js"></script>
        <script>
            $('.input_100.date_pick').datepicker({
                      format: "dd-M-yyyy"
            });
        </script> 
		
<script>
{
	showShortcuts: false,
	beforeShowDay: function(t)
	{
		var valid = !(t.getDay() == 0 || t.getDay() == 6);  //disable saturday and sunday
		var _class = '';
		var _tooltip = valid ? '' : 'weekends are disabled';
		return [valid,_class,_tooltip];
	}
}	
</script>
    </form>
</body>

</html>
