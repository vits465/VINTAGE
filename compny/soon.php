<?php
include 'header.php';
// Database configuration
$host = 'localhost';
$dbname = 'majorproject';
$user = 'root';
$pass = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// File upload configuration
$upload_dir = 'imges/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

// Delete action
if ($action === 'delete') {
    $stmt = $conn->prepare("SELECT car_pic1, car_pic2 FROM tbl_soon WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();
    
    if ($car) {
        @unlink($upload_dir . $car['car_pic1']);
        @unlink($upload_dir . $car['car_pic2']);
        $conn->prepare("DELETE FROM tbl_soon WHERE id = ?")->execute([$id]);
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'car_name' => $_POST['car_name'],
        'car_price' => $_POST['car_price'],
        'date' => $_POST['date'],
        'id' => $_POST['id'] ?? 0
    ];

    // Handle file uploads
    $pics = ['car_pic1', 'car_pic2'];
    foreach ($pics as $pic) {
        if (!empty($_FILES[$pic]['name'])) {
            $filename = uniqid() . '_' . basename($_FILES[$pic]['name']);
            move_uploaded_file($_FILES[$pic]['tmp_name'], $upload_dir . $filename);
            $data[$pic] = $filename;
        } elseif (!empty($_POST['existing_'.$pic])) {
            $data[$pic] = $_POST['existing_'.$pic];
        } else {
            $data[$pic] = '';
        }
    }

    if ($data['id']) {
        // Update
        $stmt = $conn->prepare("UPDATE tbl_soon SET 
            car_name = ?, car_pic1 = ?, car_pic2 = ?, car_price = ?, date = ?
            WHERE id = ?");
        $stmt->execute([
            $data['car_name'],
            $data['car_pic1'],
            $data['car_pic2'],
            $data['car_price'],
            $data['date'],
            $data['id']
        ]);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO tbl_soon
            (car_name, car_pic1, car_pic2, car_price, date)
            VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['car_name'],
            $data['car_pic1'],
            $data['car_pic2'],
            $data['car_price'],
            $data['date']
        ]);
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Fetch car for editing
$car = [];
if ($action === 'edit' && $id) {
    $stmt = $conn->prepare("SELECT * FROM tbl_soon WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .preview-image { max-width: 150px; height: auto; margin: 10px 0; }
        .table-img { max-width: 100px; }
        .container { padding: 20px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><?= $car ? 'Edit' : 'Add' ?> Car</h3>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $car['id'] ?? 0 ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Car Name</label>
                            <input type="text" name="car_name" class="form-control" required 
                                value="<?= htmlspecialchars($car['car_name'] ?? '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="number" name="car_price" class="form-control" required 
                                value="<?= $car['car_price'] ?? '' ?>">
                        </div>
                        
                        <?php foreach (['car_pic1', 'car_pic2'] as $pic): ?>
                        <div class="col-md-6">
                            <label class="form-label"><?= ucfirst(str_replace('_', ' ', $pic)) ?></label>
                            <input type="file" name="<?= $pic ?>" class="form-control">
                            <?php if (!empty($car[$pic])): ?>
                                <div class="mt-2">
                                    <img src="<?= $upload_dir . $car[$pic] ?>" class="preview-image">
                                    <input type="hidden" name="existing_<?= $pic ?>" 
                                        value="<?= $car[$pic] ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" required 
                                value="<?= $car['date'] ?? date('Y-m-d') ?>">
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Save Car</button>
                            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <h2 class="mt-5 mb-3">Cars List</h2>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Images</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->query("SELECT * FROM tbl_soon ORDER BY id DESC");
                    while ($row = $stmt->fetch()):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['car_name']) ?></td>
                        <td>
                            <?php foreach (['car_pic1', 'car_pic2'] as $pic): 
                                if ($row[$pic]): ?>
                                    <img src="<?= $upload_dir . $row[$pic] ?>" class="table-img img-thumbnail">
                            <?php endif; endforeach; ?>
                        </td>
                        <td>$<?= number_format($row['car_price']) ?></td>
                        <td><?= date('M d, Y', strtotime($row['date'])) ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?action=delete&id=<?= $row['id'] ?>" 
                                class="btn btn-sm btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this car?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include 'footer.php';?>
</html>