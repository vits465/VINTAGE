<?php
include 'config.php';
include 'header1.php';
include '../header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM tblcar_input WHERE C_Id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Basic validation
    $car_name = $_POST['car_name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $status = $_POST['status'] ?? 'inactive';
    
    try {
        // Initialize update arrays
        $updateFields = [];
        $params = [];
        $types = '';
        
        // Handle text fields
        $updateFields[] = "car_name = ?";
        $params[] = $car_name;
        $types .= 's';
        
        $updateFields[] = "Car_price = ?";
        $params[] = $price;
        $types .= 'd';
        
        $updateFields[] = "status = ?";
        $params[] = $status;
        $types .= 's';
        
        // Handle file uploads
        $uploadDir = __DIR__ . '/images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        for ($i = 1; $i <= 4; $i++) {
            $fieldName = "pic$i";
            if (!empty($_FILES[$fieldName]['name'])) {
                $file = $_FILES[$fieldName];
                
                // Validate file
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                $maxSize = 2 * 1024 * 1024; // 2MB
                
                if (!in_array($file['type'], $allowedTypes)) {
                    throw new Exception("Invalid file type for image $i");
                }
                
                if ($file['size'] > $maxSize) {
                    throw new Exception("Image $i is too large (max 2MB)");
                }
                
                // Delete old image if exists
                if (!empty($car[$fieldName])) {
                    $oldFile = $uploadDir . $car[$fieldName];
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }
                
                // Generate unique filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . ".$ext";
                $destination = $uploadDir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $updateFields[] = "$fieldName = ?";
                    $params[] = $filename;
                    $types .= 's';
                } else {
                    throw new Exception("Failed to upload image $i");
                }
            }
        }
        
        // Prepare and execute update
        if (!empty($updateFields)) {
            $sql = "UPDATE tblcar_input SET " . implode(', ', $updateFields) . " WHERE C_Id = ?";
            $params[] = $id;
            $types .= 'i';
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            
            if ($stmt->execute()) {
                $success = "Car updated successfully!";
                // Refresh car data
                $stmt = $conn->prepare("SELECT * FROM tblcar_input WHERE C_Id = ?");
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $car = $stmt->get_result()->fetch_assoc();
            } else {
                throw new Exception("Database update failed: " . $stmt->error);
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <h2 class="mb-4">Edit Car</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $car['C_Id'] ?>">
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Basic Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Car Name</label>
                            <input type="text" name="car_name" class="form-control" 
                                value="<?= htmlspecialchars($car['car_name']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="<?= htmlspecialchars($car['Car_price']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" <?= $car['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $car['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Images</h5>
                        <p class="text-muted">Upload new images to replace existing ones</p>
                        
                        <div class="row g-3">
                            <?php for ($i = 1; $i <= 4; $i++): 
                                $fieldName = "pic$i";
                                $currentImage = $car[$fieldName];
                            ?>
                            <div class="col-md-6">
                                <div class="image-upload-card">
                                    <?php if (!empty($currentImage)): ?>
                                    <div class="mb-2">
                                        <img src="images/<?= $currentImage ?>" 
                                            class="img-thumbnail current-image"
                                            alt="Current Image <?= $i ?>">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" 
                                                name="delete_pic<?= $i ?>" id="delete_pic<?= $i ?>">
                                            <label class="form-check-label text-danger" for="delete_pic<?= $i ?>">
                                                Remove this image
                                            </label>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <input type="file" name="pic<?= $i ?>" 
                                            class="form-control" accept="image/*">
                                        <small class="text-muted">Max 2MB (JPEG, PNG, GIF)</small>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary px-5">
                    <i class="bi bi-save me-2"></i>Update Car
                </button>
                <a href="index.php" class="btn btn-outline-secondary ms-2">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>

<script>
// Add image preview functionality
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function(e) {
        const container = this.closest('.image-upload-card');
        const preview = container.querySelector('.current-image');
        const file = this.files[0];
        
        if (file && preview) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>

<?php include 'footer1.php'; ?>
<?include '../footer.php';?>