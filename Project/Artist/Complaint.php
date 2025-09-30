<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $complaint = $_POST['txt_complaint'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, complaint_date, artist_id) 
               VALUES('".$title."', '".$complaint."', CURDATE(), '".$_SESSION['arid']."')";

    if($Con->query($insQry)) {
        ?>
        <script>
        alert("Complaint Submitted Successfully");
        window.location="Complaint.php";
        </script>
        <?php
    }
}

if(isset($_GET['delid'])) {
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id='".$_GET['delid']."' AND artist_id='".$_SESSION['arid']."'";
    if($Con->query($delQry)) {
        ?>
        <script>
        alert("Complaint Deleted Successfully");
        window.location="Complaint.php";
        </script>
        <?php
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Submit Complaint</h2>

    <div class="card mx-auto mb-4" style="max-width:700px;">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_title" class="form-label">Title</label>
                    <input type="text" name="txt_title" id="txt_title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="txt_complaint" class="form-label">Complaint</label>
                    <textarea name="txt_complaint" id="txt_complaint" class="form-control" rows="5" required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary me-2">Submit</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <h2 class="text-center mb-3">My Complaints</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>SL No</th>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Complaint</th>
                    <th>Reply</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM tbl_complaint WHERE artist_id='".$_SESSION['arid']."' ORDER BY complaint_id DESC";
            $cat = $Con->query($selQry);
            if($cat->num_rows > 0){
                while($data = $cat->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['complaint_date']; ?></td>
                        <td><?php echo $data['complaint_title']; ?></td>
                        <td><?php echo $data['complaint_content']; ?></td>
                        <td><?php echo ($data['complaint_status']==1) ? $data['complaint_reply'] : "Not Replied"; ?></td>
                        <td>
                            <a href="Complaint.php?delid=<?php echo $data['complaint_id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure to delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="6" class="text-center">No Complaints Found</td>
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
