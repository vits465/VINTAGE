<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Company</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Add New Company</h3>
                    </div>
                    <div class="card-body">
                        <form action="process.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" class="form-control" name="comp_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Company Logo</label>
                                <input type="file" class="form-control" name="comp_pic" accept="image/*" required>
                            </div>
                            <button type="submit" name="save" class="btn btn-primary">Save Company</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>