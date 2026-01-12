<?php
require('../connection.php');



    $from = date("Y-m-d", strtotime($_POST['from']));
    $to = date("Y-m-d", strtotime($_POST['to']));
    // $customer = 1;
    $sln = $_POST['sln'];
    $room_id = implode($sln, ',');

     $TotalAmount = $_POST['total'];

    $room_type = explode(',', $sln);


    //echo $sln[0].''.$sln[1];
    $success = 1;
    $err = 4;
    $wrong = 0;

    $sql = "select Booking_Id from booking_master order by SLN desc limit 1";
        $query = mysqli_query( $con, $sql );
        $fetch = mysqli_fetch_array($query);
        
         if($fetch['Booking_Id']==''){
              $Booking_Id = 'CH00001';
         }
         else{
             $fetch['Booking_Id'];
        $digit = substr($fetch['Booking_Id'],5) + 1 ;
        $Booking_Id = 'CH'.str_pad($digit,5,0,STR_PAD_LEFT);
         }
    
    if($room_id==''){
        echo $err.",".$Booking_Id;
    }
    elseif($sln[0] == 4000.00 && $sln[1] == 6500.00 && $sln[2] == 550.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, First_Floor, Ground_Floor, Service_Quarter, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','yes','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
    elseif($sln[0] == 4000.00 && $sln[1] == 6500.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, First_Floor, Ground_Floor, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
    elseif($sln[0] == 6500.00 && $sln[1] == 550.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, Ground_Floor, Service_Quarter, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
    elseif($sln[0] == 4000.00 && $sln[1] == 550.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, First_Floor, Service_Quarter, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
   
    elseif( $sln[0] == 4000.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, First_Floor, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
    
        if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
    elseif($sln[0] == 6500.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, Ground_Floor, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
    elseif($sln[0] == 9500.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, Full_House, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
    elseif($sln[0] == 550.00){
        $booking_query = "INSERT INTO booking_master(Booking_Id, Service_Quarter, From_Date, To_Date, Total_Price, Status) 
        VALUES ('".$Booking_Id."','yes','".$from."','".$to."', '".$TotalAmount."','Booked')";
         if(mysqli_query( $con, $booking_query )){
            echo $success.",".$Booking_Id;
        }
        else{
            echo $wrong.",".$Booking_Id;
        }
    }
   
    
    
    ?>
    
    
   
 