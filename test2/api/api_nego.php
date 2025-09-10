<?php
    include("connect.php");

    $uid=$_POST['uid'];
    $cid=$_POST['cid'];
    $desc=$_POST['desc'];
    $price=$_POST['price'];
    $meeting_place=$_POST['meeting_place'];
    $query="INSERT INTO `tbl_nego` (`Id`, `uid`, `cid`, `desc`, `price`, `status`, `meeting_place`) VALUES (NULL, '$uid', '$cid', '$desc', '$price', '0', '$meeting_place')";



    $response=json_encode([
        "status"=>true,
        "message"=>"Negotiation requested posted"
    ]);
    echo $response;
    $con->close();


?>