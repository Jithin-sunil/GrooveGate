<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback Management</title>
<style>
  .table-container {width: 95%; margin: 20px auto;}
  td, th {vertical-align: middle; text-align: center;}
</style>
</head>
<body>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-primary">User Feedbacks</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-info">
      <tr>
        <th>Sl.No</th>
        <th>Feedback</th>
        <th>User Details</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_feedback f 
                 INNER JOIN tbl_user u ON u.user_id = f.user_id";
      $res = $Con->query($selQry);
      if($res->num_rows > 0){
        while($data = $res->fetch_assoc()){ $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['feedback_content']; ?></td>
            <td>
              <?php echo $data['user_name']; ?><br/>
              <?php echo $data['user_email']; ?>
            </td>
          </tr>
        <?php }
      } else {
        echo "<tr><td colspan='3'>No User Feedbacks</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-success">Artist Feedbacks</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-success">
      <tr>
        <th>Sl.No</th>
        <th>Feedback</th>
        <th>Artist Details</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_feedback f 
                 INNER JOIN tbl_artist a ON a.artist_id = f.artist_id";
      $res = $Con->query($selQry);
      if($res->num_rows > 0){
        while($data = $res->fetch_assoc()){ $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['feedback_content']; ?></td>
            <td>
              <?php echo $data['artist_name']; ?><br/>
              <?php echo $data['artist_email']; ?>
            </td>
          </tr>
        <?php }
      } else {
        echo "<tr><td colspan='3'>No Artist Feedbacks</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include("Footer.php"); ?>
</body>
</html>
