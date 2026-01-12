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
</style>

</head>
<?php

 //$id = $_COOKIE['a_id'];
 
 $query = "SELECT * FROM booking_master where Status <> '' order by SLN desc";
 
 //get result
 
 $result = mysqli_query($con, $query);
 
 //fetch data
 
 $booking = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

 
 mysqli_free_result($result);
 
 //close connection
 

 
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

<div class="page-header card">
<div class="row align-items-end">


</div>
</div>

<div class="pcoded-inner-content">
<div class="main-body">
<div class="page-wrapper">
<div class="page-body">

<div class="row">

<div class="col-md-12 col-xl-12">

<div class="card">
<div class="card-header">
<h5>View Booking</h5>
</div>
<div class="card-block">
<div class="table-responsive dt-responsive">
<table id="dom-jqry" class="table table-striped table-bordered nowrap">
<thead>
<tr>
<th>SLN</th>
<th>Date Of Booking</th>
<th>Check-in Date</th>
<th>Check-out Date</th>
<th>Name</th>
<th>Phone No</th>
<th>Status</th>
<th>Action</th>


</tr>
</thead>
<tbody>
<tr>
<?php $i =0;?>
<?php foreach($booking as $bookings): ?>
<td><?php echo ++$i; ?></td>
<td><?php echo date("d-m-Y", strtotime($bookings['Booking_Date'])); ?></td>
<td><?php echo date("d-m-Y", strtotime($bookings['From_Date'])); ?></td>
<td><?php echo date("d-m-Y", strtotime($bookings['To_Date'])); ?></td>
<td><?php echo $bookings['First_Name'].' '.$bookings['Last_Name']; ?></td>
<td><?php echo $bookings['Phone']; ?></td>
<td><?php
if($bookings['Status']=='Booked'){
	echo 'Confirmed';
}
else{
	echo 'Incomplete';
}

?></td>
<td><a class="various" data-fancybox-type="iframe" href="booking-details.php?sln=<?php echo $bookings['SLN']; ?>" title="Booking Details" data-toggle="tooltip"><i class="fas fa-search"></i></a></td>
</tr>
<?php endforeach ?>
</tbody>	


</tbody>

</table>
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


  
<script>
$(document).ready(function() {
	$(".various").fancybox({
		maxWidth	: 650,
		maxHeight	: 450,
		fitToView	: true,
		width		: '100%',
		height		: '100%',
		autoSize	: false,
		closeClick	: false,
		openEffect	: 'none',
		closeEffect	: 'none',
		 
	}); 
});
</script>

</body>
</html>
