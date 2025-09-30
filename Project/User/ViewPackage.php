<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Available Artist Packages</h2>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Sl.No</th>
                    <th>Package Name</th>
                    <th>Details</th>
                    <th>Rate</th>
                    <th>Artist Details</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_package p 
                       INNER JOIN tbl_artist a ON a.artist_id = p.artist_id";
            $result = $Con->query($selQry);

            if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['package_name']; ?></td>
                        <td><?php echo $data['package_details']; ?></td>
                        <td><?php echo $data['package_amount']; ?></td>
                        <td>
                            <strong><?php echo $data['artist_name']; ?></strong><br/>
                            <small><?php echo $data['artist_email']; ?></small><br/>
                            <small><?php echo $data['artist_contact']; ?></small>
                        </td>
                        <td>
                            <a href="Booking.php?pid=<?php echo $data['package_id']; ?>" 
                               class="btn btn-success btn-sm">
                               Book Now
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="6" class="text-center">No Packages Available</td>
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
