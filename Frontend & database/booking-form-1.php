<?php
require('connection.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta charset="utf-8" /><meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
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
<script>
function room_price(){
    var id = [];
    var sum = 0;
    var nights = $('#nights').val();
    
    if ($('#ContentPlaceHolder1_chk3').prop('checked')==true){ 
        $("#ContentPlaceHolder1_chk1").attr("disabled", true);
        $("#ContentPlaceHolder1_chk2").attr("disabled", true);
        $("#ContentPlaceHolder1_chk4").attr("disabled", true);
        $('#ContentPlaceHolder1_chk1').prop('checked', false);
        $('#ContentPlaceHolder1_chk2').prop('checked', false);
        $('#ContentPlaceHolder1_chk4').prop('checked', false);
        
    }
    else{
        $("#ContentPlaceHolder1_chk1").attr("disabled", false);
        $("#ContentPlaceHolder1_chk2").attr("disabled", false);
        $("#ContentPlaceHolder1_chk4").attr("disabled", false);
    }
    
    $(":checkbox:checked").each(function(key){
        id[key] = $(this).val();
        //sum += +id[key]; 
    });
   
    //alert(sum);
    
    $.ajax({
                url: "ajax-total-price.php",
                type: "POST",
                data: { id : id, nights : nights },
                success: function(data) {
                       // alert(data);

                        $("#total").val(data);
                }
                });
    

}

function submit_booking(){
   // alert(123);
    var sln = [];
    var total = $('#total').val();
    var from = $('#from').val();
    var to = $('#to').val();
    // var check1 = $('#ContentPlaceHolder1_chk1').val();
    // var check2 = $('#ContentPlaceHolder1_chk2').val();
    // var check3 = $('#ContentPlaceHolder1_chk3').val();
    // var check4 = $('#ContentPlaceHolder1_chk4').val();
    $(":checkbox:checked").each(function(keys){
        sln[keys] = $(this).val();
        
    });
   
   $.ajax({
                url: "ajax-add-booking.php",
                type: "POST",
                data: { sln : sln, total : total, from : from, to : to },
                success: function(data) {
                        //alert(data);
                        var value = data.split(",");
                    if(value[0]==4){
                        alert('Please select any one option');
                    }
                    else{
                        if(value[0]==1){
                        //alert('Successful');
                        window.location.href="details-form.php?bid="+ value[1];
                    }
                    else{
                        alert('Something wrong');
                    }
                    }
                    
                }
                });


}

</script>


<?php

$dateSelect = $_POST['datepick'];

$str = str_replace(" to ",",",$dateSelect);

$date = explode(',', $str);

$fromdate =  $date[0];

$todate = $date[1];



$from_date = date_create($date[0]);
$to_date = date_create($date[1]);

$interval = date_diff($from_date, $to_date);
   
$total_days =  $interval->format('%a');





 $RoomSearch="SELECT * FROM booking_master WHERE Status='Booked' 
 and (((From_Date between '".date('Y-m-d',strtotime($date[0]))."' and  '".date('Y-m-d',strtotime($date[1]))."')
  or (DATE_ADD(To_Date, INTERVAL 0 DAY) between '".date('Y-m-d',strtotime($date[0]))."'
   and  '".date('Y-m-d',strtotime($date[1]))."')) or ('".date('Y-m-d',strtotime($date[1]))."' between To_Date and 
   DATE_ADD(From_Date, INTERVAL -1 DAY)) or ('".$date[0]."' between To_Date and DATE_ADD(From_Date, INTERVAL -1 DAY)))";
 
 $result_data= mysqli_query($con, $RoomSearch);
  
 
   $fetchdata = mysqli_fetch_all($result_data, MYSQLI_ASSOC);
 $FF=0;
 $GF=0;
 $SQ=0;
   foreach($fetchdata as $fetch_data){
       
     if ($fetch_data['First_Floor']=='yes')
     {
         $FF=1;
     }
 
     if ($fetch_data['Ground_Floor']=='yes')
     {
         $GF=1;
     }
 
     if ($fetch_data['Service_Quarter']=='yes')
     {
         $SQ=1;
     }
    }

 ?>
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
                    <span id="ContentPlaceHolder1_lblMsg" style="color:Red;"></span>
                </div>
                <div id="ContentPlaceHolder1_UpdatePanel1">

                

                <ul class="booking_list clearfix" onchange="room_price()">
                    <li class="bookinghdr">
                        <div class="occupancy">
                            <h5 class="subhdr">OCCUPANCY</h5>
                        </div>
                        <div class="nights">
                            <h5 class="subhdr">NIGHTS</h5>
                            <a href='reservation1.php' class='edit_date'>Edit dates</a>
                        </div>
                        <div class="tariff">
                            <h5 class="subhdr">TARIFF</h5>
                        </div>
                    </li>

                    <input type="hidden" value="<?php echo $date[0]; ?>" id="from">
                    <input type="hidden" value="<?php echo $date[1]; ?>" id="to">
                   <?php if($FF==1){ 
                       echo '';
                   }
                   else{
                       ?>
                    <li id="ContentPlaceHolder1_li1">
                        <div class="occupancy">
                        <?php
                         $getFirst = "SELECT * FROM room_master where Active ='yes' and Floor_Type='First floor'";
 
                         $resultFirst = mysqli_query($con, $getFirst);
                         
                        
                         $fetchFirst = mysqli_fetch_assoc($resultFirst);
                        
                        
                        ?>
                            <input id="ContentPlaceHolder1_chk1" value="<?php echo $fetchFirst['Price']; ?>" type="checkbox" name="room" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chk1\&#39;,\&#39;\&#39;)&#39;, 0)" />
                            <label for="ContentPlaceHolder1_chk1" class="floor">
                                <span>
                                    <span id="ContentPlaceHolder1_lblOccupancy1">First Floor</span></span>
                                    Double occupancy suite with attached bathroom, private dining area, open terrace overlooking the garden
                            </label>
                        </div>
                        <div class="nights">
                            <input name="nights" type="text" value="<?php echo $total_days; ?>" readonly="readonly" id="nights" class="no_of_days" />
                            
                        </div>
                        <div class="tariff">
                            <p class="amount">
                                <span><i class="fas fa-rupee-sign"></i>
                                    <span id="price"><?php echo $fetchFirst['Price']; ?></span></span><br>
                                per night
                            </p>
                        </div>
                    </li>
                    <?php } ?>
                    <?php if($GF==1){ 
                       echo '';
                   }
                   else{
                       ?>
                    <li id="ContentPlaceHolder1_li1">
                        <div class="occupancy">
                        <?php
                         $getGround = "SELECT * FROM room_master where Active ='yes' and Floor_Type='Ground floor'";
 
                         $resultGround = mysqli_query($con, $getGround);
                         
                        
                         $fetchGround = mysqli_fetch_assoc($resultGround);
                                         
                        
                        ?>
                            <input id="ContentPlaceHolder1_chk2" value="<?php echo $fetchGround['Price']; ?>" type="checkbox" name="room" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chk1\&#39;,\&#39;\&#39;)&#39;, 0)" />
                            <label for="ContentPlaceHolder1_chk2" class="floor">
                                <span>
                                    <span id="ContentPlaceHolder1_lblOccupancy1">Ground floor</span></span>
                                    Two double rooms with attached bathrooms
                            </label>
                        </div>
                        <div class="nights">
                            <input name="nights" type="text" value="<?php echo $total_days; ?>" readonly="readonly" id="nights" class="no_of_days" />
                            
                        </div>
                        <div class="tariff">
                            <p class="amount">
                                <span><i class="fas fa-rupee-sign"></i>
                                    <span id="price"><?php echo $fetchGround['Price']; ?></span></span><br>
                                per night
                            </p>
                        </div>
                    </li>
                    <?php } ?>
                    <?php if($FF==1 || $GF==1 || $SQ==1){
                        echo '';
                    }else{

                     ?>
                    <li id="ContentPlaceHolder1_li1">
                        <div class="occupancy">
                        <?php
                         $getFull = "SELECT * FROM room_master where Active ='yes' and Floor_Type='Full house'";
 
                         $resultFull = mysqli_query($con, $getFull);
                         
                        
                         $fetchFull = mysqli_fetch_assoc($resultFull);
                                         
                        
                        ?>
                            <input id="ContentPlaceHolder1_chk3" value="<?php echo $fetchFull['Price']; ?>" type="checkbox" name="room" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chk1\&#39;,\&#39;\&#39;)&#39;, 0)" />
                            <label for="ContentPlaceHolder1_chk3" class="floor">
                                <span>
                                    <span id="ContentPlaceHolder1_lblOccupancy1">Full house</span></span>
                                    Occupancy of maximum nine guests
                            </label>
                        </div>
                        <div class="nights">
                            <input name="nights" type="text" value="<?php echo $total_days; ?>" readonly="readonly" id="nights" class="no_of_days" />
                            
                        </div>
                        <div class="tariff">
                            <p class="amount">
                                <span><i class="fas fa-rupee-sign"></i>
                                    <span id="price"><?php echo $fetchFull['Price']; ?></span></span><br>
                                per night
                            </p>
                        </div>
                    </li>
                   <?php } ?>
                    
                    <?php if($SQ==1){ 
                       echo '';
                   }
                   else{
                       ?>
                    <li id="ContentPlaceHolder1_li1">
                        <div class="occupancy">
                        <?php
                         $getService = "SELECT * FROM room_master where Active ='yes' and Floor_Type='Service quarter'";
 
                         $resultService = mysqli_query($con, $getService);
                         
                        
                         $fetchService = mysqli_fetch_assoc($resultService);
                                         
                        
                        ?>
                            <input id="ContentPlaceHolder1_chk4" value="<?php echo $fetchService['Price']; ?>" type="checkbox" name="room" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chk1\&#39;,\&#39;\&#39;)&#39;, 0)" />
                            <label for="ContentPlaceHolder1_chk4" class="floor">
                                <span>
                                    <span id="ContentPlaceHolder1_lblOccupancy1">Service quarter</span></span>
                                    Single occupancy for chauffeur or maid
                            </label>
                        </div>
                        <div class="nights">
                            <input name="nights" type="text" value="<?php echo $total_days; ?>" readonly="readonly" id="nights" class="no_of_days" />
                            
                        </div>
                        <div class="tariff">
                            <p class="amount">
                                <span><i class="fas fa-rupee-sign"></i>
                                    <span id="price"><?php echo $fetchService['Price']; ?></span></span><br>
                                per night
                            </p>
                        </div>
                    </li>
                    <?php } ?>
                </ul>
               
                <div class="total_box clearfix">
                    <span class="total">Total</span>
                    <span class="inrsymbl">
                        <i class="fas fa-rupee-sign"></i>
                        <input name="TotalAmount" id="total" type="text" value="0.00" readonly="readonly" id="ContentPlaceHolder1_txtTotalAmount" class="total_bill" style="text-align: right" />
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
                    <input type="button" onclick="submit_booking()" name="submit" value="Next" id="ContentPlaceHolder1_btnNext" class="stay_btn2" />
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
