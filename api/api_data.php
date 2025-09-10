<?php
include 'connect.php';

$q="select * from tbl_banner";
$result=$con->query($q);
$banner_array=array();  
$result1=$con->query($q);

while($row=mysqli_fetch_assoc($result1)){
    array_push($banner_array,$row);
}

$q="select * from tbl_soon";
$result=$con->query($q);
$soon_array=array();  
$result1=$con->query($q);

while($row=mysqli_fetch_assoc($result1)){
    array_push($soon_array,$row);
}


$q="select * from tbl_company";
$result=$con->query($q);
$company_array=array();
$result1=$con->query($q);
while($row=mysqli_fetch_assoc($result1)){
    array_push($company_array,$row);
}

$q="select * from tblcar_input";
$result=$con->query($q);
$input_array=array();
$result1=$con->query($q);
while($row=mysqli_fetch_assoc($result1)){
    array_push($input_array,$row);
}

$q="select * from tbl_nego";
$result=$con->query($q);
$nego_array=array();
$result1=$con->query($q);
while($row=mysqli_fetch_assoc($result1)){
    array_push($nego_array,$row);
}

$q="select * from tbl_order";
$result=$con->query($q);
$order_array=array();
$result1=$con->query($q);
while($row=mysqli_fetch_assoc($result1)){
    array_push($order_array,$row);
}




$response= json_encode(array(
    "status"=>true,
    "message"=>"getting data",
    "banner_data"=> $banner_array,
    "company_data"=>$company_array,
    "input_data"=>$input_array,
    "nego_data"=>$nego_array,
    "order_data"=>$order_array,
    "soon_array"=>$soon_array
));
echo $response;
?>    




