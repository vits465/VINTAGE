<?php 
include 'config.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tbl_banner WHERE Id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Banner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Edit Banner</h2>
        <form action="update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['Id'] ?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="btitle" value="<?= $row['btitle'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="bdesc" rows="3"><?= $row['bdesc'] ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Current Image</label>
                <img src="../imges/<?= $row['bpic'] ?>" class="d-block mb-2" style="max-width: 200px;">
                <input type="file" class="form-control" name="bpic" accept="image/*">
                <input type="hidden" name="old_image" value="<?= $row['bpic'] ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
<?php 
include 'config.php';
// Add proper ID validation
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM tbl_banner WHERE Id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    
    if(!$row) {
        header("Location: index.php");
        exit;
    }
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!-- Rest of HTML remains the same -->