<?php

include 'conect.php';

$id=$_POST['id'];
$uid=$_POST['uid'];


$q="DELETE from booking WHERE id=$id";
$res=mysqli_query($con,$q);

$booking= array();
$q="SELECT * FROM booking where  uid='$uid' AND status=0";

$result=mysqli_query($con,$q);
while($row=mysqli_fetch_assoc($result)){
    array_push($booking,$row);
}

$response= json_encode([
    "status"=>true,
    "message"=>"Updated to cart",
    "booking"=>$booking,
    
]);
echo $response;
$con->close();


?>