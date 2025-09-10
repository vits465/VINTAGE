<?php
    include("connect.php");

    if
    (isset($_POST["username"]) && 
    isset($_POST["email"]) &&
    isset($_POST["phone"]) &&
    isset($_POST["password"])
    )   
    {
        $username=$con->real_escape_string($_POST["username"]);
        $email=$con->real_escape_string($_POST["email"]);
        $phone=$con->real_escape_string($_POST["phone"]);
        $password=$con->real_escape_string($_POST["password"]);

        $sql="INSERT INTO user (username,email,mobileno,password,status)
            VALUES('$username','$email','$phone','$password',true)";

$response;
        if($con->query($sql)===TRUE)
        {
            $response= json_encode([
                "status"=>true,
                "message"=>"User Registred",
                "person"=>[
                    "id"=>$con->insert_id,
                    "username"=>$username,
                    "email"=>$email,
                    "phone"=>$phone,
                    "password"=>$password,
                    "status"=>true
                ]
            ]);
        }
        else
        {
            $response= json_encode([
                "status"=> false,
                "message"=>"not suffient parameter"
            ]);
        }
    }
    else
    {
        $response= json_encode([
            "status"=>false,
            "message"=> "Insuficient parameters",
            "person"=>null
        ]);
    }
    $con->close();
    print_r($response);
?>