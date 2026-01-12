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

</head>
<?php
$sln = $_REQUEST['sln'];

$query = "SELECT * FROM room_master where SLN='".$sln."'";
$result = mysqli_query($con, $query);
$room = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $price = mysqli_real_escape_string($con,$_POST['Price']);
    $description = mysqli_real_escape_string($con,$_POST['Description']);

    $update_room = "update room_master set Price='".$price."', Description='".$description."' where SLN ='".$sln."'";

    mysqli_query($con, $update_room);
    ?>
    <script>
    alert('Room Data Updated Successfully');
    window.location.href="edit_room.php?sln=<?php echo $sln; ?>";
    </script>
    <?php
}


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
<h5>Edit Room</h5>
</div>
<div class="card-block">
<form method="post" action="#">
<div class="form-group row">


<div class="col-sm-6">
<div class="form-group">
<label class="heading">Floor Type</label>
<input class="form-control" id="room_type" name="room_type" Readonly value="<?php echo $room['Floor_Type']; ?>" autocomplete="off" placeholder="Enter Room Type">
</div>
</div>

<div class="col-sm-6">
<div class="form-group">
<label class="heading">Price</label>
<input class="form-control" id="Price" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');" name="Price" autocomplete="off" value="<?php echo $room['Price']; ?>" placeholder="Enter Price">
</div>
</div>

<div class="col-sm-12">
<div class="form-group">
<label class="heading">Description</label>
<textarea class="form-control" id="Description" name="Description" autocomplete="off" style="resize:none;height: auto;" rows="3" placeholder="Enter Description"><?php echo $room['Description']; ?></textarea>
</div>
</div>


<div class="col-sm-12">
<div class="row d-flex justify-content-center">
<div class="col-sm-6">
<div class="form-group">
<input class="form-control btn-success" name="update" id="update" type="submit" value="Update" style="height: 40px;">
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
<?php include'headerlink_js.php' ?>

</body>
</html>
