<?php
    include("connect.php");

    if
    (
    isset($_POST["email"]) &&
    
    isset($_POST["password"])
    )
    {
        // $username=$con->real_escape_string($_POST["username"]);
        $email=$con->real_escape_string($_POST["email"]);
        // $phone=$con->real_escape_string($_POST["phone"]);
        $password=$con->real_escape_string($_POST["password"]);

        $sql="select * from user where email='$email' AND password='$password'";

        $response;
        if(mysqli_num_rows($con->query($sql))> 0)
        {
            $arr=mysqli_fetch_assoc($con->query($sql));
            
            $response= json_encode([
                "status"=>true,
                "message"=>"login success",
                "person"=> $arr,
            ]);
        }
        else
        {
            $response= json_encode([
                "status"=> false,
                "message"=>"Invalid email or password",
                "person"=>null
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