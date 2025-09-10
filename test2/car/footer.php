</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function confirmDelete(id) {
        if(confirm("Are you sure you want to delete this car?")) {
            window.location.href = 'delete.php?id=' + id;
        }
    }
</script>
</body>
</html>