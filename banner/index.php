<?php
include 'config.php';
include 'messages1.php';
include '../header.php';
?>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Banner List</h2>
        <a href="create.php" class="btn btn-primary mb-3">Add New Banner</a>
        
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM tbl_banner");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                            <td>{$row['Id']}</td>
                            <td>{$row['btitle']}</td>
                            <td><img src='../imges/{$row['bpic']}' style='max-width: 100px;'></td>
                            <td>{$row['bdesc']}</td>
                            <td>
                                <a href='edit.php?id={$row['Id']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='delete.php?id={$row['Id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
include '../header.php';
?>