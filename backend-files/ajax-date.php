<?php
require('../connection.php');

$fromdate = $_POST['from_Date'];
$todate = $_POST['to_Date'];




// echo $fromdate.",".$todate;

$from_date = date_create($_POST['from']);
$to_date = date_create($_POST['to']);

$interval = date_diff($from_date, $to_date);
   
$total_days =  $interval->format('%a');

$RoomSearch="SELECT * FROM booking_master WHERE Status='Booked' 
and (((From_Date between '".date('Y-m-d',strtotime($_POST['from_Date']))."' and  '".date('Y-m-d',strtotime($_POST['to_Date']))."')
 or (DATE_ADD(To_Date, INTERVAL 0 DAY) between '".date('Y-m-d',strtotime($_POST['from_Date']))."'
  and  '".date('Y-m-d',strtotime($_POST['to_Date']))."')) or ('".date('Y-m-d',strtotime($_POST['to_Date']))."' between To_Date and 
  DATE_ADD(From_Date, INTERVAL -1 DAY)) or ('".$_POST['from_Date']."' between To_Date and DATE_ADD(From_Date, INTERVAL -1 DAY)))";

$result_data= mysqli_query($con, $RoomSearch);
 

  $fetchdata = mysqli_fetch_all($result_data, MYSQLI_ASSOC);
$FF=0;
$GF=0;
$SQ=0;
$FH=0;
  foreach($fetchdata as $fetch_data){
      
    if ($fetch_data['First_Floor']=='yes')
    {
        $FF=1;
    }
    // else{
    //     $FF = 0;
    // }

    if ($fetch_data['Ground_Floor']=='yes')
    {
        $GF=1;
    }
    // else{
    //     $GF = 0;
    // }

    if ($fetch_data['Service_Quarter']=='yes')
    {
        $SQ=1;
    }
    // else{
    //     $SQ = 0;
    // }
    if ($fetch_data['Full_House']=='yes')
    {
        $FH=1;
    }
    // else{
    //     $FH = 0;
    // }
   }

 echo $FF.",".$GF.",".$SQ.",".$FH;


   ?>

   