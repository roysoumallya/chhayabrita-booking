<?php 
require('../connection.php');

if(isset($_COOKIE['ch_id'])){
	?>
	<script>window.location.href="welcome.php";</script>
	<?php
}
$msg='';
  
  if(isset($_POST['submit']))
  {
	// echo "<pre>";
	// print_r($_POST);
  
  if(empty($_POST['signin_email']) || empty($_POST['signin_password'])){
	$msg = "<div class='alert alert-danger'>Username & Password are required</div>";
  }
  else{
	$us=mysqli_real_escape_string($con, $_POST['signin_email']);
	$pa=mysqli_real_escape_string($con, $_POST['signin_password']);
	
	$sql = "SELECT * FROM user_master WHERE Username='".$us."' AND Password='".$pa."' and Active='yes'";
  
	$query= mysqli_query($con,$sql) or die("query failed");
	
	$row  = mysqli_fetch_array($query);
	if(is_array($row)) {
  
	  
	  setcookie('ch_id', $row['SLN'], time() + (86400 * 1), "/");
	  // setcookie('User_Type',$row['User_Type'],time() + (86400 * 1), "/");
	  ?>
	<script>window.location.href="welcome.php";</script>
	
	<?php
	  }
	  else {
		$msg="<div class='alert alert-danger'>Wrong Username or Password</div>";
	  }
  

  }
  
  }
?>
<!DOCTYPE html>
<html lang="en">


<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>CHHAYABRITA - BACKEND</title>


<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">

<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="" />
<meta name="keywords" content="" />

<?php include'headerlink_css.php' ?>

<style>
.login-block .auth-box{
 margin: 20px auto 0;
 max-width: 450px}
 
 .theme1 {
	background-color:#f2f7fb;
font-size:.9375rem;
	overflow-x:hidden;
	color:#333;
	font-family:open sans, sans-serif;
	background-image:url(../../../Image/hZpUxP.jpg);
	background-size:cover;
	background-repeat:no-repeat;
	background-position:center;
	height:100vh;
}
.btn-primary:hover{background-color: #ba0808 !important;}

/* Libary CSS */
.shell {
  position: relative;
  line-height: 1;
  span {
  position: absolute;
  left: 3px;
  top: 1px;
  color: red;
  pointer-events: none;
  z-index: -1;
   
  }
}



/* Look and feel (not lib specific) */

 li {
  line-height: 0;
  font-family: helvetica;
  list-style-type: none;
  border-bottom: 1px solid #ccc;
}
/*

input {
  border: none;
} */


</style>
</head>
<body>

<div class="theme-loader">
<div class="loader-track">
<div class="preloader-wrapper">
<div class="spinner-layer spinner-blue">
<div class="circle-clipper left">
<div class="circle"></div>
</div>
<div class="gap-patch">
<div class="circle"></div>
</div>
<div class="circle-clipper right">
<div class="circle"></div>
</div>
</div>
<div class="spinner-layer spinner-red">
<div class="circle-clipper left">
<div class="circle"></div>
</div>
<div class="gap-patch">
<div class="circle"></div>
</div>
<div class="circle-clipper right">
<div class="circle"></div>
</div>
</div>
<div class="spinner-layer spinner-yellow">
<div class="circle-clipper left">
<div class="circle"></div>
</div>
<div class="gap-patch">
<div class="circle"></div>
</div>
<div class="circle-clipper right">
<div class="circle"></div>
</div>
</div>
<div class="spinner-layer spinner-green">
<div class="circle-clipper left">
<div class="circle"></div>
</div>
<div class="gap-patch">
<div class="circle"></div>
</div>
<div class="circle-clipper right">
<div class="circle"></div>
</div>
</div>
</div>
</div>
</div>

<section class="login-block">

<div class="container-fluid" style="background-position:center; background-repeat:no-repeat; background-size:cover; height:100vh;">
<div class="row" style="background-color:rgba(0,0,0,0); height:100vh;">
<div class="col-sm-12">


<form class="md-float-material form-material" method="POST" style="margin-top:73px;">

<div class="auth-box card" style="background-color: #d1222205;">
<div class="card-block">
<div class="row m-b-20">
<div class="col-md-12">
<div class="text-center">
<img src="Image/reservation.svg" width="200px" alt="logo.png">
</div>
</div>
</div>
<div class="form-group form-primary">
<input type="text" name="signin_email" class="form-control" autocomplete="off" required>
<span class="form-bar"></span>
<label class="float-label">Username</label>
</div>


<div class="form-group form-primary">
<input type="password" name="signin_password" class="form-control" autocomplete="off" required>
<span class="form-bar"></span>
<label class="float-label">Password</label>
</div>
<div class="form-group">
									<span style="color:red;"><?php echo $msg; ?></span>
								</div>

<div class="row m-t-30">
<div class="col-md-12">
<input type="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20" value="LOGIN" name="submit"/>
<div class="form-group">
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

</section>


<?php include'headerlink_js.php' ?>

</html>