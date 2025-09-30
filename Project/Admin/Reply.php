<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$cid = $_GET['cid'];
$selQry = "SELECT * FROM tbl_complaint WHERE complaint_id = '".$cid."'";
$res = $Con->query($selQry);

if($res->num_rows == 0){
    ?>
    <script>
        alert("Complaint not found");
        window.location = "ViewComplaint.php";
    </script>
    <?php
    exit;
}

$data = $res->fetch_assoc();

if(isset($_POST['btn_submit'])){
    $reply = trim($_POST['txt_reply']);

    if(empty($reply)){
        ?>
        <script>alert("Reply cannot be empty");</script>
        <?php
    } else {
        $upQry = "UPDATE tbl_complaint SET complaint_reply = '".$reply."', complaint_status = 1 
                  WHERE complaint_id = '".$cid."'";
        if($Con->query($upQry)){
        ?>
            <script>
                alert('Reply Submitted Successfully');
                window.location = "ViewComplaint.php";
            </script>
        <?php
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reply to Complaint</title>
<style>
  .table-container {width: 80%; margin: 20px auto;}
</style>
</head>
<body>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-primary">Reply to Complaint</h4>
  <form id="form1" name="form1" method="post" action="">
    <table class="table table-bordered align-middle">
      <tr>
        <th style="width:200px;">Reply</th>
        <td>
          <textarea name="txt_reply" id="txt_reply" class="form-control" rows="5" 
                    required placeholder="Enter your reply here" maxlength="1000"><?php 
                    echo isset($data['complaint_reply']) ? htmlspecialchars($data['complaint_reply']) : ''; ?></textarea>
        </td>
      </tr>
      <tr>
        <td colspan="2" class="text-center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-danger px-4" />
          <a href="ViewComplaint.php" class="btn btn-secondary px-4">Back</a>
        </td>
      </tr>
    </table>
  </form>
</div>

<?php include("Footer.php"); ?>
</body>
</html>
