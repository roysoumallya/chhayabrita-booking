<?php
require('connection.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Chhayabrita Inside</title>



    <!-- link header-link start -->
    <?php include 'header-link.php' ?>
    <!-- link header-link end -->


</head>
<?php

 //$id = $_COOKIE['a_id'];
 
 $query = "SELECT * FROM banner_master where Active='yes' and Category='Inside' order by Sequence";
 
 //get result
 
 $result = mysqli_query($con, $query);
 
 //fetch data
 
 $banner = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

 
 mysqli_free_result($result);
 
 //close connection
 $querycontent = "SELECT * FROM page_master where Active='yes' and  Category='Inside'";
 
 //get result
 
 $resultcontent = mysqli_query($con, $querycontent);
 
 //fetch data
 
 $content = mysqli_fetch_assoc($resultcontent);
 

 
 mysqli_free_result($resultcontent);

 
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
                            <img src="images/inside.svg" alt="" class="outside-1">
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12 pad-nill">
                            <div class="banner_box">
                                <div class="owl-carousel owl-theme imageBanner">
                                <?php foreach($banner as $banners): 
                                 
                                 ?>
                                    <div class='item'>
                                    <div class='img_box'><img src='<?php echo substr($banners['Image'],3); ?>' alt=''>
                                        <div class='banner_caption'><?php echo $banners['Image_Title']; ?></div>
                                    </div>
                                </div>
                                    <?php endforeach ?>

                                    <!-- <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181119145214760.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The ‘thanda ghar’</div>
                                        </div>
                                    </div> -->
                                    <!-- <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181119145233309.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The whispering grove</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181119155437285.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Shimmering windows</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181119155500186.jpg'
                                                alt=''>
                                            <div class='banner_caption'>A nook for every book</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181119155525629.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Hand painted kitchen tiles</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181119155551900.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The curated couch</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-181220201851466.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Living room on the ground floor</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190826114227298.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Romance of the Upstairs Bedroom.</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190904133315154.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Silk and Sun in the Master Bedroom</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190904135046783.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Living Room at Chhayabrita ---- New Sofas,
                                                New Layout.</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190904135508489.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Room Upstairs at Chhayabrita</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190921185019182.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Chhayabrita --- Upstairs Dining Space</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190921184532251.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Thanda Ghar at Chhayabrita</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190910172036928.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Room Upstairs in The Mellow Sun</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190921191834218.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Show us The Toilet Please</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-190921191943841.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Master Bedroom on the Ground Floor</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-191016133930071.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Let`s settle down with a bracing cup of tea and
                                                a good book.</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-191016133556554.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Our new bedcover at Chhayabrita</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-191028172744668.jpg'
                                                alt=''>
                                            <div class='banner_caption'>A Hand-Batik Tablecloth for the Thanda Ghar.
                                            </div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-191028173030575.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Amorous Sheet of Magic Flowers for the Bed
                                                Upstairs.</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-191028173315545.jpg'
                                                alt=''>
                                            <div class='banner_caption'>A Two-in-One Appliqué Spread for the Thanda
                                                Ghar.</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200909182806784.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Our Master Bedroom at Chhayabrita</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200909183508169.jpg'
                                                alt=''>
                                            <div class='banner_caption'>The Stately `Palanka` at Chhayabrita</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200909183124597.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Living Room</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200909182735110.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Thanda Ghar With New Bed Cover</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200626152256809.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Our `Thanda Ghor` Is Ready For You</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200916164644910.jpg'
                                                alt=''>
                                            <div class='banner_caption'>A Simple New Dhurrie That Turns Into a Magic
                                                Carpet With Your Love</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-200916165054943.jpg'
                                                alt=''>
                                            <div class='banner_caption'>You`re the Pearl to the Oyster of the Thanda
                                                Ghar</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-201121165749260.jpg'
                                                alt=''>
                                            <div class='banner_caption'>Your Patchwork Kingdom in Shantiniketan</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'><img src='images/banner/BANNER-2-201218200257010.jpg'
                                                alt=''>
                                            <div class='banner_caption'>A mellow evening at Chhayabrita.</div>
                                        </div>
                                    </div> -->

                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <p class="poem extra_padding">
                                    <!-- There’s as much to occupy you inside as out.<br>Or as little.<br><br>

                                    Grab a book. Try the dotara.<br> Play a board game.<br><br>

                                    Or settle down with a hot cuppa <br>to do not a thing.<br><br>

                                    The planter’s chair on the verendah<br> is a cool spot in summer.<br><br>
                                    The seating in the garden and the terrace<br>are toasty in the winter sun. <br><br>

                                    Chhayabrita’s signature kantha quilts are perfect<br>for monsoon-drenched
                                    afternoons.<br><br>

                                    And then there is the kitchen. -->
                                    <?php
                        
                        echo $content['Page_Content'];
                        ?>
                                </p>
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