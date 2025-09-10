<?php
include 'dbcon.php';
include 'header.php';
?>

<main id="main" class="main" style="padding: 20px; background-color: #f6f6fe; justify-content:center;">

    <section class="section dashboard">
        <!-- Cards Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; justify-items: center;">
            <!-- Revenue Card -->
            <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); width: 100%; max-width: 300px; text-align: center;">
                <h5 style="color: #666; font-size: 16px; margin: 0 0 15px 0;">Total Revenue</h5>
                <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                    <div style="background: #f6f6fe; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-currency-dollar" style="font-size: 24px; color: #4154f1;"></i>
                    </div>
                    <div>
                        <?php
                        $sql = "SELECT SUM(amount) AS amount FROM booking";
                        $result = mysqli_query($con, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo '<h6 style="margin: 0; font-size: 24px; color: #012970;">₹'.number_format($row['amount'] ?? 0, 2).'</h6>';
                        ?>
                    </div>
                </div>
            </div>

            <!-- Brands Card -->
            <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); width: 100%; max-width: 300px; text-align: center;">
                <h5 style="color: #666; font-size: 16px; margin: 0 0 15px 0;">Brands</h5>
                <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                    <div style="background: #f6f6fe; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-building" style="font-size: 24px; color: #4154f1;"></i>
                    </div>
                    <div>
                        <?php
                        $sql = "SELECT COUNT(*) AS count FROM tbl_company";
                        $result = mysqli_query($con, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo '<h6 style="margin: 0; font-size: 24px; color: #012970;">'.($row['count'] ?? 0).'</h6>';
                        ?>
                    </div>
                </div>
            </div>

            <!-- Banners Card -->
            <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); width: 100%; max-width: 300px; text-align: center;">
                <h5 style="color: #666; font-size: 16px; margin: 0 0 15px 0;">Banners</h5>
                <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                    <div style="background: #f6f6fe; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-images" style="font-size: 24px; color: #4154f1;"></i>
                    </div>
                    <div>
                        <?php
                        $sql = "SELECT COUNT(*) AS count FROM tbl_banner";
                        $result = mysqli_query($con, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo '<h6 style="margin: 0; font-size: 24px; color: #012970;">'.($row['count'] ?? 0).'</h6>';
                        ?>
                    </div>
                </div>
            </div>

            <!-- Cars Card -->
            <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); width: 100%; max-width: 300px; text-align: center;">
                <h5 style="color: #666; font-size: 16px; margin: 0 0 15px 0;">Cars</h5>
                <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                    <div style="background: #f6f6fe; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-car-front" style="font-size: 24px; color: #4154f1;"></i>
                    </div>
                    <div>
                        <?php
                        $sql = "SELECT COUNT(*) AS count FROM tblcar_input";
                        $result = mysqli_query($con, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo '<h6 style="margin: 0; font-size: 24px; color: #012970;">'.($row['count'] ?? 0).'</h6>';
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Container -->
        <div style="display: flex; flex-direction: column; gap: 20px; align-items: center;">
            <!-- Recent Booking Table -->
            <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); width: 100%; max-width: 1200px;">
                <h5 style="color: #666; font-size: 16px; margin: 0 0 15px 0; text-align: center;">Recent Booking</h5>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin: 0 auto;">
                        <thead>
                            <tr style="border-bottom: 1px solid #eee;">
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Booking ID</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Customer</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Amount</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM booking ORDER BY date";
                            $result = mysqli_query($con, $sql);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo '<tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 12px 15px; text-align: center;">#'.$row['id'].'</td>
                                    <td style="padding: 12px 15px; text-align: center;">'.$row['pname'].'</td>
                                    <td style="padding: 12px 15px; text-align: center;">₹'.number_format($row['amount'], 2).'</td>
                                    <td style="padding: 12px 15px; text-align: center;">
                                        <span style="background: #e7f7ed; color: #28a745; padding: 4px 8px; border-radius: 4px; font-size: 14px;">
                                            Completed
                                        </span>
                                    </td>
                                </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); width: 100%; max-width: 1200px;">
                <h5 style="color: #666; font-size: 16px; margin: 0 0 15px 0; text-align: center;">Recent Orders</h5>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin: 0 auto;">
                        <thead>
                            <tr style="border-bottom: 1px solid #eee;">
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Order ID</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Description</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Meetingplace</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Price</th>
                                <th style="padding: 12px 15px; text-align: center; color: #012970;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM tbl_nego ORDER BY Id";
                            $result = mysqli_query($con, $sql);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo '<tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 12px 15px; text-align: center;">#'.$row['Id'].'</td>
                                    <td style="padding: 12px 15px; text-align: center;">'.$row['desc'].'</td>
                                    <td style="padding: 12px 15px; text-align: center;">'.$row['meeting_place'].'</td>
                                    <td style="padding: 12px 15px; text-align: center;">₹'.number_format($row['price'], 2).'</td>
                                    <td style="padding: 12px 15px; text-align: center;">
                                        <span style="background: #e7f7ed; color: #28a745; padding: 4px 8px; border-radius: 4px; font-size: 14px;">
                                            Completed
                                        </span>
                                    </td>
                                </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include 'footer.php';
?>