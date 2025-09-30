<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit'])) {
    $content = $_POST["txt_content"];
    $insQry = "INSERT INTO tbl_feedback(feedback_content, user_id) 
               VALUES('".$content."', '".$_SESSION['uid']."')";
    if($Con->query($insQry)) {
        echo "<script>alert('Feedback sent successfully'); window.location='Feedback.php';</script>";
    }
}

if(isset($_GET['delid'])) {
    $delQry = "DELETE FROM tbl_feedback WHERE feedback_id='".$_GET['delid']."' AND user_id='".$_SESSION['uid']."'";
    if($Con->query($delQry)) {
        echo "<script>alert('Deleted successfully'); window.location='Feedback.php';</script>";
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">

<!-- Feedback Form Card -->
<div class="card mx-auto shadow-sm mb-4" style="max-width:700px;">
    <div class="card-header bg-primary text-white text-center">
        <h3>Submit Feedback</h3>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                    <label for="txt_content" class="form-label">Feedback</label>
                    <textarea name="txt_content" id="txt_content" class="form-control" rows="4" placeholder="Enter your feedback" required></textarea>
                </div>
            <div class="text-center">
                <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
            </div>
        </form>
    </div>
</div>

<!-- Feedback List Card -->
<div class="card mx-auto shadow-sm" style="max-width:900px;">
    <div class="card-header bg-secondary text-white text-center">
        <h3>My Feedbacks</h3>
    </div>
    <div class="card-body">
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_feedback WHERE user_id='".$_SESSION['uid']."' ORDER BY feedback_id DESC";
        $cat = $Con->query($selQry);
        if($cat->num_rows > 0){
        ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL No</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($data = $cat->fetch_assoc()) { $i++; ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['feedback_content']; ?></td>
                        <td>
                            <a href="Feedback.php?delid=<?php echo $data['feedback_id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure to delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } else { ?>
            <p class="text-center">No feedbacks submitted yet.</p>
        <?php } ?>
    </div>
</div>

</div>
</section>

<?php include("Footer.php"); ?>
