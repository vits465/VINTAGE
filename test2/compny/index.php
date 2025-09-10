<?php include 'config.php'; 
include '../header.php';
?>
<?php  
$error = $success = '';

// Handle actions
if(isset($_POST['save'])) {
    // Insert or Update
    $comp_name = trim($_POST['comp_name']);
    $id = $_POST['id'] ?? 0;
    
    try {
        if(empty($comp_name)) {
            throw new Exception("Company name is required");
        }

        // File upload handling
        $comp_pic = '';
        if(!empty($_FILES['comp_pic']['name'])) {
            $file = $_FILES['comp_pic'];
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if(!in_array($ext, $allowed)) {
                throw new Exception("Invalid image format");
            }
            
            if($file['size'] > 5000000) {
                throw new Exception("File too large (max 5MB)");
            }
            
            $filename = uniqid() . '.' . $ext;
            $target = "../imges/" . $filename;
            
            if(!move_uploaded_file($file['tmp_name'], $target)) {
                throw new Exception("Failed to upload image");
            }
            
            $comp_pic = $target;
        }

        if($id > 0) { // Update
            if($comp_pic) {
                // Delete old image
                $stmt = $pdo->prepare("SELECT comp_pic FROM tbl_company WHERE Id = ?");
                $stmt->execute([$id]);
                $old = $stmt->fetchColumn();
                if($old && file_exists($old)) unlink($old);
                
                $stmt = $pdo->prepare("UPDATE tbl_company SET comp_name=?, comp_pic=? WHERE Id=?");
                $stmt->execute([$comp_name, $comp_pic, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE tbl_company SET comp_name=? WHERE Id=?");
                $stmt->execute([$comp_name, $id]);
            }
            $success = "Company updated!";
        } else { // Insert
            if(empty($comp_pic)) {
                throw new Exception("Company logo is required");
            }
            
            $stmt = $pdo->prepare("INSERT INTO tbl_company (comp_name, comp_pic) VALUES (?,?)");
            $stmt->execute([$comp_name, $comp_pic]);
            $success = "Company added!";
        }
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}

// Handle delete
if(isset($_GET['delete'])) {
    try {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("SELECT comp_pic FROM tbl_company WHERE Id = ?");
        $stmt->execute([$id]);
        $file = $stmt->fetchColumn();
        
        if($file && file_exists($file)) unlink($file);
        
        $stmt = $pdo->prepare("DELETE FROM tbl_company WHERE Id = ?");
        $stmt->execute([$id]);
        $success = "Company deleted!";
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}

// Get companies
$companies = $pdo->query("SELECT * FROM tbl_company")->fetchAll();

// Get edit data
$edit = [];
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tbl_company WHERE Id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
?>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><?= $edit ? 'Edit' : 'Add' ?> Company</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $edit['Id'] ?? 0 ?>">
                            
                            <div class="mb-3">
                                <label>Company Name</label>
                                <input type="text" name="comp_name" class="form-control" 
                                    value="<?= htmlspecialchars($edit['comp_name'] ?? '') ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Company Logo <?= !$edit ? '(required)' : '' ?></label>
                                <input type="file" name="comp_pic" class="form-control" 
                                    <?= !$edit ? 'required' : '' ?> accept="image/*">
                                    
                                <?php if($edit && !empty($edit['comp_pic'])): ?>
                                    <div class="mt-2">
                                        <img src="<?= $edit['comp_pic'] ?>" width="100" class="img-thumbnail">
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" name="save" class="btn btn-primary">
                                <?= $edit ? 'Update' : 'Save' ?>
                            </button>
                            
                            <?php if($edit): ?>
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12 mt-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Company List</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Company Name</th>
                                    <th>Logo</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($companies as $company): ?>
                                <tr>
                                    <td><?= $company['Id'] ?></td>
                                    <td><?= htmlspecialchars($company['comp_name']) ?></td>
                                    <td>
                                        <img src="<?= $company['comp_pic'] ?>" width="50" class="img-thumbnail">
                                    </td>
                                    <td>
                                        <a href="index.php?edit=<?= $company['Id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="index.php?delete=<?= $company['Id'] ?>" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Delete this company?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
    include '../footer.php';
 ?>
