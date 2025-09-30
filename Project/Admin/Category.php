<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if(isset($_POST['btn_submit'])){
    $category = trim($_POST['txt_category']);
    $chkQry = "SELECT * FROM tbl_category WHERE category_name='".$category."'";
    $chkRes = $Con->query($chkQry);

    if($chkRes->num_rows > 0){
        echo "<script>alert('Category already exists!');window.location='Category.php';</script>";
    } else {
        $insQry = "INSERT INTO tbl_category (category_name) VALUES ('".$category."')";
        if($Con->query($insQry)){
            echo "<script>alert('Category Added Successfully!');window.location='Category.php';</script>";
        }
    }
}

if(isset($_GET['did'])){
    $delQry = "DELETE FROM tbl_category WHERE category_id='".$_GET['did']."'";
    if($Con->query($delQry)){
        echo "<script>alert('Category Deleted Successfully!');window.location='Category.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Category Management</title>
<style>
  .form-container, .table-container {
      width: 70%;
      margin: 20px auto;
  }
</style>
</head>
<body>
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3">Manage Category</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label for="txt_category" class="form-label">Category</label>
      <input type="text" name="txt_category" id="txt_category" class="form-control" required
             placeholder="Enter Category Name"
             pattern="^[A-Z]+[a-zA-Z ]*$"
             title="Category must start with a capital letter and contain only alphabets and spaces"
             minlength="2" maxlength="50"/>
    </div>
    <div class="text-center">
      <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-success" value="Submit" />
      <input type="reset" class="btn btn-secondary" value="Reset" />
    </div>
  </form>
</div>

<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3">Category List</h4>
  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>SI NO</th>
        <th>Category Name</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i=0;
      $selQry = "SELECT * FROM tbl_category ORDER BY category_name ASC";
      $res = $Con->query($selQry);
      if($res->num_rows > 0){
          while($data = $res->fetch_assoc()){
              $i++;
              ?>
              <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $data['category_name'] ?></td>
                <td>
                  <a href="Category.php?did=<?php echo $data['category_id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('Are you sure you want to delete this category?')">
                     <i class="fa fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
              <?php
          }
      } else {
          ?>
          <tr><td colspan="3">No Categories Found</td></tr>
          <?php
      }
      ?>
    </tbody>
  </table>
</div>
<?php include('Footer.php'); ?>
</body>
</html>
