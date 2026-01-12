<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>Chhayabrita -Error!</title>
    <!-- link header-link start -->
    <?php include 'header-link.php' ?>
    <!-- link header-link end -->
    <style>
    .about_name.person_desc {
        min-height: 405px;
    }
    </style>
</head>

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
                            <img src="images/reservation.svg" alt="" class="outside-1">
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12 pad-nill">
                            <div class="about_name person_desc" style="font-size: 21px;"> Sorry your payment
                                failed!!<br><br> Your booking is not completed</div>
                        </div>
                    </div>
                </div> <!-- link footer start --> <?php include 'footer.php' ?>
                <!-- link footer end -->
            </div>
        </div>
    </div> <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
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