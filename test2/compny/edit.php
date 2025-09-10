<?php 
include 'config.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tbl_company WHERE Id = ?");
$stmt->execute([$id]);
$company = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<!-- Similar to create.php but with existing values -->
<form action="process_edit.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $company['Id'] ?>">
    <div class="mb-3">
        <label class="form-label">Company Name</label>
        <input type="text" class="form-control" name="comp_name" value="<?= $company['comp_name'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Current Logo</label><br>
        <img src="<?= $company['comp_pic'] ?>" width="100" class="img-thumbnail mb-2">
        <label class="form-label">New Logo (leave blank to keep current)</label>
        <input type="file" class="form-control" name="comp_pic" accept="image/*">
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update Company</button>
</form>