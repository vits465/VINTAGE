<?php
include 'config.php';
include 'header1.php';
include '../header.php';

// Initialize variables and error handling
$errors = [];
$fieldValues = [
    'car_name' => '',
    'car_price' => '',
    'car_desc' => '',
    'car_discount' => 0,
    'old_year' => date('Y'),
    'engine' => '',
    'speciality' => '',
    'status' => 'active',
    'limited_edition' => 0
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $fieldValues = [
        'car_name' => sanitizeInput($_POST['car_name'] ?? ''),
        'car_price' => (float)($_POST['car_price'] ?? 0),
        'car_desc' => sanitizeInput($_POST['car_desc'] ?? ''),
        'car_discount' => (float)($_POST['car_discount'] ?? 0),
        'old_year' => (int)($_POST['old_year'] ?? date('Y')),
        'engine' => sanitizeInput($_POST['engine'] ?? ''),
        'speciality' => sanitizeInput($_POST['speciality'] ?? ''),
        'status' => sanitizeInput($_POST['status'] ?? 'active'),
        'limited_edition' => isset($_POST['limited_edition']) ? 1 : 0
    ];

    // Basic validation
    if (empty($fieldValues['car_name'])) $errors[] = 'Car name is required';
    if ($fieldValues['car_price'] <= 0) $errors[] = 'Valid price is required';
    if ($fieldValues['car_discount'] < 0 || $fieldValues['car_discount'] > 100) {
        $errors[] = 'Discount must be between 0-100%';
    }

    // Handle file uploads with original path
    $uploadedFiles = [];
    for ($i = 1; $i <= 4; $i++) {
        $fileField = 'pic'.$i;
        if (!empty($_FILES[$fileField]['name'])) {
            $fileName = uniqid() . '_' . basename($_FILES[$fileField]['name']);
            $targetPath = "../imges/" . $fileName;
            
            if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $targetPath)) {
                $uploadedFiles[$fileField] = $fileName;
            } else {
                $errors[] = "Failed to upload image $i";
            }
        } else {
            $uploadedFiles[$fileField] = '';
        }
    }

   

    // Database insertion if no errors
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO tblcar_input (
                car_name, car_price, car_desc, car_discount, limited_edition,
                old_year, engine, speciality, status, pic1, pic2, pic3, pic4,company
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)");

            $stmt->bind_param(
                'sdssdissssssss',
                $fieldValues['car_name'],
                $fieldValues['car_price'],
                $fieldValues['car_desc'],
                $fieldValues['car_discount'],
                $fieldValues['limited_edition'],
                $fieldValues['old_year'],
                $fieldValues['engine'],
                $fieldValues['speciality'],
                $fieldValues['status'],
                $uploadedFiles['pic1'],
                $uploadedFiles['pic2'],
                $uploadedFiles['pic3'],
                $uploadedFiles['pic4'],
                $_POST['company']
            );

            if ($stmt->execute()) {
                $_SESSION['message'] = "Car added successfully!";
                header("Location: index.php");
                exit();
            }
        } catch (Exception $e) {
            error_log("Database error: " . $e->getMessage());
            $errors[] = "Error saving car. Please try again.";
        }
    }
}
?>

<?php
 $query="select * from tbl_company";
 $res=mysqli_query($conn, $query);
 $arr=array();
 while ($row=mysqli_fetch_assoc($res)) {
     array_push($arr,$row);

 }
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Add New Car</h3>
        </div>
        
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <h5>Please fix these errors:</h5>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <!-- Main Details -->
                    <div class="col-md-6">
                        <label class="form-label">Car Name <span class="text-danger">*</span></label>
                        <input type="text" name="car_name" class="form-control" 
                               value="<?= htmlspecialchars($fieldValues['car_name']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Price <span class="text-danger">*</span></label>
                        <input type="number" name="car_price" class="form-control"
                               step="0.01" min="0" value="<?= $fieldValues['car_price'] ?>" required>
                    </div>

                    <!-- Specifications -->
                    <div class="col-md-4">
                        <label class="form-label">Model Year</label>
                        <input type="number" name="old_year" class="form-control"
                               min="1900" max="<?= date('Y') + 1 ?>" 
                               value="<?= $fieldValues['old_year'] ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Engine Type</label>
                        <input type="text" name="engine" class="form-control"
                               value="<?= htmlspecialchars($fieldValues['engine']) ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Discount (%)</label>
                        <input type="number" name="car_discount" class="form-control"
                               min="0" max="100" step="0.1" 
                               value="<?= $fieldValues['car_discount'] ?>">
                    </div>

                    <!-- Additional Info -->
                    <div class="col-md-12">
                        <label class="form-label">Special Features</label>
                        <textarea name="speciality" class="form-control" rows="2"><?= htmlspecialchars($fieldValues['speciality']) ?></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="car_desc" class="form-control" rows="3"><?= htmlspecialchars($fieldValues['car_desc']) ?></textarea>
                    </div>

                    <!-- Status & Options -->
                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active" <?= $fieldValues['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $fieldValues['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Company <span class="text-danger">*</span></label>
                        <select name="company" class="form-select" required>
                            <?php
                            foreach($arr as $a){?>
                                <option value="<?=$a['comp_name']?>"><?=$a['comp_name']?></option>
                            <?php
                        }
                        ?>
                            <option name="none" id="">none of this</option>

                        </select>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="limited_edition" id="limited"
                                   <?= $fieldValues['limited_edition'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="limited">Limited Edition</label>
                        </div>
                    </div>

                    <!-- Image Uploads -->
                    <div class="col-12">
                        <h5>Car Images</h5>
                        <div class="row g-3">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                            <div class="col-md-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <label class="form-label">Image <?= $i ?></label>
                                        <input type="file" name="pic<?= $i ?>" 
                                               class="form-control" accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            Save Car
                        </button>
                        <a href="index.php" class="btn btn-secondary px-4">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer1.php'; ?>
<?include '../footer.php';?>