<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Create New Admin</h2>
        <form action="admin_process_create.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mobile Number</label>
                    <input type="tel" class="form-control" name="mobileno" pattern="[0-9]{10}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Security Question</label>
                    <select class="form-select" name="securityque" required>
                        <option value="">Select Question</option>
                        <option value="What city were you born in?">What city were you born in?</option>
                        <option value="What's your pet's name?">What's your pet's name?</option>
                        <option value="Your favorite book?">Your favorite book?</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Answer</label>
                    <input type="text" class="form-control" name="ans" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Create Admin</button>
                    <a href="admin_index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>