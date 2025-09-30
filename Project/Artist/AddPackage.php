<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $name    = $_POST['txt_name'];
    $details = $_POST['txt_details'];
    $amount  = $_POST['txt_amount'];
    $artist  = $_SESSION['arid'];

    $insQry = "INSERT INTO tbl_package (package_name, package_details, package_amount, artist_id) 
               VALUES ('$name', '$details', '$amount', '$artist')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Package Added Successfully");
            window.location="AddPackage.php";
        </script>
        <?php
    } 
}

if (isset($_GET['did'])) {
    $did = $_GET['did'];
    $delQry = "DELETE FROM tbl_package WHERE package_id = '$did' AND artist_id = '".$_SESSION['arid']."'";
    if ($Con->query($delQry)) {
        ?>
        <script>
            alert("Package Deleted Successfully");
            window.location="AddPackage.php";
        </script>
        <?php
    }
}

$selQry = "SELECT * FROM tbl_package WHERE artist_id = '".$_SESSION['arid']."'";
$res = $Con->query($selQry);
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Manage Packages</h2>

    <div class="card mx-auto mb-5" style="max-width:600px;">
        <div class="card-header text-center bg-primary text-white">
            Add New Package
        </div>
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label">Package Name</label>
                    <input type="text" name="txt_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Package Details</label>
                    <textarea name="txt_details" class="form-control" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text" name="txt_amount" class="form-control" required 
                           onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-success">Add Package</button>
                </div>
            </form>
        </div>
    </div>

    <h3 class="text-center mb-3">Your Packages</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>Sl.No</th>
                    <th>Name</th>
                    <th>Details</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 0;
            if ($res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['package_name']; ?></td>
                        <td><?php echo $row['package_details']; ?></td>
                        <td><?php echo $row['package_amount']; ?></td>
                        <td>
                            <a href="AddPackage.php?did=<?php echo $row['package_id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this package?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="5">No Packages Found</td>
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
