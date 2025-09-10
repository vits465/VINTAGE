<?php
include 'config.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = array_map('sanitize', $_POST);
    
    // Check if username exists
    $check = $conn->prepare("SELECT Id FROM admin WHERE username = ?");
    $check->bind_param("s", $data['username']);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        die("Username already exists");
    }
    
    $hashed_password = hashPassword($data['password']);
    
    $stmt = $conn->prepare("INSERT INTO admin 
        (username, password, email, mobileno, securityque, ans)
        VALUES (?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssss",
        $data['username'],
        $hashed_password,
        $data['email'],
        $data['mobileno'],
        $data['securityque'],
        $data['ans']
    );
    
    if ($stmt->execute()) {
        header("Location: admin_index.php?success=1");
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
$conn->close();
?>
<?php 
    session_start();
    include("config.php");
    if(isset($_POST['btnsub']))
    {
        $username=$_POST['username'];
        $password=$_POST['password'];
        $q=mysqli_query($conn,"select * from admin where username='$username' and password='$password'");
        $cnt=mysqli_num_rows($q);
        $row=mysqli_fetch_array( $q );
        if($cnt>=1)
        {
            $_SESSION['x']=$row['username'];
            echo "<script>window.location.href='/majorproject/'</script>";
        }
        else
        {
            echo "<script>alert('Password Or Username Does Not Match')</script>";
        }

    }



?>