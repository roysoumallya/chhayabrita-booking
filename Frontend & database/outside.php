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
    <title>Chhayabrita Outside</title>

    
                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->

</head>

<?php

 //$id = $_COOKIE['a_id'];
 
 $query = "SELECT * FROM banner_master where Active='yes' and Category='Outside' order by Sequence";
 
 //get result
 
 $result = mysqli_query($con, $query);
 
 //fetch data
 
 $banner = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

 
 mysqli_free_result($result);
 
 //close connection
 $querycontent = "SELECT * FROM page_master where Active='yes' and  Category='Outside'";
 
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
                <img src="images/outside.svg" alt="" class="outside-1">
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
                        <!-- <div class='item'><div class='img_box'><img src='images/banner/BANNER-1-181220203030270.jpg' alt=''><div class='banner_caption'>The garden in winter</div></div></div><div class='item'><div class='img_box'><img src='images/banner/BANNER-1-190103171824214.jpg' alt=''>
                            <div class='banner_caption'>The Terrace</div>
                        </div>
                    </div>
                    <div class='item'>
                        <div class='img_box'><img src='images/banner/BANNER-1-190825194559945.jpg' alt=''>
                            <div class='banner_caption'>The Gandhoraj Lebu</div></div></div>
                            <div class='item'>
                                <div class='img_box'><img src='images/banner/BANNER-1-190107173246785.jpg' alt=''>
                                    <div class='banner_caption'>The Star Fruit Tree</div>
                                </div>
                            </div>
                            <div class='item'>
                                <div class='img_box'><img src='images/banner/BANNER-1-191028165508456.jpg' alt=''>
                                    <div class='banner_caption'>Pebbled Path at Chhayabrita</div>
                                </div>
                            </div>
                            <div class='item'>
                                <div class='img_box'><img src='images/banner/BANNER-1-190824215817361.jpg' alt=''>
                                    <div class='banner_caption'>Beware the Scent of the Madhu Malati</div>
                                </div>
                            </div>
                            <div class='item'>
                                <div class='img_box'><img src='images/banner/BANNER-1-190825194217629.jpg' alt=''>
                                    <div class='banner_caption'>Paradise Picnic</div>
                                </div></div><div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-190827195805930.jpg' alt=''>
                                        <div class='banner_caption'>Peach Hibiscus at Chhayabrita</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-190827200014334.jpg' alt=''>
                                        <div class='banner_caption'>The Familiar Thud of Falling Bel</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-190904145313879.jpg' alt=''>
                                        <div class='banner_caption'>Madhabilata in full bloom</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-190904145407496.jpg' alt=''>
                                        <div class='banner_caption'>Ashadul Planting a papaya sapling in the garden at Chhayabrita</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-190910171509515.jpg' alt=''>
                                        <div class='banner_caption'>Beware the Chillies of Chhayabrita !</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-190910171821738.jpg' alt=''>
                                        <div class='banner_caption'>Carambola Blossoms</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-190910171904935.jpg' alt=''>
                                        <div class='banner_caption'>Mr.Geenfingers Siddique Does it Again!</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-190921191148477.jpg' alt=''>
                                        <div class='banner_caption'>Bhindi from our garden</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-190921191637764.jpg' alt=''>
                                        <div class='banner_caption'>And We arrive at Chhayabrita</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-191028171737983.jpg' alt=''>
                                        <div class='banner_caption'>In Shantiniketan, Enter Ye the Garden of Paradise at Your Own Pleasure.</div></div></div><div class='item'><div class='img_box'><img src='images/banner/BANNER-1-191028172110206.jpg' alt=''><div class='banner_caption'>`Pinking the Porch` with Allamanda</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-191028172323867.jpg' alt=''>
                                        <div class='banner_caption'>The Lush and Verdant Chhayabrita grounds</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200909160814907.jpg' alt=''>
                                        <div class='banner_caption'>The gorgeous Bougainvillea</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200626151319249.jpg' alt=''>
                                        <div class='banner_caption'>Fruits From The Garden Of Chhayabrita</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200626151750830.jpg' alt=''>
                                        <div class='banner_caption'>Nilmoni Lata In Full Bloom At Chhayabrita</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200909161925013.jpg' alt=''>
                                        <div class='banner_caption'>The Cherry Bomb chillies of Chhayabrita.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200909161703712.jpg' alt=''>
                                        <div class='banner_caption'>Fruits of Chhayabrita---A Basket of Guavas from the New Tree.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200909161612125.jpg' alt=''>
                                        <div class='banner_caption'>Eager to please, the Rangan-phul`s doing its best to impress you.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200909161312563.jpg' alt=''>
                                        <div class='banner_caption'>The Rasun-lata(Garlic Vine) in Full Bloom.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-200916165253300.jpg' alt=''>
                                        <div class='banner_caption'>The Aster Collective of Chhayabrita Welcomes You Home</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-1-200916165515021.jpg' alt=''>
                                        <div class='banner_caption'>The Petunias on Fire !!</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-201001160959144.jpg' alt=''>
                                        <div class='banner_caption'>The Parul Lata and Red Passion Flower Live Together, Love Together.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'>
                                        <img src='images/banner/BANNER-1-201001161606540.jpg' alt=''>
                                        <div class='banner_caption'>A Full Moon over Chhayabrita</div>
                                    </div>
                                        </div>
                                        <div class='item'><div class='img_box'>
                                            <img src='images/banner/BANNER-1-201013191401827.jpg' alt=''>
                                            <div class='banner_caption'>Your View to a Splendid Sea of Green.</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'>
                                            <img src='images/banner/BANNER-1-201229184655593.jpg' alt=''>
                                            <div class='banner_caption'>A General View From the Terrace Room</div>
                                        </div>
                                    </div>
                                    <div class='item'>
                                        <div class='img_box'>
                                            <img src='images/banner/BANNER-1-210122154309871.jpg' alt=''>
                                            <div class='banner_caption'>A Bonfire to End the Year and Start a New One With</div>
                                        </div>
                                    </div> -->
                      
                     </div>
                    
               </div>
               
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                    <p class="poem extra_padding"><?php
                        
                        echo $content['Page_Content'];
                        ?> </p>
               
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
        <!-- Include all compiled plugins (below), or include individual files as needed -->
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
