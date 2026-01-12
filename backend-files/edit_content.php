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

</head>
<script>
function validate_application() {
        //$('#img1').hide();
        //alert("123");
        
        var Category = $('#Category').val();
        var Page_Name = $('#Page_Name').val();
        var Description = $('#Description').val();
        
        
       

        if (Category == "") {
            $('#Category').focus();
            $('#Category_text').show();
            b = 1;
            return false;
        }
        if (Page_Name == "") {
            $('#Page_Name').focus();
            $('#Page_Name_text').show();
            b = 1;
            return false;
        }
       
       
        
        if (b == 1) {

        return false;
        }
        else{

        $('#form1').submit();
       
        return true;
        }
       

}


function ActiveColour(par,par2)
	{
	     
//alert(123);

     //$('#'+par).css('border', '');
	$('#'+par2).hide();
	
	
	
	
	}

</script>

<?php


$id = $_GET['id'];

$get_content = "select * from page_master where SLN = '".$id."'";

$result = mysqli_query($con, $get_content);

$fetchcontent = mysqli_fetch_assoc($result);


if(isset($_POST['submit'])) {

    $Category = mysqli_real_escape_string($con, $_POST['Category']);
    $Page_Name = mysqli_real_escape_string($con, $_POST['Page_Name']);
    $Description = mysqli_real_escape_string($con, $_POST['Description']);
    $active = 'yes';

    $update_content = "UPDATE page_master SET Category='".$Category."',Page='".$Page_Name."',Page_Content='".$Description."' WHERE SLN='".$id."'";

    mysqli_query($con, $update_content);
    ?>
<script>
alert('Page Content Updated Successfully');
window.location.href="content.php";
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

<?php include'header.php'?>

<div class="pcoded-main-container">
<div class="pcoded-wrapper">

<?php include'sidebar.php'?>



    
                <div class="pcoded-content">
                   
                        <div class="pcoded-inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <!-- wysiwyg-editor card start -->
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>Add Page Content</h5>
                                                        
                                                    </div>

                                                    <div class="card-block">
                                                    <form action="" method="post" onsubmit="return validate_application()" id="form1"  enctype="multipart/form-data">
													<div class="form-group row">
													<div class="col-sm-4">
                                                    <div class="form-group"><label>Category</label>
                                                            <select class="form-control" name="Category" id="Category"  onchange="ActiveColour('Category','Category_text')">
                                                                <option value="">Select Category</option>
                                                                <option <?php if($fetchcontent['Category']=='Food'){ echo 'selected'; }?> value="Food">Food</option>
                                                                <option <?php if($fetchcontent['Category']=='Inside'){ echo 'selected'; }?> value="Inside">Inside</option>
                                                                <option <?php if($fetchcontent['Category']=='Outside'){ echo 'selected'; }?> value="Outside">Outside</option>
                                                                
                                                                </select>
                                                                <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="Category_text">Category field is mandatory </p>
                                                            
                                                        </div>
                                                    </div>
									
									
									
									<div class="col-sm-4">
                                       <div class="form-group"><label>Page Name</label>
                                         <input name="Page_Name" id="Page_Name" type="text" class="form-control" onkeypress="ActiveColour('Page_Name','Page_Name_text')"
                                          placeholder="Page Name" autocomplete="off" value="<?php echo $fetchcontent['Page']; ?>">
                                         <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="Page_Name_text">Page Name is mandatory </p>
                                       </div>
                                    </div>
										
													<div class="col-sm-12">
                                      <div class="form-group">
									  <label>Content</label>
                                                         <textarea name="Description" id="Description" required class="form-control"><?php echo $fetchcontent['Page_Content']; ?></textarea> 
                                                         
													</div>
													</div>
                                                    <div class="col-sm-12">
                                                                <input type="submit" class="btn btn-success"
                                                                    value="Update Content" name="submit">
                                                            </div>
                                                    </div>
                                                    </form>
													</div>
                                                </div>
                                                <!-- wysiwyg-editor card end -->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-body end -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Main-body end -->
                    <div id="styleSelector">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>



<!-- Required Jquery -->
<script src="https://cdn.ckeditor.com/4.10.0/standard/ckeditor.js"></script>
<script type="text/javascript" src="files/bower_components/jquery/js/jquery.min.js"></script>
<script type="text/javascript" src="files/bower_components/jquery-ui/js/jquery-ui.min.js"></script>
<script type="text/javascript" src="files/bower_components/popper.js/js/popper.min.js"></script>
<script type="text/javascript" src="files/bower_components/bootstrap/js/bootstrap.min.js"></script>
<!-- waves js -->
<script src="files/assets/pages/waves/js/waves.min.js"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript" src="files/bower_components/jquery-slimscroll/js/jquery.slimscroll.js"></script>
<!-- modernizr js -->
<script type="text/javascript" src="files/bower_components/modernizr/js/modernizr.js"></script>
<script type="text/javascript" src="files/bower_components/modernizr/js/css-scrollbars.js"></script>
<!-- tinymce js -->
<script src="files/assets/pages/wysiwyg-editor/js/tinymce.min.js"></script>
<!-- Custom js -->
<script src="files/assets/pages/wysiwyg-editor/wysiwyg-editor.js"></script>
<script src="files/assets/js/pcoded.min.js"></script>
<script src="files/assets/js/vertical/vertical-layout.min.js"></script>
<script src="files/assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script type="text/javascript" src="files/assets/js/script.js"></script>
 <script>
	CKEDITOR.replace( 'Description' );
	</script>
</body>

</html>
