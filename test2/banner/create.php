<?php include 'config.php'; include 'messages1.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Banner Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .file-upload {
            position: relative;
            overflow: hidden;
        }
        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
            width: 100%;
        }
        .gradient-bg {
            background: linear-gradient(120deg, #7f7fd5, #86a8e7, #91eae4);
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
        .shadow-soft {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><i class="bi bi-image"></i> <?= isset($banner) ? 'Edit Banner' : 'Create New Banner' ?></h3>
        </div>
        
        <div class="card-body">
            <form method="POST" action="<?= isset($banner) ? 'update.php' : 'insert.php' ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?php if(isset($banner)): ?>
                    <input type="hidden" name="id" value="<?= $banner['Id'] ?>">
                    <input type="hidden" name="current_image" value="<?= $banner['bpic'] ?>">
                <?php endif; ?>

                <div class="row g-4">
                    <!-- Title Field -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="btitle" name="btitle" 
                                   value="<?= isset($banner) ? htmlspecialchars($banner['btitle']) : '' ?>" 
                                   placeholder="Enter title" required pattern=".{3,}">
                            <label for="btitle" class="form-label">Title <span class="text-danger">*</span></label>
                            <div class="invalid-feedback">
                                Please enter a valid title (at least 3 characters)
                            </div>
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="bdesc" name="bdesc" 
                                      placeholder="Enter description" style="height: 120px" 
                                      required><?= isset($banner) ? htmlspecialchars($banner['bdesc']) : '' ?></textarea>
                            <label for="bdesc">Description <span class="text-danger">*</span></label>
                            <div class="invalid-feedback">
                                Please provide a meaningful description
                            </div>
                        </div>
                    </div>

                    <!-- Image Upload Field -->
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light">
                            <label class="form-label fw-bold">Banner Image <span class="text-danger">*</span></label>
                            <small class="d-block text-muted mb-3">Max 5MB • JPG, PNG, GIF</small>
                            
                            <div class="file-upload btn btn-outline-primary w-100 py-3">
                                <span><i class="bi bi-upload me-2"></i>Choose File</span>
                                <input type="file" class="file-upload-input" id="bpic" name="bpic" 
                                       accept="image/*" <?= !isset($banner) ? 'required' : '' ?>>
                            </div>
                            
                            <div class="mt-3" id="file-selected"></div>
                            
                            <?php if(isset($banner)): ?>
                            <div class="mt-4">
                                <p class="fw-bold mb-2">Current Image:</p>
                                <div class="border p-2 rounded-3">
                                    <img src="<?= $banner['bpic'] ?>" alt="Current Banner" 
                                         class="img-fluid rounded-2" style="max-height: 200px">
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="invalid-feedback d-block" id="file-feedback"></div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex justify-content-between mt-5">
                    <a href="index.php" class="btn btn-lg btn-outline-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Back to List
                    </a>
                    <button type="submit" class="btn btn-lg btn-primary px-5">
                        <i class="bi bi-save2"></i> <?= isset($banner) ? 'Update' : 'Save' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Enhanced Form Validation
(function () {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })

    // File Upload Display
    document.querySelectorAll('.file-upload-input').forEach(input => {
        input.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'No file chosen';
            document.getElementById('file-selected').innerHTML = `
                <div class="alert alert-info py-2">
                    <i class="bi bi-file-image"></i> Selected file: ${fileName}
                </div>
            `;
        });
    });

    // Image Preview
    document.getElementById('bpic')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('file-selected');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <div class="alert alert-success py-2">
                        <i class="bi bi-check-circle"></i> New image selected
                    </div>
                    <div class="mt-2 border p-2 rounded-3">
                        <img src="${e.target.result}" class="img-fluid rounded-2" style="max-height: 200px">
                    </div>
                `;
            }
            reader.readAsDataURL(file);
        }
    });
})()
</script>
</body>
</html>