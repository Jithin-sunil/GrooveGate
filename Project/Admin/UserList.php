<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management</title>
<style>
  .table-container {width: 95%; margin: 20px auto;}
  img {border-radius: 8px;}
</style>
</head>
<body>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3 text-primary">Registered Users</h4>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-info">
      <tr>
        <th>SI NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>District</th>
        <th>Place</th>
        <th>Photo</th>
        <th>Proof</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $selQry = "SELECT * FROM tbl_user u 
                 INNER JOIN tbl_place p ON u.place_id = p.place_id 
                 INNER JOIN tbl_district d ON d.district_id = p.district_id";
      $res = $Con->query($selQry);
      $i = 0;
      if($res->num_rows > 0){
        while ($data = $res->fetch_assoc()) { $i++; ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['user_name']; ?></td>
            <td><?php echo $data['user_email']; ?></td>
            <td><?php echo $data['user_contact']; ?></td>
            <td><?php echo $data['user_address']; ?></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td>
                <img src="../Assets/Files/User/<?php echo $data['user_photo']; ?>" width="100" height="80" />
            </td>
            <td>
                <img src="../Assets/Files/User/<?php echo $data['user_proof']; ?>" width="100" height="80" />
            </td>
          </tr>
        <?php }
      } else {
        echo "<tr><td colspan='9'>No Registered Users</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include("Footer.php"); ?>
</body>
</html>
