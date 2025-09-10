<?php
include 'config.php';

$error = '';
$success = '';
$admin_data = [];

if (!isset($_GET['id'])) {
    header("Location: admin_index.php");
    exit();
}

$id = sanitize($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $data = array_map('sanitize', $_POST);
        
        // Password update handling
        $password_update = '';
        if (!empty($data['password'])) {
            $hashed_password = hashPassword($data['password']);
            $password_update = "password = '$hashed_password', ";
        }

        $stmt = $conn->prepare("UPDATE admin SET
            username = ?,
            {$password_update}
            email = ?,
            mobileno = ?,
            securityque = ?,
            ans = ?
            WHERE Id = ?");

        $params = [
            $data['username'],
            $data['email'],
            $data['mobileno'],
            $data['securityque'],
            $data['ans'],
            $id
        ];

        if (!empty($password_update)) {
            array_unshift($params, $hashed_password);
        }

        $stmt->bind_param(str_repeat("s", count($params)), ...$params);

        if ($stmt->execute()) {
            $success = "Admin updated successfully!";
            header("Refresh: 2; URL=admin_index.php");
        } else {
            $error = "Error updating admin: " . $stmt->error;
        }
        
        $stmt->close();
    } catch(Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM admin WHERE Id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $error = "Admin not found!";
} else {
    $admin_data = $result->fetch_assoc();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Edit Admin</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php else: ?>
        
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" 
                           value="<?= $admin_data['username'] ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" class="form-control" name="password">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" 
                           value="<?= $admin_data['email'] ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mobile Number</label>
                    <input type="tel" class="form-control" name="mobileno" 
                           pattern="[0-9]{10}" value="<?= $admin_data['mobileno'] ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Security Question</label>
                    <select class="form-select" name="securityque" required>
                        <option value="What city were you born in?" <?= $admin_data['securityque'] == 'What city were you born in?' ? 'selected' : '' ?>>What city were you born in?</option>
                        <option value="What's your pet's name?" <?= $admin_data['securityque'] == "What's your pet's name?" ? 'selected' : '' ?>>What's your pet's name?</option>
                        <option value="Your favorite book?" <?= $admin_data['securityque'] == 'Your favorite book?' ? 'selected' : '' ?>>Your favorite book?</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Answer</label>
                    <input type="text" class="form-control" name="ans" 
                           value="<?= $admin_data['ans'] ?>" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="admin_index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>