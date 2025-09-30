<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT *
           FROM tbl_booking b 
           INNER JOIN tbl_package p ON b.package_id = p.package_id
           INNER JOIN tbl_artist a ON p.artist_id = a.artist_id
           WHERE b.user_id = '".$_SESSION['uid']."' 
           ORDER BY b.booking_id DESC";
$res = $Con->query($selQry);
$currentDate = date('Y-m-d');
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
<h2 class="text-center mb-4">My Bookings</h2>

<table class="table table-striped table-bordered table-hover text-center">
    <thead class="table-dark">
        <tr>
            <th>Sl.No</th>
            <th>Package Name</th>
            <th>Amount</th>
            <th>Artist Name</th>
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
                <td>₹<?php echo $row['package_amount']; ?></td>
                <td><?php echo $row['artist_name']; ?></td>
                <td><?php echo $row['booking_todate']; ?></td>
                <td><?php echo $row['booking_details']; ?></td>
                <td>
                    <?php
                    if($row['booking_status'] == 0){
                        echo '<span class="badge bg-warning text-dark">Pending</span>';
                    } 
                    elseif($row['booking_status'] == 1){
                        echo '<span class="badge bg-info text-dark">Accepted</span><br><br>';
                        echo '<a href="Payment.php?bid='.$row['booking_id'].'&sts=1" class="btn btn-sm btn-primary">Pay Advance</a>';
                    } 
                    elseif($row['booking_status'] == 2){
                        echo '<span class="badge bg-danger">Rejected</span>';
                    } 
                    elseif($row['booking_status'] == 3){
                        echo '<span class="badge bg-success text-white">Advance Paid</span><br>';
                        if($row['booking_todate'] == $currentDate){
                            echo '<a href="Payment.php?bid='.$row['booking_id'].'&sts=2" class="btn btn-sm btn-primary mt-1">Pay Balance</a>';
                        }
                    } 
                    elseif($row['booking_status'] == 4){
                        echo '<span class="badge bg-dark text-white">Completed</span><br>';
                        echo '<a href="Rating.php?aid='.$row['artist_id'].'" class="btn btn-sm btn-warning mt-1">Rating</a>';
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="7">No Bookings Found</td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</div>
</section>

<?php include("Footer.php"); ?>
