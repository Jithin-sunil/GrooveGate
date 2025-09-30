<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_artist WHERE artist_id = ".$_SESSION['arid'];
$result = $Con->query($selQry);
$data = $result->fetch_assoc();
$dbpassword = $data['artist_password'];

if(isset($_POST['btn_submit']))
{
    $old = $_POST['txt_oldpass'];
    $new = $_POST['txt_newpass'];
    $confirm = $_POST['txt_confirmpass'];

    if($dbpassword == $old)
    {
        if($old == $new)
        {
            ?>
            <script>alert("New password cannot be the same as old password");</script>
            <?php
        }
        else if($new == $confirm)
        {
            $upQry = "UPDATE tbl_artist SET artist_password='".$new."' WHERE artist_id=".$_SESSION['arid'];
            if($Con->query($upQry))
            {
                ?>
                <script>
                alert("Password Updated Successfully");
                window.location="Changepassword.php";
                </script>
                <?php
            }
            else
            {
                ?>
                <script>alert("Not Updated, try again");</script>
                <?php
            }
        }
        else
        {
            ?>
            <script>alert("New Password and Confirm Password do not match");</script>
            <?php
        }
    }
    else
    {
        ?>
        <script>alert("Old Password is incorrect");</script>
        <?php
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Change Password</h2>

    <div class="card mx-auto" style="max-width:500px;">
        <div class="card-header text-center bg-warning text-white">
            Update Your Password
        </div>
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_oldpass" class="form-label">Old Password</label>
                    <input type="password" name="txt_oldpass" id="txt_oldpass" 
                           class="form-control" required
                           placeholder="Enter Old Password"
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                           title="Must contain at least one number, one uppercase, one lowercase letter, and minimum 8 characters">
                </div>
                <div class="mb-3">
                    <label for="txt_newpass" class="form-label">New Password</label>
                    <input type="password" name="txt_newpass" id="txt_newpass" 
                           class="form-control" required
                           placeholder="Enter New Password"
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                           title="Must contain at least one number, one uppercase, one lowercase letter, and minimum 8 characters">
                </div>
                <div class="mb-3">
                    <label for="txt_confirmpass" class="form-label">Confirm Password</label>
                    <input type="password" name="txt_confirmpass" id="txt_confirmpass" 
                           class="form-control" required
                           placeholder="Confirm New Password"
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                           title="Must match the new password">
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-success">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
</section>

<?php include("Footer.php"); ?>
