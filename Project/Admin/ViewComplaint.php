<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complaint Management</title>
<style>
  .table-container {width: 95%; margin: 20px auto;}
  table img {border-radius: 8px;}
</style>
</head>
<body>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-primary">User Complaints</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-warning">
      <tr>
        <th>SL NO</th>
        <th>Date</th>
        <th>Title</th>
        <th>Complaint</th>
        <th>Username</th>
        <th>Reply</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_complaint c 
                 INNER JOIN tbl_user u ON c.user_id = u.user_id";
      $res = $Con->query($selQry);
      if($res->num_rows>0){
        while ($data = $res->fetch_assoc()) { $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['complaint_date']; ?></td>
            <td><?php echo $data['complaint_title']; ?></td>
            <td><?php echo $data['complaint_content']; ?></td>
            <td><?php echo $data['user_name']; ?></td>
            <td>
              <?php echo ($data['complaint_status'] == 1) ? $data['complaint_reply'] : "Not Replied"; ?>
            </td>
            <td>
              <?php if ($data['complaint_status'] == 1) { echo "Replied"; } 
                    else { ?>
                    <a href="Reply.php?cid=<?php echo $data['complaint_id']; ?>" 
                       class="btn btn-success btn-sm">Reply</a>
              <?php } ?>
            </td>
          </tr>
      <?php }
      } else {
        echo "<tr><td colspan='7'>No User Complaints</td></tr>";
      } ?>
    </tbody>
  </table>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-danger">Artist Complaints</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-danger">
      <tr>
        <th>SL NO</th>
        <th>Date</th>
        <th>Title</th>
        <th>Complaint</th>
        <th>Artist Name</th>
        <th>Reply</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_complaint c 
                 INNER JOIN tbl_artist a ON c.artist_id = a.artist_id";
      $res = $Con->query($selQry);
      if($res->num_rows>0){
        while ($data = $res->fetch_assoc()) { $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['complaint_date']; ?></td>
            <td><?php echo $data['complaint_title']; ?></td>
            <td><?php echo $data['complaint_content']; ?></td>
            <td><?php echo $data['artist_name']; ?></td>
            <td>
              <?php echo ($data['complaint_status'] == 1) ? $data['complaint_reply'] : "Not Replied"; ?>
            </td>
            <td>
              <?php if ($data['complaint_status'] == 1) { echo "Replied"; } 
                    else { ?>
                    <a href="Reply.php?cid=<?php echo $data['complaint_id']; ?>" 
                       class="btn btn-success btn-sm">Reply</a>
              <?php } ?>
            </td>
          </tr>
      <?php }
      } else {
        echo "<tr><td colspan='7'>No Artist Complaints</td></tr>";
      } ?>
    </tbody>
  </table>
</div>

<?php include("Footer.php"); ?>
</body>
</html>
