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

<link rel="stylesheet" href="datepicker/jquery-ui.css">
	<script src="https://kit.fontawesome.com/c678ced25f.js" crossorigin="anonymous"></script>
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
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
</style>

</head>
<script>



        $(document).ready(function() {
    $(".delete").click(function(){
        
            var deleteid = $(this).attr("id");
            
           // alert(deleteid);
            
            //var confirm = confirm("Are you sure?");
            alertify.confirm( 'Are you sure you want to delete this record?', function (e) {
            if (e) {
              var $ele = $(this).parent().parent();
              $.ajax({
                url: 'ajax-banner-delete.php',
                type: 'POST',
                data: { id:deleteid },
                 success: function(response){
                    
                    //alert(response);
                     if(response == 1){
            	   // // Remove row from HTML Table
            	    // $ele.fadeOut().remove();
                    window.location.href="banner.php";
                       }else{
            	    alert('Invalid ID.');
                       }
            
                    }
              });
            }
            });
    });
	});
	
</script>
<?php

 //$id = $_COOKIE['a_id'];
 
 $query = "SELECT * FROM banner_master where Active='yes' order by SLN desc";
 
 //get result
 
 $result = mysqli_query($con, $query);
 
 //fetch data
 
 $banner = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

 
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
<div> 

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
    <div class="col-md-12">
    <div class="row">
 <div class="col-md-8">
<h5>Banner</h5>
    </div>
     <div class="col-md-4">
  <div style="
    float: right;
">
<a href="add_banner.php"><button class="btn btn-success">Add</button></a>
    </div>
    </div>
          </div>
      </div>
</div>
<div class="card-block">
<div class="table-responsive dt-responsive">
<table id="dom-jqry" class="table table-striped table-bordered nowrap">
<thead>
<tr>
<th>SLN</th>
<th>Category</th>
<th>Image</th>
<th>Image Title</th>
<th>Sequence</th>
<th>Action</th>


</tr>
</thead>
<tbody>
<tr>
<?php $i =0;?>
<?php foreach($banner as $banners): ?>
<td><?php echo ++$i; ?></td>
<td><?php echo $banners['Category']; ?></td>
<td width="15%"><img src="<?php echo $banners['Image']; ?>" width="100%"></td>
<td><?php echo $banners['Image_Title']; ?></td>
<td><?php echo $banners['Sequence']; ?></td>

<td><a title="Edit" href="edit_banner.php?id=<?php echo $banners['SLN']; ?>" data-toggle="tooltip"><i class="fas fa-pen"></i></a>
<a title="Delete" id="<?php echo $banners['SLN']; ?>" class="delete" data-toggle="tooltip" style="margin-left: 15px;"><i class="fas fa-trash"></i></a></td>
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
</script>

</body>
</html>
