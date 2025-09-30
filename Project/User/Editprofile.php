<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_user WHERE user_id = ".$_SESSION['uid'];
$result = $Con->query($selQry);
$data = $result->fetch_assoc();

if(isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_mail'];
    $contact = $_POST['txt_contact'];

    $chkArtist = "SELECT * FROM tbl_artist WHERE artist_email='$email' ";
    $resArtist = $Con->query($chkArtist);

    $chkUser = "SELECT * FROM tbl_user WHERE user_email='$email' AND user_id!='".$_SESSION['uid']."'";
    $resUser = $Con->query($chkUser);

    if($resArtist->num_rows > 0 || $resUser->num_rows > 0){
        echo "<script>alert('Email already exists! Please use a different email.');</script>";
    } else {
        $upQry = "UPDATE tbl_user 
                  SET user_name='$name', user_email='$email', user_contact='$contact' 
                  WHERE user_id = '".$_SESSION['uid']."'";
        if($Con->query($upQry)) {
            echo "<script>alert('Profile Updated Successfully'); window.location='Myprofile.php';</script>";
        }
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px; padding-bottom:40px;">
<div class="container">
<div class="card mx-auto shadow-sm" style="max-width:600px;">
    <div class="card-header bg-primary text-white text-center">
        <h3>Edit Profile</h3>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label for="txt_name" class="form-label">Name</label>
                <input type="text" name="txt_name" id="txt_name" class="form-control" 
                       value="<?php echo $data['user_name']?>" 
                       required pattern="^[A-Z][a-zA-Z ]*$" minlength="3" maxlength="50" 
                       title="Name allows only alphabets, spaces and first letter must be capital"/>
            </div>
            <div class="mb-3">
                <label for="txt_mail" class="form-label">Email</label>
                <input type="email" name="txt_mail" id="txt_mail" class="form-control" 
                       value="<?php echo $data['user_email']?>" required placeholder="Email"/>
            </div>
            <div class="mb-3">
                <label for="txt_contact" class="form-label">Contact</label>
                <input type="text" name="txt_contact" id="txt_contact" class="form-control" 
                       value="<?php echo $data['user_contact']?>" required 
                       pattern="[6-9]{1}[0-9]{9}" title="Phone number must start with 6-9 and contain 10 digits"/>
            </div>
            <div class="text-center">
                <button type="submit" name="btn_submit" class="btn btn-success">Update Profile</button>
            </div>
        </form>
    </div>
</div>
</div>
</section>

<?php include("Footer.php"); ?>
