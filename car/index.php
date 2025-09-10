<?php
include 'config.php';
include 'header1.php';
include '../header.php';

$result = $conn->query("SELECT * FROM tblcar_input");
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold display-6">All Cars</h2>
        <a href="create.php" class="btn btn-primary btn-lg rounded-pill shadow">
            <i class="bi bi-plus-circle me-2"></i> Add New Car
        </a>
    </div>

    <div class="row g-4">
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rounded-4 hover-shadow">
                
                <!-- Image Carousel (Card View) -->
                <div id="carousel<?= $row['C_Id'] ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner rounded-top" style="height: 100px; overflow: hidden;">
                        <?php 
                        $first = true;
                        for ($i = 1; $i <= 4; $i++):
                            $pic = $row["pic$i"] ?? '';
                            if (!empty($pic) && file_exists("../imges/$pic")): ?>
                            <div class="carousel-item <?= $first ? 'active' : '' ?>">
                                <img src="../imges/<?= $pic ?>" 
                                     class="d-block w-100 object-fit-cover" 
                                     style="height: 100px;" 
                                     alt="Car Image <?= $i ?>">
                            </div>
                        <?php $first = false; endif; endfor; ?>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body text-center px-4">
                    <h5 class="card-title mt-2 fw-bold"><?= htmlspecialchars($row['car_name']) ?></h5>
                    <p class="text-muted small mb-1">ID: #<?= $row['C_Id'] ?></p>
                    <p class="fw-semibold mb-1 text-success">$<?= number_format($row['Car_price'], 2) ?></p>
                    <span class="badge bg-<?= $row['status'] === 'active' ? 'success' : 'danger' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="card-footer bg-white border-0 d-flex justify-content-around py-3">
                    <a href="edit.php?id=<?= $row['C_Id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <button onclick="confirmDelete(<?= $row['C_Id'] ?>)" 
                            class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                    <button class="btn btn-sm btn-outline-dark rounded-pill px-3" 
                            data-bs-toggle="modal" data-bs-target="#quickView<?= $row['C_Id'] ?>">
                        <i class="bi bi-eye"></i> View
                    </button>
                </div>
            </div>
        </div>

        <!-- Quick View Modal -->
        <div class="modal fade" id="quickView<?= $row['C_Id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content rounded-4">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title">Quick View - <?= htmlspecialchars($row['car_name']) ?></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Carousel (Quick View) -->
                        <div id="quickCarousel<?= $row['C_Id'] ?>" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2500">
                            <div class="carousel-inner rounded overflow-hidden" style="height: 300px;">
                                <?php 
                                $first = true;
                                $imageCount = 0;
                                for ($i = 1; $i <= 4; $i++): 
                                    $pic = $row["pic$i"];
                                    if (!empty($pic) && file_exists("../imges/$pic")): 
                                        $imageCount++; ?>
                                        <div class="carousel-item <?= $first ? 'active' : '' ?>">
                                            <img src="../imges/<?= $pic ?>" 
                                                 class="d-block w-100 object-fit-cover" 
                                                 style="height: 300px;" 
                                                 alt="Quick View Image <?= $i ?>">
                                        </div>
                                <?php $first = false; endif; endfor; ?>
                            </div>

                            <?php if ($imageCount > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#quickCarousel<?= $row['C_Id'] ?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#quickCarousel<?= $row['C_Id'] ?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                            <?php endif; ?>
                        </div>

                        <!-- Car Details -->
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Car Name:</strong> <?= htmlspecialchars($row['car_name']) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Price:</strong> $<?= number_format($row['Car_price'], 2) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Engine Type:</strong> <?= !empty($row['engine']) ? htmlspecialchars($row['engine']) : 'N/A' ?>
                            </li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this vehicle?')) {
        window.location.href = 'delete.php?id=' + id;
    }
}
</script>

<style>
.hover-shadow {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
}
.object-fit-cover {
    object-fit: cover;
    object-position: center;
}
</style>

<?php include 'footer1.php'; ?>
<?php include '../footer.php'; ?>
