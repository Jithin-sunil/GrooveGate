<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_user WHERE user_id = ".$_SESSION['uid'];
$result = $Con->query($selQry);
$data = $result->fetch_assoc();
$dbpassword = $data['user_password'];

if(isset($_POST['btn_submit'])) {
    $old = $_POST['txt_oldpass'];
    $new = $_POST['txt_newpass'];
    $confirm = $_POST['txt_confirmpass'];

    if($dbpassword == $old) {
        if($old == $new) {
            echo "<script>alert('New password cannot be the same as old password');</script>";
        } else if($new == $confirm) {
            $upQry = "UPDATE tbl_user SET user_password='".$new."' WHERE user_id=".$_SESSION['uid'];
            if($Con->query($upQry)) {
                echo "<script>alert('Password Updated Successfully'); window.location='Changepassword.php';</script>";
            } else {
                echo "<script>alert('Not Updated, try again');</script>";
            }
        } else {
            echo "<script>alert('New Password and Confirm Password do not match');</script>";
        }
    } else {
        echo "<script>alert('Old Password is incorrect');</script>";
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px; padding-bottom:40px;">
<div class="container">

<div class="card mx-auto shadow-sm" style="max-width:600px;">
    <div class="card-header bg-primary text-white text-center">
        <h3>Change Password</h3>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label for="txt_oldpass" class="form-label">Old Password</label>
                <input type="password" name="txt_oldpass" id="txt_oldpass" class="form-control" 
                       required placeholder="Enter Old Password"
                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must contain at least one number, one uppercase, one lowercase letter, and minimum 8 characters" />
            </div>
            <div class="mb-3">
                <label for="txt_newpass" class="form-label">New Password</label>
                <input type="password" name="txt_newpass" id="txt_newpass" class="form-control" 
                       required placeholder="Enter New Password"
                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must contain at least one number, one uppercase, one lowercase letter, and minimum 8 characters" />
            </div>
            <div class="mb-3">
                <label for="txt_confirmpass" class="form-label">Confirm New Password</label>
                <input type="password" name="txt_confirmpass" id="txt_confirmpass" class="form-control" 
                       required placeholder="Confirm New Password"
                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must match the new password" />
            </div>
            <div class="text-center">
                <button type="submit" name="btn_submit" class="btn btn-success w-50">Change Password</button>
            </div>
        </form>
    </div>
</div>

</div>
</section>

<?php include("Footer.php"); ?>
