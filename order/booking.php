<?php include 'config.php'; include '../header.php'; ?> <body class="bg-light"> <div class="container mt-5"> <h2 class="mb-4">Order Management System</h2>
Run
Copy code
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Product ID</th>
                            <th>User ID</th>
                            <th>Product Name</th>
                            <th>Amount</th>
                            <th>Total Amount</th>
                            <th>Discount</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Booking Status</th>
                            <th>Payment Status</th>
                            <th>Delivery Status</th>
                            <th>Completed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM booking");
                            
                            if($stmt->rowCount() > 0) {
                                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo '<tr>';
                                    echo '<td>'.htmlspecialchars($row['id']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['pid']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['uid']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['pname']).'</td>';
                                    echo '<td>₹'.htmlspecialchars($row['amount']).'</td>';
                                    echo '<td>₹'.htmlspecialchars($row['tot_amount']).'</td>';
                                    echo '<td>₹'.htmlspecialchars($row['c_discount']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['date']).'</td>';
                                    echo '<td>'.htmlspecialchars($row['time']).'</td>';
                                    
                                    // Booking Status Dropdown
                                    echo '<td>';
                                    echo '<select class="form-select" onchange="updateStatus('.$row['id'].', this.value)">';
                                    echo '<option value="1" '.($row['status'] == 1 ? 'selected' : '').'>1 - Booked</option>';
                                    echo '<option value="2" '.($row['status'] == 2 ? 'selected' : '').'>2 - Pending</option>';
                                    echo '<option value="3" '.($row['status'] == 3 ? 'selected' : '').'>3 - Completed</option>';
                                    echo '<option value="4" '.($row['status'] == 4 ? 'selected' : '').'>4 - Out for Delivery</option>';
                                    echo '</select>';
                                    echo '</td>';
                                    
                                    // Payment Status
                                    echo '<td><span class="badge bg-'.($row['c_discount'] == $row['tot_amount'] ? 'success' : 'danger').'">';
                                    echo ($row['c_discount'] == $row['tot_amount']) ? 'Paid' : 'Unpaid';
                                    echo '</span></td>';
                                    
                                    // Delivery Status
                                    echo '<td><span class="badge bg-'.(strtolower($row['c_o']) == 'yes' ? 'success' : 'warning').'">';
                                    echo ucfirst($row['c_o']);
                                    echo '</span></td>';
                                    
                                    // Completed Status
                                    echo '<td><span class="badge bg-'.($row['address'] ? 'success' : 'secondary').'">';
                                    echo $row['address'] ? 'Completed' : 'Pending';
                                    echo '</span></td>';
                                    
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="13" class="text-center">No records found</td></tr>';
                            }
                        } catch(PDOException $e) {
                            echo '<tr><td colspan="13" class="text-center text-danger">Error: '.$e->getMessage().'</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function updateStatus(orderId, status) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "update_status.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                console.log(xhr.responseText);
            }
        };
        xhr.send("id=" + orderId + "&status=" + status);
    }
</script>