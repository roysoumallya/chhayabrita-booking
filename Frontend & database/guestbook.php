<?php
require('connection.php');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">



<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Chhayabrita Food</title>
    


                        
				<!-- link header-link start -->
				<?php include 'header-link.php' ?>
				<!-- link header-link end -->
    

</head>
<?php

 //$id = $_COOKIE['a_id'];
 
 $query = "SELECT * FROM banner_content_master where Active='yes' and Category='Guestbook' order by Sequence";
 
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
                <img src="images/guestbook.svg" alt="" class="outside-1">
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 pad-nill">
               <div class="banner_box"> 
                    <div class="owl-carousel owl-theme imageBanner guestbook">

                    <?php foreach($banner as $banners): ?>
                    <div class="item">
                            <div class="img_box">
                                <img src="<?php echo substr($banners['Image'],3); ?>" alt=""> 
                                <div class="banner_caption"><?php echo $banners['Image_Title']; ?></div> 
                            </div>
                            <div class="about_name guest_speak">
                               <?php echo $banners['Content']; ?>
                            </div>
                            
                        </div>
                        <?php endforeach ?>
                        <!-- <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Guestbook/bg-1.jpg" alt=""> 
                                <div class="banner_caption">‘Mandivilla’ in the rain</div> 
                            </div>
                            <div class="about_name guest_speak">
                               <p>"A great chance to meet Indian people in this quiet place. Mr Siddique and his family were very nice, and even if they don't
speak english fluently, we could communicate in a warm and friendly atmosphere. I really enjoyed it."</p>
                                
                                <span class="textiname">Thomas, January 2017</span>
                            </div>
                            
                        </div>
                        <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Guestbook/bg-2.jpg" alt=""> 
                                <div class="banner_caption">An impressionist palette</div> 
                            </div>
                            <div class="about_name guest_speak">
                               <p>"The caretakers were very nice and prepared good food. They are very proactive and helpful. Creates value for those in large groups."</p>
                                
                                <span class="textiname">Rustom, January 2018</span>
                            </div> 
                        </div>  
                        <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Guestbook/bg-3.jpg" alt=""> 
                                <div class="banner_caption">The pink corner</div> 
                            </div>
                            <div class="about_name guest_speak">
                               <p>"An excellent stay with real warm behaviour from the local staff like Mr. Siddique, Bapi, the lady at the kitchen. A perfect place to relax and unwind."</p>
                                
                                <span class="textiname">Pradip, January 2018</span>
                            </div>
                        </div>
                        <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Guestbook/bg-4.jpg" alt=""> 
                                <div class="banner_caption">Red dahlia</div> 
                            </div>
                            <div class="about_name guest_speak">
                               <p>"Chayabrita was a lovely experience. Awesome heritage cottage. Very helpful owner and staff. And really tasty food. To top it all really fantastic service made our shantiniketan trip really special and memorable. Will definitely recommend to all my friends."</p>
                                
                                <span class="textiname">Oh, December 2017</span>
                            </div>
                        </div> 
                        <div class="item">
                            <div class="img_box">
                                <img src="images/banner/Guestbook/bg-5.jpg" alt=""> 
                                <div class="banner_caption">Where beauty blossoms</div> 
                            </div>
                            <div class="about_name guest_speak">
                               <p>"The place is really beautiful. Brinda is a lovely host and Mr Siddique (caretaker there) is a wonderful cook. Overall, the team in Chhayabrita is very helpful. I recommend this place to all."</p>
                                
                                <span class="textiname">Madhumita, August 2016</span>
                            </div>
                        </div>                      -->
                    </div>
               </div>
               
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 pad-nill">
                <div class="love_form">
                    <h3 class="primary_hdr">SHARE YOUR LOVE</h3>
                    <div class="form-group">
                        
                        <textarea name="ctl00$ContentPlaceHolder1$txtMessage" rows="2" cols="20" id="ContentPlaceHolder1_txtMessage" class="input_100" placeholder="Please leave your message here" AutoComplete="off">
</textarea>
                    </div>
                    <div class="form-group">
                        
                        <input name="ctl00$ContentPlaceHolder1$txtName" type="text" id="ContentPlaceHolder1_txtName" class="input_100" placeholder="Your name" AutoComplete="off" />
                    </div>
                    <div class="form-group">
                        
                        <input name="ctl00$ContentPlaceHolder1$txtEmail" type="text" id="ContentPlaceHolder1_txtEmail" class="input_100" placeholder="Email or telephone number" AutoComplete="off" />
                    </div>
                    <div class="form-group">
                        
                        <input name="ctl00$ContentPlaceHolder1$txtDOB" type="text" id="ContentPlaceHolder1_txtDOB" class="input_100 date_pick" placeholder="Date of birth" AutoComplete="off" />
                    </div>
                    <div class="text-center">
                        <span id="ContentPlaceHolder1_lblmsg" style="color:Red;"></span>
                    </div>
                    <div class="text-center">
                        <input type="submit" name="submit" value="Post" id="ContentPlaceHolder1_btnPost" class="stay_btn2" />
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
