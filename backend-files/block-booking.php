<?php 
// include('../connection.php');
require('../connection.php');
if(!isset($_COOKIE['ch_id'])){
  ?>
<script>
window.location.href = "login.php";
</script>
<?php
  //header('location:index.php');
 
}
?>
<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<title>CHHAYABRITA - BACKEND</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="description" content="" />
<meta name="keywords" content="">
 
<?php include 'headerlink_css.php'; ?>
<link rel="stylesheet" href="daterangepicker.min.css"/>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<link rel="stylesheet" href="datepicker/jquery-ui.css">
	<script src="https://kit.fontawesome.com/c678ced25f.js" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="files/bower_components/switchery/css/switchery.min.css">
	
<style type="text/css">
	.fancybox-custom .fancybox-skin {
		box-shadow: 0 0 50px #222;
	}
	.table td, .table th {
    padding:5px 5px !important;
}
.img  i{
  visibility:hidden;
}
.img:hover  i {
 visibility:visible;
}

.cross-icon{color: red;
    margin-left: 18px;}
    
    .tick-icon{color: green;}
.checkbox-fade label input[type=checkbox]{display: inherit !important;}
</style>

</head>
<script>
function room_price(){
    // var id = [];
    // var sum = 0;
    // var nights = $('#nights').val();
    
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
    
    // $(":checkbox:checked").each(function(key){
    //     id[key] = $(this).val();
    //     //sum += +id[key]; 
    // });
   
    // //alert(sum);
    
    // $.ajax({
    //             url: "ajax-total-price.php",
    //             type: "POST",
    //             data: { id : id, nights : nights },
    //             success: function(data) {
    //                    // alert(data);

    //                     $("#total").val(data);
    //             }
    //             });
    

}

function dateselected(){

var from_Date = $('#from_Date').val();
var to_Date = $('#to_Date').val();
$.ajax({
                url: "ajax-date.php",
                type: "POST",
                data: { from_Date : from_Date, to_Date : to_Date },
                success: function(data) {
                        //alert(data);
                          var value = data.split(",");
                        if(value[0]==1){
                          $('#FF').hide();
                        }
                        if(value[1]==1){
                          $('#GF').hide();
                        }
                        if(value[0]==1 || value[1]==1 || value[2]==1){
                          $('#FH').hide();
                        }
                        if(value[2]==1){
                          $('#SQ').hide();
                        }
                        if(value[3]==1){
                          $('#FF').hide();
                          $('#FH').hide();
                          $('#GF').hide();
                          $('#SQ').hide();
                          $('#NR').show();
                        }
                        if(value[0]==1 && value[1]==1 && value[2]==1){
                          $('#FF').hide();
                          $('#FH').hide();
                          $('#GF').hide();
                          $('#SQ').hide();
                          $('#NR').show();
                        }
                        // else{
                        //   $('#FF').show();
                        //   $('#FH').show();
                        //   $('#GF').show();
                        //   $('#SQ').show();
                        //   $('#NR').hide();
                        // }
                        
                        // $("#floor").val(data);
                }
                });
}


function submit_booking(){
   // alert(123);
    var sln = [];
    var total = $('#total').val();
    var from = $('#from_Date').val();
    var to = $('#to_Date').val();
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
                        alert('Successful');
                        window.location.href="block-booking.php";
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
// $from_date = date_create($_POST['from']);
// $to_date = date_create($_POST['to']);

// $interval = date_diff($from_date, $to_date);
   
// $total_days =  $interval->format('%a');

// $RoomSearch="SELECT * FROM booking_master WHERE Status='Booked' 
// and (((From_Date between '".date('Y-m-d',strtotime($_POST['from']))."' and  '".date('Y-m-d',strtotime($_POST['to']))."')
//  or (DATE_ADD(To_Date, INTERVAL -1 DAY) between '".date('Y-m-d',strtotime($_POST['from']))."'
//   and  '".date('Y-m-d',strtotime($_POST['to']))."')) or ('".date('Y-m-d',strtotime($_POST['to']))."' between To_Date and 
//   DATE_ADD(From_Date, INTERVAL -1 DAY)) or ('".$_POST['from']."' between To_Date and DATE_ADD(From_Date, INTERVAL -1 DAY)))";

// $result_data= mysqli_query($con, $RoomSearch);
 

//   $fetchdata = mysqli_fetch_all($result_data, MYSQLI_ASSOC);
// $FF=0;
// $GF=0;
// $SQ=0;
//   foreach($fetchdata as $fetch_data){
      
//     if ($fetch_data['First_Floor']=='yes')
//     {
//         $FF=1;
//     }

//     if ($fetch_data['Ground_Floor']=='yes')
//     {
//         $GF=1;
//     }

//     if ($fetch_data['Service_Quarter']=='yes')
//     {
//         $SQ=1;
//     }
//    }



?>
<body>

<div class="loader-bg">
<div class="loader-bar"></div>
</div>

<div id="pcoded" class="pcoded">
<div class="pcoded-overlay-box"></div>

<?php include'header.php'?>

<div class="pcoded-main-container">
<div class="pcoded-wrapper">

<?php include'sidebar.php'?>


<div class="pcoded-content">



<div class="pcoded-inner-content">
<div class="main-body">
<div class="page-wrapper">
<div class="page-body">

<div class="row">

<div class="col-md-12 col-xl-12">

<div class="card">
<div class="card-header">
<h5>Block Booking</h5>
</div>
<div class="card-block">
<form method="post" action="#">
<div class="form-group row" onchange="dateselected()">

    <!-- <input type="hidden" name="from" value="" id="from">-->
    <input type="hidden" name="total" value="" id="total"> 

<!-- <span onchange="dateselected()"> -->
<div class="col-sm-3">
<div class="form-group">
<label>Check-In</label>
<input type="text" name="from_Date" id="from_Date" class="form-control" placeholder="dd/mm/yy">
</div>
</div>
<div class="col-sm-3">
<div class="form-group">
<label>Check-Out</label>
<input type="text" name="to_Date" id="to_Date" class="form-control" placeholder="dd/mm/yy">
</div>
</div>
<!-- </span> -->
<div class="col-sm-6" id="floor">
<div class="form-group">
<label>Occupancy</label>
   <div class="col-sm-12" style="padding: 0;margin-top: 5px;"  onchange="room_price()">
                        
                                    
                                    <div class="checkbox-fade fade-in-primary" id="FF">
                                      <label>
                                        <input type="checkbox" id="ContentPlaceHolder1_chk1" value="4000.00">
                                        
                                        <span>First Floor</span>
                                      </label>
                                    </div>
                                   
                                    <div class="checkbox-fade fade-in-primary" id="GF">
                                      <label>
                                        <input type="checkbox" id="ContentPlaceHolder1_chk2" value="6500.00">
                                        
                                        <span>Ground Floor</span>
                                      </label>
                                    </div>
                                    
                                    <div class="checkbox-fade fade-in-primary" id="FH">
                                      <label>
                                        <input type="checkbox" id="ContentPlaceHolder1_chk3" value="9500.00">
                                        
                                        <span>Full House</span>
                                      </label>
                                    </div>
                                   
                                    <div class="checkbox-fade fade-in-primary" id="SQ">
                                      <label>
                                        <input type="checkbox" id="ContentPlaceHolder1_chk4" value="550.00">
                                        
                                        <span>Service Quarter

                                      </span>
                                      </label>
                                    </div>
                                    
                                    <p class="text-danger" style="display:none;" id="NR">No Room Available</p>
                                  </div>
    </div>
</div>


<div class="col-sm-12">
<div class="form-group">
<label class="heading">Remarks</label>
<textarea class="form-control" id="Remarks" name="Remarks" autocomplete="off" style="resize:none;height: auto;" rows="3" placeholder="Enter Remarks"></textarea>
</div>
</div>


<div class="col-sm-12">
<div class="row" style="float: right;">
<div class="col-sm-12">
<div class="form-group">
<input class="form-control btn-danger" name="block" id="block" type="button" onclick="submit_booking()" value="Block Booking" style="height: 40px;">
</div>
</div>
    </div>
</div>


</div>
</form>
</div>
</div>

</div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php include'headerlink_js.php' ?>

<script type="text/javascript" src="lib/jquery.mousewheel.pack.js"></script>

<script type="text/javascript" src="source/jquery.fancybox.pack.js"></script>
<link rel="stylesheet" type="text/css" href="source/jquery.fancybox.css" media="screen" />
<script type="text/javascript" src="files/bower_components/switchery/js/switchery.min.js"></script>

  
<script>
$(document).ready(function() {
	$(".various").fancybox({
		maxWidth	: 650,
		maxHeight	: 400,
		fitToView	: true,
		width		: '100%',
		height		: '100%',
		autoSize	: false,
		closeClick	: false,
		openEffect	: 'none',
		closeEffect	: 'none',
		 
	}); 
});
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
</script>
 <script language="javascript">
  $(function() {
    $( "#from_Date" ).datepicker({
	  dateFormat: 'dd-mm-yy',
      defaultDate: "-1d",
      changeMonth: true,
	  changeYear: true,
    minDate : 0,
      numberOfMonths: 1,
      onClose: function( selectedDate ) {
        $( "#datepicker1" ).datepicker( "option", "minDate", selectedDate );
      }
      
    });
  });
  
  </script>
  <script language="javascript">
  $(function() {
    $( "#to_Date" ).datepicker({
	  dateFormat: 'dd-mm-yy',
      defaultDate: "-1d",
      changeMonth: true,
      minDate : 0,
	  changeYear: true,
      numberOfMonths: 1,
      onClose: function( selectedDate ) {
        $( "#datepicker1" ).datepicker( "option", "minDate", selectedDate );
      }
    });
  });
  
  </script>
</body>
</html>
