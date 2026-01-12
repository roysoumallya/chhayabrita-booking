<?php
require('../connection.php');
//require('config.php');



    $id =$_POST['id'];
 

 $delete_qry = "UPDATE banner_master SET Active='no'
WHERE SLN = {$id}";



$result = mysqli_query($con, $delete_qry);

    echo 1;