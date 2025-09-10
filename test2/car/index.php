<?php
include 'config.php';
include 'header.php';

$result = $conn->query("SELECT * FROM tblcar_input");
?>

<div class="container py-4">
    <h2 class="mb-4 display-5 fw-bold text-primary">Available Cars</h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col">
            <div class="card h-100 shadow-lg border-0 hover-shadow transition-all">
                <!-- Image Section -->
                <div class="position-relative overflow-hidden" style="height: 220px;">
                    <?php if(!empty($row['pic1'])): ?>
                        <img src="../imges/<?= $row['pic1'] ?>" 
                             class="card-img-top h-100 object-fit-cover" 
                             alt="<?= $row['car_name'] ?>"
                             loading="lazy">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                            <i class="bi bi-car-front fs-1 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge rounded-pill bg-<?= $row['status'] == 'active' ? 'success' : 'danger' ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 card-title mb-0 fw-bold"><?= $row['car_name'] ?></h3>
                        <div class="text-end">
                            <div class="h4 text-primary mb-0">$<?= number_format($row['Car_price'], 2) ?></div>
                            <small class="text-muted">excl. taxes</small>
                        </div>
                    </div>

                    <!-- Specifications -->
                    <div class="specs-grid mb-3">
                        <?php if(isset($row['year'])): ?>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar-check text-muted"></i>
                            <span class="fw-medium"><?= $row['year'] ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(isset($row['mileage'])): ?>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-speedometer2 text-muted"></i>
                            <span class="fw-medium"><?= number_format($row['mileage']) ?> km</span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(isset($row['transmission'])): ?>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-gear text-muted"></i>
                            <span class="fw-medium"><?= $row['transmission'] ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between align-items-center pt-0">
                    <small class="text-muted">ID: #<?= $row['C_Id'] ?></small>
                    <div class="btn-group">
                        <a href="edit.php?id=<?= $row['C_Id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                        <button onclick="confirmDelete(<?= $row['C_Id'] ?>)" 
                                class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function confirmDelete(id) {
    if(confirm('Are you sure you want to permanently delete this vehicle?')) {
        window.location.href = 'delete.php?id=' + id;
    }
}
</script>

<style>
.hover-shadow {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15)!important;
}

.specs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1rem;
}

.object-fit-cover {
    object-fit: cover;
    object-position: center;
}

.rounded-pill {
    border-radius: 50rem!important;
}
</style>

<?php include 'footer.php'; ?>