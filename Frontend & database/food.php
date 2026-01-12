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
 
 $query = "SELECT * FROM banner_master where Active='yes' and Category='Food' order by Sequence";
 
 //get result
 
 $result = mysqli_query($con, $query);
 
 //fetch data
 
 $banner = mysqli_fetch_all($result, MYSQLI_ASSOC);
 

 
 mysqli_free_result($result);
 
 //close connection
 $querycontent = "SELECT * FROM page_master where Active='yes' and  Category='Food'";
 
 //get result
 
 $resultcontent = mysqli_query($con, $querycontent);
 
 //fetch data
 
 $content = mysqli_fetch_assoc($resultcontent);
 

 
 mysqli_free_result($resultcontent);

 
 ?>
<div class="green_bg">
    <div class="main_wrapper">
        <div class="body_bg">


            <!-- link header start -->
            <?php include 'header.php' ?>
            <!-- link header end -->


            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                        <img src="images/food.svg" alt="" class="outside-1">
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
                                    <div class='img_box'><img src='images/banner/BANNER-3-190825192549789.jpg' alt=''>
                                        <div class='banner_caption'>A Vegetarian Khichuri Lunch While it Rains - Teen
                                            Dal`er Khicuri, Kakrol Bhaja, Peyanji, Begun Bhaja, Patol Bhaja, Kolmi Saag,
                                            Paatpata Bhaja & Warm Ghee</div>
                                    </div>
                                </div> -->
                                <!-- <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190825191958975.jpg' alt=''>
                                        <div class='banner_caption'>Our Anytime Service of "Photano Cha" and Biscuit
                                        </div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190827195553407.jpg' alt=''>
                                        <div class='banner_caption'>Tea and butter cake in back garden</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190827200423435.jpg' alt=''>
                                        <div class='banner_caption'>Anytime Snack ---- The Chhayabrita Savoury Dim
                                            Pauruti</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190827200902036.jpg' alt=''>
                                        <div class='banner_caption'>A Bengali Lunch - Plain Rice, Eggs Kasha, Mocha
                                            Chingri (Banana Flower with White Prawns) and Jhuri Alu Bhaja</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190909193217918.jpg' alt=''>
                                        <div class='banner_caption'>Don`t Miss the Mangsho`r Jhol !</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190910171749743.jpg' alt=''>
                                        <div class='banner_caption'>Delicious deshi khoyra maach bhaja and musoor dal
                                            with scallions and grape tomatoes....</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190910171933124.jpg' alt=''>
                                        <div class='banner_caption'>Scrambled eggs and toast at Chhayabrita.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-190910172105928.jpg' alt=''>
                                        <div class='banner_caption'>The Hearty Chicken Stew at Chhayabrita.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200924153328461.jpg' alt=''>
                                        <div class='banner_caption'>Jol-Khabar for Latecomers to Chhayabrita - Crispy
                                            triangular parathas with a bowl of heaped mutton keema</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-191005152703255.jpg' alt=''>
                                        <div class='banner_caption'>Chhayabrita`s traditional luchi with Sada Aloo`r
                                            Dum, Phoolkopi in Coconut Milk, Patol Bhaja and Tal-er Bora which by now has
                                            steeped itself in its syrup and become sweet and soft.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-191005152929957.jpg' alt=''>
                                        <div class='banner_caption'>A Local Bread with generous amount of Butter with
                                            water poach eggs.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-191005153137363.jpg' alt=''>
                                        <div class='banner_caption'>Maggi Parathas Achari Alu`r Dum</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-191016134250813.jpg' alt=''>
                                        <div class='banner_caption'>We’re serving : Luchi, Begun Bhaja, Alu’r Chenchki
                                            (with diced not sliced potatoes), Sweet Chhola’r Dal with Ghee Fried,and
                                            Narkel Dim-er Kaalia (actually a dry dalna)</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-191028173923612.jpg' alt=''>
                                        <div class='banner_caption'>A Diwali Lunch of Simple Things. Plain Rice, Bhaja
                                            Mung Dal with Grated Coconut, Fried Hilsa, Ilish Machh o Begun-er Jhol, Kalo
                                            Jeera ar Lanka Diye, Mishti Chorchori with Roasted Jackfruit Seeds, Jhuri
                                            Alu Bhaja</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-191028174624376.jpg' alt=''>
                                        <div class='banner_caption'>A Simple Dinner of fried rice and chilli chicken
                                            laid out for guests at first floor.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200909184927510.jpg' alt=''>
                                        <div class='banner_caption'>Winter Lunch - Plain Rice, Batter Fried Radish
                                            Fingers, Potato Shoestring Fries, Sheem (Broad Beans) Chenchki , Methi Katla
                                            With a Coriander Garnish & Chicken in Palang Saag</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200909184737475.jpg' alt=''>
                                        <div class='banner_caption'>A Traditional Lunch - Plain rice, prawns fried in
                                            the light batters, jhuri alu-bhaja , Musur Dal, and a salad of diced
                                            vegetables (but mostly cucumbers and peppers) & Mangsho`r Jhol</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200909185141469.jpg' alt=''>
                                        <div class='banner_caption'>A heady mix of aromas that imbues the air with the
                                            delicious smell of home-cooked food.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200916164433536.jpg' alt=''>
                                        <div class='banner_caption'>A Breakfast, Calibrated for Your Health and Safety.
                                        </div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200924135414618.jpg' alt=''>
                                        <div class='banner_caption'>A Weekend Lunch - Plain rice, Jhuri Alu Bhaja (on
                                            plate), Patol Bharta (on plate), Musur Dal with Prawns and Roasted Garlic,
                                            Sada Egg Curry (made with ghee) & Katla Machher Kalia</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-200925140140844.jpg' alt=''>
                                        <div class='banner_caption'>Monsoon Lunch at Chhayabrita : Plain rice ;
                                            tok-mishti musur dal with aam ; rui maachher dim-er bora ; uchhe-alu bhaja ;
                                            paanch mishali chuno maacher (puti, talché, mourola, kholshé, chandaa, kucho
                                            chingri) jhaal and mrigel maachher jhol.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201001170746118.jpg' alt=''>
                                        <div class='banner_caption'>Plain Rice , Jhuri Alu Bhaja ,Light Masoor Dal,
                                            Alu-Kudri`r Posto and Parshé Maacher Shukto</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201013191121038.jpg' alt=''>
                                        <div class='banner_caption'>A Sunday Breakfast for Two : A spiced omelette each,
                                            toasted local bread, chilli butter and two kinds of homemade jam, pineapple
                                            (red cap) and mixed fruit.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201106191200313.jpg' alt=''>
                                        <div class='banner_caption'>Handmade rotis slathered with ghee, Begun Bharta,
                                            gravied new potatoes made with coriander and chilli paste; and the
                                            Chhayabrita signature Mutton Curry .</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201118142603503.jpg' alt=''>
                                        <div class='banner_caption'>Hilsa in Pungent Mustard sauce</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201124160646810.jpg' alt=''>
                                        <div class='banner_caption'>Broad Beans Herald the Retreat of Winter : Plain
                                            Rice, Batter Fried Radish Fingers, Potato Shoestring Fries, Sheem (Broad
                                            Beans) Chenchki, Methi, Katla With a Coriander Garnish & Chicken in Palang
                                            Saag</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201218173054515.jpg' alt=''>
                                        <div class='banner_caption'>A Darkly Handsome Batik Tablecloth - There`s cheese
                                            crackers, walnut cake and cheese sticks to accompany the light liquor of
                                            brewed leaves that`s already in the hand-painted ceramic teapot.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-201229183947388.jpg' alt=''>
                                        <div class='banner_caption'>Breakfast under the brumal sun.</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-210122155156925.jpg' alt=''>
                                        <div class='banner_caption'>Lunch in a Festive Time, at Chhayabrita : Rice, Rich
                                            Enchorer/Kaanchkala`r/Chhana`r/Keema`r/Mocha`r/Kofta Curry, Jhinge`r
                                            Malaikari, Jhuri Alu Bhaja, Doi Maachh (Rui) with a Garnish of Ghee Fried
                                            Onions</div>
                                    </div>
                                </div>
                                <div class='item'>
                                    <div class='img_box'><img src='images/banner/BANNER-3-210122155819089.jpg' alt=''>
                                        <div class='banner_caption'>Lunch, on the First Sunday of Magh : Mishti Pulao,
                                            Salad, Along the Lines of Kachumber Cauliflower Roast with Local Bori,
                                            Chhayabrita Special Mangsho`r Jhol, Nolen Gur-er Rosogolla</div>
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
                        <p class="poem extra_padding">
                        <?php
                        
                        echo $content['Page_Content'];
                        ?>
                        <!-- Q. What’s the time at Chhayabrita?<br>A. It’s mealtime. <br><br>

                            In more ways than one, the kitchen is the heart of your Chhayabrita stay, cooking up chunks
                            of delicious nourishment at a steady pulse through the day, sending them out to be enjoyed
                            wherever you are ~ on the verendah, in the garden or in bed on a late winter
                            morning.<br><br>

                            When not actually in the thick of things, it ticks away nonetheless. It’s quite commonplace
                            for your host Mr. Siddique to find inspiration for the next day’s menu in his dreams.
                            <br><br>

                            From polao to pyanji, kalia to caramel custard, shukto to chateaubriand.From the deeply
                            traditional to the outrageously experimental. Whatever your taste buds desire, whenever your
                            tastebuds desire, just ask. <br><br>

                            It’s your own home after all.  -->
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