<?php
session_start();
include 'config.php';

// Create
if(isset($_POST['create'])) {
    try {
        $stmt = $conn->prepare("INSERT INTO tbl_nego 
            (uid, cid, `desc`, price, status, meeting_place) 
            VALUES (?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_POST['uid'],
            $_POST['cid'],
            $_POST['desc'],
            $_POST['price'],
            $_POST['status'],
            $_POST['meeting_place']
        ]);

        $_SESSION['message'] = "Record created successfully!";
        $_SESSION['msg_type'] = "success";
    } catch(PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: index.php");
    exit();
}

// Read (Single)
if(isset($_GET['action']) && $_GET['action'] == 'fetch') {
    if(isset($_GET['id'])) {
        try {
            $stmt = $conn->prepare("SELECT * FROM tbl_nego WHERE Id = ?");
            $stmt->execute([$_GET['id']]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo '<div class="modal-content">
                <form action="crud.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Negotiation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="'.$row['Id'].'">
                        <div class="mb-3">
                            <label>User ID</label>
                            <input type="number" name="uid" class="form-control" 
                                value="'.$row['uid'].'" required min="1">
                        </div>
                        <div class="mb-3">
                            <label>Client ID</label>
                            <input type="number" name="cid" class="form-control" 
                                value="'.$row['cid'].'" required min="1">
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="desc" class="form-control" rows="3" required>'
                                .htmlspecialchars($row['desc']).
                            '</textarea>
                        </div>
                        <div class="mb-3">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price" 
                                class="form-control" value="'.$row['price'].'" required>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Active" '.($row['status']=='Active'?'selected':'').'>Active</option>
                                <option value="Inactive" '.($row['status']=='Inactive'?'selected':'').'>Inactive</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Meeting Place</label>
                            <input type="text" name="meeting_place" 
                                class="form-control" value="'.htmlspecialchars($row['meeting_place']).'" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>';
        } catch(PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
    exit();
}

// Update
if(isset($_POST['update'])) {
    try {
        $stmt = $conn->prepare("UPDATE tbl_nego SET 
            uid = ?,
            cid = ?,
            `desc` = ?,
            price = ?,
            status = ?,
            meeting_place = ?
            WHERE Id = ?");
        
        $stmt->execute([
            $_POST['uid'],
            $_POST['cid'],
            $_POST['desc'],
            $_POST['price'],
            $_POST['status'],
            $_POST['meeting_place'],
            $_POST['id']
        ]);

        $_SESSION['message'] = "Record updated successfully!";
        $_SESSION['msg_type'] = "success";
    } catch(PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: index.php");
    exit();
}

// Delete
if(isset($_GET['action']) && $_GET['action'] == 'delete') {
    if(isset($_GET['id'])) {
        try {
            $stmt = $conn->prepare("DELETE FROM tbl_nego WHERE Id = ?");
            $stmt->execute([$_GET['id']]);
            
            $_SESSION['message'] = "Record deleted successfully!";
            $_SESSION['msg_type'] = "success";
        } catch(PDOException $e) {
            $_SESSION['message'] = "Error: " . $e->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
        header("Location: index.php");
        exit();
    }
}

// Get All Records
function get_all_negotiations($conn) {
    try {
        $stmt = $conn->query("SELECT * FROM tbl_nego");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>