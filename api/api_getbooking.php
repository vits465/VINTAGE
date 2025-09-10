<?php

    include("connect.php");

    $uid=$_POST['uid'];
    $booking=array();
    $q="SELECT * FROM booking WHERE uid='$uid'";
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