<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit'])) {
    $content = $_POST["txt_content"];
    $insQry = "INSERT INTO tbl_feedback(feedback_content, artist_id) 
               VALUES('".$content."', '".$_SESSION['arid']."')";
    if($Con->query($insQry)) {
        ?>
        <script>
        alert("Feedback sent successfully");
        window.location="Feedback.php";
        </script>
        <?php
    }
}

if(isset($_GET['delid'])) {
    $delQry = "DELETE FROM tbl_feedback WHERE feedback_id='".$_GET['delid']."' AND artist_id='".$_SESSION['arid']."'";
    if($Con->query($delQry)) {
        ?>
        <script>
        alert("Deleted successfully");
        window.location="Feedback.php";
        </script>
        <?php
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Submit Feedback</h2>

    <div class="card mx-auto mb-4" style="max-width:700px;">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_content" class="form-label">Feedback</label>
                    <textarea name="txt_content" id="txt_content" class="form-control" rows="4" placeholder="Enter your feedback" required></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary">Submit Feedback</button>
                </div>
            </form>
        </div>
    </div>

    <h2 class="text-center mb-3">My Feedbacks</h2>
    <div class="card mx-auto" style="max-width:900px;">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>SL No</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $selQry = "SELECT * FROM tbl_feedback WHERE artist_id='".$_SESSION['arid']."' ORDER BY feedback_id DESC";
                    $cat = $Con->query($selQry);
                    if($cat->num_rows > 0){
                        while($data = $cat->fetch_assoc()) {
                            $i++;
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $data['feedback_content']; ?></td>
                                <td>
                                    <a href="Feedback.php?delid=<?php echo $data['feedback_id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure to delete?')">Delete</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="3" class="text-center">No Feedbacks Found</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</section>

<?php include("Footer.php"); ?>
