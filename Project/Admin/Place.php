<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if (isset($_POST['btn_submit'])) {
    $district = $_POST['sel_district'];
    $place = trim($_POST['txt_place']);

    $insQry = "INSERT INTO tbl_place (district_id, place_name) VALUES ('" . $district . "','" . $place . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Place Added Successfully!');window.location='Place.php';</script>";
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Place Deleted Successfully!');window.location='Place.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Place Management</title>
<style>
  .form-container, .table-container {
      width: 70%;
      margin: 20px auto;
  }
</style>
</head>
<body>
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3">Manage Place</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label for="sel_district" class="form-label">District</label>
      <select name="sel_district" id="sel_district" class="form-control" required>
        <option value="">--Select--</option>
        <?php
        $selQry = "SELECT * FROM tbl_district ORDER BY district_name ASC";
        $res = $Con->query($selQry);
        while ($data = $res->fetch_assoc()) {
            ?>
            <option value="<?php echo $data['district_id']; ?>"><?php echo $data['district_name']; ?></option>
            <?php
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="txt_place" class="form-label">Place</label>
      <input type="text" name="txt_place" id="txt_place" class="form-control" required
             placeholder="Enter Place Name"
             pattern="^[A-Z]+[a-zA-Z ]*$"
             title="Place must start with a capital letter and contain only alphabets and spaces"
             minlength="2" maxlength="50"/>
    </div>
    <div class="text-center">
      <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-success" value="Submit" />
      <input type="reset" class="btn btn-secondary" value="Reset" />
    </div>
  </form>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3">Place List</h4>
  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>SI NO</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON d.district_id=p.district_id ORDER BY d.district_name ASC, p.place_name ASC";
      $res = $Con->query($selQry);
      if ($res->num_rows > 0) {
          while ($data = $res->fetch_assoc()) {
              $i++;
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['district_name']; ?></td>
                <td><?php echo $data['place_name']; ?></td>
                <td>
                  <a href="Place.php?did=<?php echo $data['place_id']; ?>" 
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Are you sure you want to delete this place?')">
                     <i class="fa fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
              <?php
          }
      } else {
          echo "<tr><td colspan='4'>No Places Found</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>
<?php include('Footer.php'); ?>
</body>
</html>
