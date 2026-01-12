<?php
require('connection.php');


$dateSelect = $_POST['dateSelect'];

$str = str_replace(" to ",",",$dateSelect);

$date = explode(',', $str);

$fromdate =  $date[0];

$todate = $date[1];


echo $fromdate.",".$todate;
exit();   