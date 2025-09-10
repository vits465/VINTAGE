<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);?>
<?php
include 'config.php';

if(isset($_POST['save'])){
    $comp_name = $_POST['comp_name'];
    $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/majorproject/images/";
    $target_file = $target_dir . basename($_FILES["comp_pic"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Validate image
    $check = getimagesize($_FILES["comp_pic"]["tmp_name"]);
    if($check === false) {
        die("File is not an image.");
    }
    // Add these checks before processing
if ($_FILES['comp_pic']['error'] !== UPLOAD_ERR_OK) {
    die("Upload failed with error code " . $_FILES['comp_pic']['error']);
}

// Generate unique filename
$extension = pathinfo($_FILES['comp_pic']['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '.' . $extension;
$target_file = $target_dir . $filename;

// Rest of your code...

    // Check file size (5MB limit)
    if ($_FILES["comp_pic"]["size"] > 5000000) {
        die("Sorry, your file is too large.");
    }

    // Allow certain file formats
    if(!in_array($imageFileType, ['jpg','jpeg','png','gif'])) {
        die("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");
    }

    // Upload file
    if(move_uploaded_file($_FILES["comp_pic"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO tbl_company (comp_name, comp_pic) VALUES (?, ?)");
        $stmt->execute([$comp_name, $target_file]);
        header("Location: index.php?success=Company added successfully");
    } else {
        header("Location: index.php?error=Error uploading file");
    }
}
?>