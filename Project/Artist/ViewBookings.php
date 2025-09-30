<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_GET['action']) && isset($_GET['bid'])){
    $bid = $_GET['bid'];
    if($_GET['action'] == 'accept'){
        $Con->query("UPDATE tbl_booking SET booking_status = 1 WHERE booking_id = '$bid'");
    } elseif($_GET['action'] == 'reject'){
        $Con->query("UPDATE tbl_booking SET booking_status = 2 WHERE booking_id = '$bid'");
    }
    header("Location: ViewBookings.php");
    exit;
}

$selQry = "SELECT *
           FROM tbl_booking b
           INNER JOIN tbl_package p ON b.package_id = p.package_id
           INNER JOIN tbl_user u ON b.user_id = u.user_id
           WHERE p.artist_id = '".$_SESSION['arid']."'
           ORDER BY b.booking_id DESC";
$res = $Con->query($selQry);
$currentDate = date('Y-m-d');
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Bookings For Your Packages</h2>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Sl.No</th>
                    <th>Package Name</th>
                    <th>Amount</th>
                    <th>User Name</th>
                    <th>User Contact</th>
                    <th>Booking To Date</th>
                    <th>Booking Details</th>
                    <th>Status / Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($res->num_rows > 0){
                $i = 0;
                while($row = $res->fetch_assoc()){
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['package_name']; ?></td>
                        <td><?php echo $row['package_amount']; ?></td>
                        <td><?php echo $row['user_name']; ?></td>
                        <td>
                            <?php echo $row['user_contact']; ?><br>
                            <?php echo $row['user_email']; ?>
                        </td>
                        <td><?php echo $row['booking_todate']; ?></td>
                        <td><?php echo $row['booking_details']; ?></td>
                        <td>
                            <?php
                            switch($row['booking_status']){
                                case 0: // Pending
                                    ?>
                                    <a href="ViewBookings.php?action=accept&bid=<?php echo $row['booking_id']; ?>" 
                                       class="btn btn-success btn-sm mb-1">Accept</a>
                                    <a href="ViewBookings.php?action=reject&bid=<?php echo $row['booking_id']; ?>" 
                                       class="btn btn-danger btn-sm mb-1">Reject</a>
                                    <?php
                                    break;
                                case 1: // Accepted
                                    echo "<span class='badge bg-success'>Accepted</span>";
                                    break;
                                case 2: // Rejected
                                    echo "<span class='badge bg-danger'>Rejected</span>";
                                    break;
                                case 3: // Advance Paid
                                    echo "<span class='badge bg-primary'>Advance Paid</span>";
                                    if($row['booking_todate'] == $currentDate){
                                        ?>
                                        <br>
                                        <a href="BalancePaymentArtist.php?bid=<?php echo $row['booking_id']; ?>" 
                                           class="btn btn-info btn-sm mt-1">Receive Balance</a>
                                        <?php
                                    }
                                    break;
                                case 4: // Completed
                                    echo "<span class='badge bg-secondary'>Completed</span>";
                                    break;
                                default:
                                    echo "Unknown";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="8" class="text-center">No Bookings Found</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</section>

<?php include("Footer.php"); ?>
