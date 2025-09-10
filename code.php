<?php
require 'dbcon.php';

if(isset($_POST['SAVE_DATA'])){

    $username=$_POST['username'];
    
    $email= $_POST['email'];
    
    $mobileno= $_POST['mobileno'];
    
    $password= $_POST['password'];
    
    $address= $_POST['address'];
    
    $pincode= $_POST['pincode'];

    $query ="INSERT INTO tbl_user (username,email,mobileno,password,address,pincode) VALUES 
    ('$username','$email','$mobileno','$password','$address'.'$pincode')";

    $query_run= mysqli_query($con,$query);
    if($query_run)
    {
      header("Location: insert.php?msg=NEW record created");
    }
    else
    {
       echo "failed".mysqli_error($con);
    }
}
?>
  <!-- $_SESSION['message']="data created successfully"
        header("Loction: insert.php");
        exit(0); -->