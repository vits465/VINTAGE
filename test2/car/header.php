<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .main-container {padding: 20px; margin-top: 20px;}
        .form-section {background: #f8f9fa; padding: 20px; border-radius: 5px;}
        .img-preview {max-width: 150px; height: auto; margin: 10px;}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Car Management</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="create.php">Add New Car</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php">View All Cars</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container main-container"></div>