<?php
require('connection.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Chhayabrita Family</title>

    
        
                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->


</head>

<?php

 //$id = $_COOKIE['a_id'];
 
 $query = "SELECT * FROM banner_content_master where Active='yes' and Category='Family' order by Sequence";
 
 //get result
 
 $result = mysqli_query($con, $query);
 
 //fetch data
 
 $banner = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

 
 mysqli_free_result($result);
 


 
 ?>

<body class="bg">

        <div class="green_bg">
            <div class="main_wrapper">
                <div class="body_bg">

                                        
				<!-- link header start -->
				<?php include 'header.php' ?>
				<!-- link header end -->

                    
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                <img src="images/family.svg" alt="" class="outside-1">
            </div>
        </div>
    </div>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 pad-nill">
               <div class="banner_box"> 
                    <div class="owl-carousel owl-theme imageBanner family">
                    <?php foreach($banner as $banners): ?>
                    <div class="item">
                            <div class="img_box">
                                <img src="<?php echo substr($banners['Image'],3); ?>" alt=""> 
                                <div class="banner_caption"><?php echo $banners['Image_Title']; ?></div> 
                            </div>
                            <div class="about_name person_desc">
                               <?php echo $banners['Content']; ?>
                            </div>
                            
                        </div>
                        <?php endforeach ?>
                        <!-- <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Family/MrSiddique.jpg" alt=""> 
                                <div class="banner_caption">Mr Siddique</div> 
                            </div>
                            <div class="about_name person_desc">
                                Mr. Siddique’s love for cooking led him
                                <br>
                                from a security officer’s job at a 5 Star Hotel
                                <br>
                                to your kitchen at Chhayabrita.
                                <br><br>
                                A one-man gastronomical army,
                                <br>
                                he practices his passion with zeal, planning<br>
                                menus days in advance, inspecting the day’s <br>
                                produce, peeling, chopping, grinding,<br>
                                roasting, braising, garnishing, <br>
                                dreaming up new recipes<br>
                                (it’s true, ask him!) and frequently cajoling<br>
                                guests to try at least one more helping.
                            </div>
                            
                        </div>
                        <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Family/Bapi.jpg" alt=""> 
                                <div class="banner_caption">Bapi</div>
                            </div>
                            <div class="about_name person_desc">
                                Bapi, Mr. Siddique’s able son,<br>
                                is the hunter-gatherer of the Chhayabrita<br>
                                tribe. Bapi knows the where to get the<br>
                                firmest paneer, the tenderest mutton,<br>
                                the freshest spinach and the tangiest pickle<br>
                                 in Bolpur. Also, if you ever need to find
                                 <br>
                                 an Allen Key for your imported tripod
                                 <br>
                                 in the middle of a monsoon downpour,<br>Bapi is your man.
                            </div>  
                        </div>  
                        <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Family/Jaya.jpg" alt=""> 
                                <div class="banner_caption">Jaya</div>
                            </div> 
                            <div class="about_name person_desc">
                               Because even one-man armies
                               <br>
                               need a little help sometimes,
                               <br>
                               and because Jaya makes the roundest luchis<br>
                               this side of the Tropic Of Cancer, and as far<br>
                               as we know, on the other side too.<br>
                               Apart from being Mr. Siddique’s trusted <br>
                               lieutenant in the kitchen,<br>
                               Jaya is in charge of keeping house.<br>
                               She keeps a hawk eye on it all<br>
                               from taking care that the mosquito nets<br>
                               are tucked in just so, to making sure<br>
                               that the curtains match the embroidered<br>
                               bedspreads in your room.
                            </div> 
                        </div>                     -->
                    </div>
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
        <script src="js/jquery.min.js"></script>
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
