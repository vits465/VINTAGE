<?php
include("connect.php");

// Get data from POST request
$uid = $_POST['uid'];
$cid = $_POST['cid'];
$desc = $_POST['desc'];
$price = $_POST['price'];
$meeting_place = $_POST['meeting_place'];

// Prepare the SQL query using placeholders
$query = "INSERT INTO `tbl_nego` (`uid`, `cid`, `desc`, `price`, `status`, `meeting_place`) VALUES (?, ?, ?, ?, 0, ?)";

// Prepare the statement
$stmt = $con->prepare($query);

// Bind parameters to the statement (s = string, i = integer)
$stmt->bind_param("iisis", $uid, $cid, $desc, $price, $meeting_place);

// Execute the query
if ($stmt->execute()) {
    $response = json_encode([
        "status" => true,
        "message" => "Negotiation request posted"
    ]);
} else {
    $response = json_encode([
        "status" => false,
        "message" => "Error posting negotiation request"
    ]);
}

// Output the response
echo $response;

// Close the connection
$stmt->close();
$con->close();
?>
