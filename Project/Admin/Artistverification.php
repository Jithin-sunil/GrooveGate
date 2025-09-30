<?php 
include("../Assets/Connection/Connection.php"); 
include("Header.php");

if (isset($_GET['aid'])) {
    $artistId = $_GET['aid'];
    $upQry = "UPDATE tbl_artist SET artist_status = 1 WHERE artist_id = '$artistId'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Artist Accepted Successfully!');window.location='Artistverification.php';</script>";
    }
}

if (isset($_GET['rid'])) {
    $artistId = $_GET['rid'];
    $upQry = "UPDATE tbl_artist SET artist_status = 2 WHERE artist_id = '$artistId'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Artist Rejected Successfully!');window.location='Artistverification.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Artist Verification</title>
<style>
  .table-container {width: 95%; margin: 20px auto;}
  img {border-radius: 8px;}
</style>
</head>
<body>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-primary">Pending Artists</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-warning">
      <tr>
        <th>SI NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Photo</th>
        <th>License</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_artist a 
                 INNER JOIN tbl_place p ON a.place_id = p.place_id 
                 INNER JOIN tbl_district d ON d.district_id = p.district_id 
                 WHERE a.artist_status = 0";
      $res = $Con->query($selQry);
      if($res->num_rows>0){
        while ($data = $res->fetch_assoc()) { $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['artist_name']; ?></td>
            <td><?php echo $data['artist_email']; ?></td>
            <td><?php echo $data['artist_contact']; ?></td>
            <td><img src="../Assets/Files/Artist/<?php echo $data['artist_photo']; ?>" width="80" height="80"></td>
            <td><img src="../Assets/Files/Artist/<?php echo $data['artist_license']; ?>" width="80" height="80"></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td>
              <a href="Artistverification.php?aid=<?php echo $data['artist_id']; ?>" 
                 class="btn btn-success btn-sm" onclick="return confirm('Accept this artist?')">Accept</a>
              <a href="Artistverification.php?rid=<?php echo $data['artist_id']; ?>" 
                 class="btn btn-danger btn-sm" onclick="return confirm('Reject this artist?')">Reject</a>
            </td>
          </tr>
        <?php }
      } else {
        echo "<tr><td colspan='9'>No Pending Artists</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-success">Accepted Artists</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-success">
      <tr>
        <th>SI NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Photo</th>
        <th>License</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_artist a 
                 INNER JOIN tbl_place p ON a.place_id = p.place_id 
                 INNER JOIN tbl_district d ON d.district_id = p.district_id 
                 WHERE a.artist_status = 1";
      $res = $Con->query($selQry);
      if($res->num_rows>0){
        while ($data = $res->fetch_assoc()) { $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['artist_name']; ?></td>
            <td><?php echo $data['artist_email']; ?></td>
            <td><?php echo $data['artist_contact']; ?></td>
            <td><img src="../Assets/Files/Artist/<?php echo $data['artist_photo']; ?>" width="80" height="80"></td>
            <td><img src="../Assets/Files/Artist/<?php echo $data['artist_license']; ?>" width="80" height="80"></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td>
              <a href="Artistverification.php?rid=<?php echo $data['artist_id']; ?>" 
                 class="btn btn-danger btn-sm" onclick="return confirm('Reject this artist?')">Reject</a>
            </td>
          </tr>
        <?php }
      } else {
        echo "<tr><td colspan='9'>No Accepted Artists</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-danger">Rejected Artists</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-danger">
      <tr>
        <th>SI NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Photo</th>
        <th>License</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_artist a 
                 INNER JOIN tbl_place p ON a.place_id = p.place_id 
                 INNER JOIN tbl_district d ON d.district_id = p.district_id 
                 WHERE a.artist_status = 2";
      $res = $Con->query($selQry);
      if($res->num_rows>0){
        while ($data = $res->fetch_assoc()) { $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['artist_name']; ?></td>
            <td><?php echo $data['artist_email']; ?></td>
            <td><?php echo $data['artist_contact']; ?></td>
            <td><img src="../Assets/Files/Artist/<?php echo $data['artist_photo']; ?>" width="80" height="80"></td>
            <td><img src="../Assets/Files/Artist/<?php echo $data['artist_license']; ?>" width="80" height="80"></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td>
              <a href="Artistverification.php?aid=<?php echo $data['artist_id']; ?>" 
                 class="btn btn-success btn-sm" onclick="return confirm('Accept this artist again?')">Accept</a>
            </td>
          </tr>
        <?php }
      } else {
        echo "<tr><td colspan='9'>No Rejected Artists</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include("Footer.php"); ?>
</body>
</html>
