<?php
require('connection.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Chhayabrita Reservation</title>
<link rel="stylesheet" href="daterangepicker.min.css"/>
    
        
                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->



</head>
<script>
function date_between(){
    var dateSelect = $('#date-range1110').val();
    //alert(dateSelect);
    $.ajax({
                url: "ajax-booking.php",
                type: "POST",
                data: { dateSelect : dateSelect },
                success: function(data) {
                       // alert(data);
                    //alert(data[]);
                    var value = data.split(",");
            
                    window.location.href = "booking-form-1.php?from=" + value[0] + "&to=" +value[1];
                }
                });
}
</script>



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
                             <input id="date-range1110" size="40" value="">                 
                        </div>
                    </div>
                   <!-- <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label>DEPARTURE</label>
                            <input name="ctl00$ContentPlaceHolder1$txtDeparture" type="text" id="ContentPlaceHolder1_txtDeparture" class="input_100 date_pick" placeholder="Select Date" />
                        </div>
                    </div> -->
                    <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                         <input type="button" onclick="date_between()" name="ctl00$ContentPlaceHolder1$btnNext" value="Next" id="ContentPlaceHolder1_btnNext" class="stay_btn2" />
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
       
        <script src="js/bootstrap.min.js"></script>
     
       
		 <script src="jquery.min.js"></script>
		<script src="moment.min.js"></script>
<script src="demo.js"></script>
<script src="jquery.daterangepicker.js"></script>

<?php

$getbookeddates = "select * from booking_master where Status = 'Booked' and To_Date > '".Date()."' and Full_House='yes'";

$result = mysqli_query($con, $getbookeddates);

$fetchbookeddates = mysqli_fetch_all($result, MYSQLI_ASSOC);
$x=1;
foreach ($fetchbookeddates as $fetchdates) {
    
    $begin = new DateTime( $fetchdates['From_Date'] );
    $end = new DateTime( $fetchdates['To_Date'] );
    $end = $end->modify( '+1 day' );

    $interval = new DateInterval('P1D');
    $daterange = new DatePeriod($begin, $interval ,$end);
    $$x = new DatePeriod($begin, $interval ,$end);
    $x=$x+1;

    foreach($daterange as $date){
        $intervaldates[] =  $date->format("Y-m-d");
    }
    // implode(',',$intervaldates);
    // explode(',',$intervaldates);
}
// }
$unique_dates = array_unique($intervaldates);
//  print_r($unique_dates);

$invalid_date = implode('","',  $intervaldates ).'"';
// echo $invalid_date; 
?>
<script>
    
   $('#date-range1110').dateRangePicker(
	{
		autoClose: true,
        minDays : 2,
		format: 'DD-MMM-YYYY',
	    separator: ' to ',
	    startDate: new Date(),
	    selectForward: true,
	
	beforeShowDay: function(t)
	{
       
        
         invalid_dates = [<?php echo '"'.$invalid_date;  ?>];

        
        
		 //invalid_dates = ['2021-03-25', '2021-03-28', '2021-04-15'];
		//var valid = !(t.getDay() == 0 || t.getDay() == 6 || invalid_dates.indexOf(moment(t).format('YYYY-MM-DD');  //disable saturday and sunday
		var valid = !(invalid_dates.indexOf(moment(t).format('YYYY-MM-DD')) > -1);
		var _class = '';
		var _tooltip = valid ? '' : 'sold out';
		return [valid,_class,_tooltip];
	}
	});
</script>
<?php //} ?>

    <script>
        $(function () {
            $('a.show-option').click(function (evt) {
                evt.preventDefault();
                $(this).siblings('.options').slideToggle();
            });
        })
    </script>
    </form>
</body>

</html>
