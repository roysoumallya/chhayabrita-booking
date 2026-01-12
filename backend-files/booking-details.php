<?php 
// include('../connection.php');
require('../connection.php');
if(!isset($_COOKIE['ch_id'])){
  ?>
  <script>window.location.href="login.php";</script>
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

<link rel="stylesheet" href="datepicker/jquery-ui.css">
	<script src="https://kit.fontawesome.com/c678ced25f.js" crossorigin="anonymous"></script>
	<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

<!-- CSS -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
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
	.card .card-block {
    padding: 20px;
}
.heading{font-weight: bold;
    color: #8f8d8d;}
.heading1{font-weight: bold;}
</style>

<script>

function cancelbooking()
{
 
  var id = $('#id').val();
  var name_ajax = $('#name_ajax').val();
  var email_ajax = $('#email_ajax').val();
 //alert(temp_id);
 

alertify.confirm( 'Do you want to cancel the booking?', function (e) {
    if (e) {
      $.ajax({
                url: "ajax-cancel-booking.php",
                type: "POST",
                data: { id : id},
                success: function(response) {
                        //alert(data);
                        if(response==1){
                          $('#cancel').hide();
                         
                          alert('Booking Has Been Canceled Successfully');
                          window.location.href="booking-details.php?sln=" +id;
                        }
                        //alert('Application Has Been Rejected');
                }
                });
    } else {
        //after clicking Cancel
    }
});
}


function confirmbooking()
{
 
  var id = $('#id').val();
  var name_ajax = $('#name_ajax').val();
  var email_ajax = $('#email_ajax').val();
 //alert(temp_id);
 

alertify.confirm( 'Do you want to confirm the booking?', function (e) {
    if (e) {
      $.ajax({
                url: "ajax-confirm-booking.php",
                type: "POST",
                data: { id : id},
                success: function(response) {
                        //alert(data);
                        if(response==1){
                          $('#cancel').hide();
                         
                          alert('Booking Has Been Confirmed Successfully');
                          window.location.href="booking-details.php?sln=" +id;
                        }
                        //alert('Application Has Been Rejected');
                }
                });
    } else {
        //after clicking Cancel
    }
});
}
</script>
</head>
<?php
$sln = $_REQUEST['sln'];

$query = "SELECT * FROM booking_master where SLN='".$sln."'";
 
//get result

$result = mysqli_query($con, $query);

//fetch data

$booking = mysqli_fetch_assoc($result);


?>
<body>

<div class="loader-bg">
<div class="loader-bar"></div>
</div>

<div id="pcoded" class="pcoded">
<div class="pcoded-overlay-box"></div>


<div class="pcoded-main-container">
<div class="pcoded-wrapper">




<div class="pcoded-content">


<div class="pcoded-inner-content">
<div class="main-body">
<div class="page-wrapper">
<div class="page-body">

<div class="row">

<div class="col-md-12 col-xl-12">

<div class="card">
<div class="card-header">
<h5>Booking Details</h5>
</div>
<div class="card-block">
<form>
<div class="form-group row">


<div class="col-sm-6">
<div class="form-group">
<label class="heading">First Name:</label>
<span class="heading1"><?php echo $booking['First_Name']; ?></span>
</div>
</div>


<div class="col-sm-6">
<div class="form-group">
<label class="heading">Last Name :</label>
<span class="heading1"><?php echo $booking['Last_Name']; ?></span>
</div>
</div>

<div class="col-sm-6">
<div class="form-group">
<label class="heading">Email :</label>
<span class="heading1"><?php echo $booking['Email']; ?></span>
</div>
</div>

<div class="col-sm-6">
<div class="form-group">
<label class="heading">Phone No :</label>
<span class="heading1"><?php echo $booking['Phone']; ?></span>
</div>
</div>

<div class="col-md-12">
<div class="form-group">
<label class="heading">Street Address :</label>
<span class="heading1"><?php echo $booking['Address']; ?></span>
</div>
</div>

<div class="col-sm-6">
<div class="form-group">
<label class="heading">City :</label>
<span class="heading1"><?php echo $booking['City']; ?></span>
</div>
</div>

<div class="col-sm-6">
<div class="form-group">
<label class="heading">State :</label>
<span class="heading1"><?php echo $booking['State']; ?></span>               
</div>
</div>


<div class="col-sm-6">
<div class="form-group">
<label class="heading">Country :</label>
<span class="heading1"><?php echo $booking['Country']; ?></span>
</div>
</div>

<div class="col-sm-6">
<div class="form-group">
<label class="heading">Pin-code :</label>
<span class="heading1"><?php echo $booking['Pin']; ?></span>
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label class="heading">Check-in Date :</label>
<span class="heading1"><?php echo date("d-m-Y", strtotime($booking['From_Date'])); ?></span>
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label class="heading">Check-out Date :</label>
<span class="heading1"><?php echo date("d-m-Y", strtotime($booking['To_Date'])); ?></span>
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label class="heading">First Floor :</label>
<span class="heading1"><?php if($booking['First_Floor']=='yes' || $booking['Full_House']=='yes'){
	?>
	<span class="text-success">Yes</span>
	<?php
	}else{
		?>
	<span class="text-danger">No</span>
	<?php
	}
	
	?></span>
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label class="heading">Ground Floor :</label>
<span class="heading1"><?php if($booking['Ground_Floor']=='yes' || $booking['Full_House']=='yes'){
	?>
	<span class="text-success">Yes</span>
	<?php
	}else{
		?>
	<span class="text-danger">No</span>
	<?php
	}
	
	?></span>
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label class="heading">Full House :</label>
<span class="heading1"><?php if($booking['Full_House']=='yes'){
	?>
	<span class="text-success">Yes</span>
	<?php
	}else{
		?>
	<span class="text-danger">No</span>
	<?php
	}
	
	?></span>
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label class="heading">Service Quarter :</label>
<span class="heading1"><?php if($booking['Service_Quarter']=='yes' || $booking['Full_House']=='yes'){
	?>
	<span class="text-success">Yes</span>
	<?php
	}else{
		?>
	<span class="text-danger">No</span>
	<?php
	}
	
	?></span>
</div>
</div>
<input type="hidden" id="id" value="<?php echo $booking['SLN']; ?>">
<?php if($booking['Status']=='Booked'){ ?>
<div class="col-sm-6">
<div class="form-group">
<input class="form-control btn-danger" id="cancel" type="button" Value="Cancel Booking"  onclick="cancelbooking()" style="height: 40px;">
</div>
</div>
<?php }else{
	?>
<div class="col-sm-6">
<div class="form-group">
<input class="form-control btn-success" type="button" Value="Confirm Booking" onclick="confirmbooking()" style="height: 40px;">
</div>
</div>
	<?php
} ?>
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
<?php include'headerlink_js.php' ?>

</body>
</html>
