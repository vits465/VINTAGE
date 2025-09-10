<?php 
include 'config.php';
include '../header.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-4">
            <h2>Order Management</h2>
        </div>

        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show">
                <?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Customer ID</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Price</th>
                            <th>Address</th>
                            <th>License No</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM tbl_order");
                            
                            if($stmt->rowCount() > 0) {
                                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo '<tr>';
                                    echo '<td>'.htmlspecialchars($row['Id']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['U_Id']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['C_Id']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['date']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['time']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['price']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['address']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['licno']).'</td>';
                                    echo '<td><span class="badge bg-'.($row['status'] == 'completed' ? 'success' : ($row['status'] == 'pending' ? 'warning' : 'danger')).'">'.ucfirst($row['status']).'</span></td>';
                                    echo '<td>';
                                    echo '<a href="edit.php?id='.$row['Id'].'" class="btn btn-sm btn-warning">Edit</a> ';
                                    echo '<a href="delete.php?id='.$row['Id'].'" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
                                    echo '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="10" class="text-center">No orders found in database</td></tr>';
                            }
                        } catch(PDOException $e) {
                            echo '<tr><td colspan="10" class="text-center text-danger">Database Error: '.$e->getMessage().'</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include '../footer.php';
?>