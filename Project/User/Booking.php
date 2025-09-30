<?php
include("../Assets/Connection/Connection.php");
session_start();

$package_id = $_GET['pid'];

if(isset($_POST['btn_book'])){
    $booking_date = $_POST['booking_date'];
    $booking_details = $_POST['txt_details'];
    $insQry = "INSERT INTO tbl_booking (package_id, user_id, booking_todate, booking_details, booking_date) 
               VALUES ('$package_id', '".$_SESSION['uid']."', '$booking_date', '$booking_details', CURDATE())";
    if($Con->query($insQry)){
        echo "<script>
                alert('Booking Confirmed Successfully');
                window.location='MyBookings.php';
              </script>";
    }
}

// Fetch Package Details
$selPkg = "SELECT p.*, a.artist_name FROM tbl_package p 
           INNER JOIN tbl_artist a ON p.artist_id = a.artist_id 
           WHERE p.package_id='$package_id'";
$resPkg = $Con->query($selPkg);
$pkg = $resPkg->fetch_assoc();
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">

<div class="card shadow-sm mx-auto" style="max-width:600px;">
    <div class="card-header bg-primary text-white text-center">
        <h3>Book Package</h3>
    </div>
    <div class="card-body">
        <!-- <h5 class="card-title"><?php echo $pkg['package_name']; ?></h5>
        <p class="card-text"><strong>Artist:</strong> <?php echo $pkg['artist_name']; ?></p>
        <p class="card-text"><strong>Amount:</strong> <?php echo $pkg['package_amount']; ?></p>
        <p class="card-text"><?php echo $pkg['package_details']; ?></p> -->

        <form method="post">
            <div class="mb-3">
                <label for="booking_date" class="form-label">Select Booking Date</label>
                <input type="date" class="form-control" name="booking_date" id="booking_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="mb-3">
                <label for="txt_details" class="form-label">Additional Details</label>
                <textarea name="txt_details" id="txt_details" class="form-control" rows="4" placeholder="Any special requests or info..."></textarea>
            </div>
            <div class="text-center">
                <button type="submit" name="btn_book" class="btn btn-success w-50">Confirm Booking</button>
            </div>
        </form>
    </div>
</div>

</div>
</section>

<?php include("Footer.php"); ?>
