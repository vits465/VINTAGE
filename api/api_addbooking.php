<?php
    include("connect.php");

    $uid=$_POST['uid'];
    $pid=$_POST['pid'];
    $pname=$_POST['pname'];
    $pic1=$_POST['pic1'];
    $amount=$_POST['amount'];
    $tot_amount=$_POST['tot_amount'];
    $c_discount=$_POST['c_discount'];
    $date=date('d-m-Y');
    $time=date('h:m:s');
    $status=0;
    $c_o=$_POST['c_o'];
    $address=$_POST['address'];

    
       
        $query="INSERT INTO booking (pid, uid, pname, pic1, amount, tot_amount, c_discount, date, time, status, c_o, address) VALUES 
    ('$pid', '$uid', '$pname', '$pic1', '$amount', '$tot_amount', '$c_discount', '$date', '$time', '$status', '$c_o', '$address');";
    $res=mysqli_query($con,$query);

    

    $booking=array();
    $q="SELECT * FROM booking WHERE uid='$uid' AND status=0";
    $result=mysqli_query($con,$q);
    while($row=mysqli_fetch_assoc($result))
    {
        array_push($booking,$row);
    }

    $response=json_encode([
        "status"=>true,
        "message"=>"added to cart",
        "booking"=>$booking,
    ]);
    echo $response;
    $con->close();

?>