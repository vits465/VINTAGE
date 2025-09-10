<?php
include 'config.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tbl_order WHERE Id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Edit Order #<?= $order['Id'] ?></h4>
            </div>
            <div class="card-body">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $order['Id'] ?>">
                    <!-- Repeat the form fields from create.php with values -->
                    <!-- Example for one field: -->
                    <div class="col-md-6">
                        <label class="form-label">User ID</label>
                        <input type="number" name="U_Id" class="form-control" 
                               value="<?= $order['U_Id'] ?>" required>
                    </div>
                    <!-- Add other fields similarly -->
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary" name="update">Update Order</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>