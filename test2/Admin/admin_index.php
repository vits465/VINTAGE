<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/majorproject/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/majorproject/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../header.php'; ?>
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Admin Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/majorproject/index.php">Home</a></li>
                    <li class="breadcrumb-item active">Admin List</li>
                </ol>
            </nav>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Admin List</h5>
                        <a href="admin_create.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add New Admin
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Username</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM admin";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>".$row['id']."</td>";
                                        echo "<td>".$row['username']."</td>";
                                        echo "<td>".$row['email']."</td>";
                                        echo "<td>".$row['mobile']."</td>";
                                        echo "<td>";
                                        echo "<a href='admin_edit.php?id=".$row['id']."' class='btn btn-sm btn-info me-2'><i class='bi bi-pencil'></i></a>";
                                        echo "<a href='admin_delete.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'><i class='bi bi-trash'></i></a>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include '../footer.php'; ?>
    <script src="/majorproject/assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new simpleDatatables.DataTable('.datatable');
        });
    </script>
</body>
</html>