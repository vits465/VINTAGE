<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show mt-3">
    <?php 
    echo $_SESSION['error']; 
    unset($_SESSION['error']); // Clear the error after displaying
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show mt-3">
    <?php 
    echo $_SESSION['success']; 
    unset($_SESSION['success']); // Clear the success message after displaying
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>