<?php
require('connection.php');

 $sln = $_POST['id'];

//print_r($sln);
 $nights = $_POST['nights'];

// $str = implode($sln, ',');

// $sql = "select Price from room_master where SLN in ({$str})";

// $result = mysqli_query($con,$sql);

// while($price = mysqli_fetch_assoc($result)){

   echo $total+= $nights * array_sum($sln);

// }





