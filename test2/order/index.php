<?php include 'config.php'; 
    include '../header.php';
?>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-4">
            <h2>Order Management</h2>
            <a href="create.php" class="btn btn-primary">Add New Order</a>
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
                        $result = $pdo->query("SELECT * FROM tbl_order");
                        while($row = $result->fetch()):
                        ?>
                        <tr>
                            <td><?= $row['Id'] ?></td>
                            <td><?= $row['U_Id'] ?></td>
                            <td><?= $row['C_Id'] ?></td>
                            <td><?= $row['date'] ?></td>
                            <td><?= $row['time'] ?></td>
                            <td><?= $row['price'] ?></td>
                            <td><?= $row['address'] ?></td>
                            <td><?= $row['licno'] ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $row['status'] == 'completed' ? 'success' : 
                                    ($row['status'] == 'pending' ? 'warning' : 'danger') 
                                ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $row['Id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete.php?id=<?= $row['Id'] ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include'../footer.php';
?>