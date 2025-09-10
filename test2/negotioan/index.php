<?php
include 'config.php';
include 'crud.php';
include '../header.php';
?>

<body class="bg-light">
    <div class="container-lg mt-4">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Negotiation Management</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus-circle"></i> Add New
                </button>
            </div>

            <div class="card-body">
                <?php if(isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show">
                        <?= $_SESSION['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>User ID</th>
                                <th>Client ID</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Meeting Place</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $negotiations = get_all_negotiations($conn); ?>
                            <?php foreach($negotiations as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['Id']) ?></td>
                                <td><?= htmlspecialchars($row['uid']) ?></td>
                                <td><?= htmlspecialchars($row['cid']) ?></td>
                                <td><?= htmlspecialchars($row['desc']) ?></td>
                                <td><?= number_format($row['price'], 2) ?></td>
                                <td>
                                    <span class="badge rounded-pill bg-<?= $row['status'] === 'Active' ? 'success' : 'secondary' ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['meeting_place']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning edit-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal" 
                                            data-id="<?= $row['Id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-btn" 
                                            data-id="<?= $row['Id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="crud.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Negotiation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">User ID</label>
                            <input type="number" name="uid" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client ID</label>
                            <input type="number" name="cid" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="desc" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meeting Place</label>
                            <input type="text" name="meeting_place" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="create" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <!-- Content will be loaded via AJAX -->
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).ready(function(){
        // Edit Modal Handler
        $('.edit-btn').click(function(){
            const id = $(this).data('id');
            $.ajax({
                url: 'crud.php',
                method: 'GET',
                data: {action: 'fetch', id: id},
                success: function(response){
                    $('#editModal').html(response);
                    $('#editModal').modal('show');
                }
            });
        });

        // Delete Handler
        $('.delete-btn').click(function(){
            if(confirm('Are you sure you want to delete this record?')){
                const id = $(this).data('id');
                window.location.href = `crud.php?action=delete&id=${id}`;
            }
        });
    });
    </script>
</body>
</html>
<?php
include'../footer.php';
?>