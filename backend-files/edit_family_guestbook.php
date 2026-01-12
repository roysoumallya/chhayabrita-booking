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

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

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
        var image = $('#image').val();
        var Image_Title = $('#Image_Title').val();
        var sequence = $('#sequence').val();
        
       

        if (Category == "") {
            $('#Category').focus();
            $('#Category_text').show();
            b = 1;
            return false;
        }
        // if (image == "") {
        //     $('#image').focus();
        //     $('#image_text').show();
        //     b = 1;
        //     return false;
        // }
        if (Image_Title == "") {
            $('#Image_Title').focus();
            $('#Image_Title_text').show();
            b = 1;
            return false;
        }
        if (sequence == "") {
            $('#sequence').focus();
            $('#sequence_text').show();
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

$get_banner = "select * from banner_content_master where SLN = '".$id."'";

$result = mysqli_query($con, $get_banner);

$fetchbanner = mysqli_fetch_assoc($result);

$msg= "";
$flag=0;
// $error_message="";
if(isset($_POST['submit'])) {

    $Category = mysqli_real_escape_string($con, $_POST['Category']);
    $Image_Title = mysqli_real_escape_string($con, $_POST['Image_Title']);
    $sequence = mysqli_real_escape_string($con, $_POST['sequence']);
    $Description = mysqli_real_escape_string($con, $_POST['Description']);
    
    $active = 'yes';
    
if($_FILES["banner"]["name"]!='')
 {


  $fileName = $_FILES["banner"]["name"]; // The file name

  $fileTmpLoc = $_FILES["banner"]["tmp_name"]; // File in the PHP tmp folder

  $fileType = $_FILES["banner"]["type"]; // The type of file it is

  $fileSize = $_FILES["banner"]["size"]; // File size in bytes

  $fileErrorMsg = $_FILES["banner"]["error"]; // 0 for false... and 1 for true

  $name='BANNER-'.$fileName;

  $target=$target.basename($name);

  $type=pathinfo($target,PATHINFO_EXTENSION);

  $mimeArray = array('image/jpeg','image/png', 'image/jpg');


      if (!in_array($fileType, $mimeArray))

          {

          $msg='Only jpg,jpeg files format are allowed to Upload';

          $flag=1;

          }

      else if ($fileSize > 10240000*10)

          {

             $msg='File is too large. File must be less than 10 MB';

             $flag=1;

          }

      if($flag==0)

          {
        $destfile = "../images/banner/$Category/$name";
          move_uploaded_file($fileTmpLoc, $destfile);
          }

 }
        if($flag == 1){

        echo '<script>alert("File type not supported")</script>';
        //echo 'hi';
          
         }
         else{
            if($destfile==''){
                $destfile2 = $fetchbanner['Image'];   
                $insert_banner = "UPDATE banner_content_master SET Category='".$Category."',Image='".$destfile2."',
            Image_Title='".$Image_Title."', Content='".$Description."',Sequence='".$sequence."' WHERE SLN='".$id."'";

            mysqli_query($con, $insert_banner);

            ?>
            <script>
             alert('Banner Updated Successfully');
             window.location.href="family_guestbook.php";
            </script>
            <?php
            }
            else{
            $insert_banner = "UPDATE banner_content_master SET Category='".$Category."',Image='".$destfile."',
            Image_Title='".$Image_Title."', Content='".$Description."',Sequence='".$sequence."' WHERE SLN='".$id."'";

            mysqli_query($con, $insert_banner);

            ?>
            <script>
             alert('Banner Updated Successfully');
             window.location.href="family_guestbook.php";
            </script>
            <?php
         }
        }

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
                                                    <h5>Add Banner</h5>

                                                </div>

                                                <div class="card-block">
                                                    <form action="" method="post" onsubmit="return validate_application()" id="form1"  enctype="multipart/form-data">
                                                        <div class="form-group row">
                                                        <div class="col-sm-3">

                                                        <div class="form-group"><label>Category</label>
                                                            <select class="form-control" name="Category" id="Category"  onchange="ActiveColour('Category','Category_text')">
                                                                <option value="">Select Category</option>
                                                                <option <?php if($fetchbanner['Category']=='Family'){ echo 'selected'; }?> value="Family">Family</option>
                                                                <option <?php if($fetchbanner['Category']=='Guestbook'){ echo 'selected'; }?> value="Guestbook">Guestbook</option>
                                                                </select>
                                                                <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="Category_text">Category field is mandatory </p>
                                                            
                                                        </div>
                                                        </div>
                                                            <!-- <div class="col-sm-3">
                                                                <div class="form-group"><label>Category</label>
                                                                    <input name="Category" id="Category" type="text"
                                                                        class="form-control" placeholder="Category"
                                                                        autocomplete="off" value="" onkeypress="ActiveColour('Category','Category_text')">
                                                                        <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="Category_text">Category field is mandatory </p>
                                                                </div>
                                                            </div> -->

                                                            <div class="col-sm-3">
                                                                <div class="form-group"><label>Image</label>
                                                                    <input name="banner" id="image" type="file"
                                                                        class="form-control" onclick="ActiveColour('image','image_text')">
                                                                        <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="image_text">Image field is mandatory </p>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-3">
                                                                <div class="form-group"><label>Image Title</label>
                                                                    <input name="Image_Title" id="Image_Title"
                                                                        type="text" class="form-control"  value="<?php echo $fetchbanner['Image_Title']; ?>"
                                                                        placeholder="Image Title" autocomplete="off"
                                                                        value="" onkeypress="ActiveColour('Image_Title','Image_Title_text')">
                                                                        <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="Image_Title_text">Image Title is mandatory </p>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-3">
                                                                <div class="form-group"><label>Sequence</label>
                                                                    <input name="sequence" id="sequence" type="text"
                                                                        class="form-control" placeholder="Sequence"  value="<?php echo $fetchbanner['Sequence']; ?>"
                                                                        autocomplete="off" value="" onkeypress="ActiveColour('sequence','sequence_text')">
                                                                        <p style="font-size: 12px; margin-top: 0px; display:none;" class="text-danger" id="sequence_text">Sequence is mandatory </p>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12">
                                                                <div class="form-group">
                                                                    <label>Content</label>
                                                                    <textarea name="Description" id="Description" required
                                                                        class="form-control"><?php echo $fetchbanner['Content']; ?></textarea>
                                                                </div>
                                                            </div>
                                                            <span id="msg" style="color:red;"><?php echo $msg; ?></span>
                                                            <div class="col-sm-12">
                                                                <input type="submit" class="btn btn-success"
                                                                    value="Update Banner" name="submit">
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
    CKEDITOR.replace('Description');
    </script>
</body>

</html>