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
<style>
.card-header{padding: 5.75rem 1.25rem;}
</style>
</head>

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
<div class="card-header" style="background-color: #fff;">
<h4 style="text-align:center;">Welcome To Chhayabrita Dashboard</h4>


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
