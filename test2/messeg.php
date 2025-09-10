<?php
    if(isset($_SESSION["messeg"])) :
?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
<strong>Hello!</strong>  <?= $_SESSION["messeg"]; ?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php
unset($_SESSION['messeg']);
endif;
?>