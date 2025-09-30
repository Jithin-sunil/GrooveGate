<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_artist WHERE artist_id = ".$_SESSION['arid'];
$result = $Con->query($selQry);
$data = $result->fetch_assoc();

if(isset($_POST['btn_submit']))
{
    $name = $_POST['txt_name'];
    $email = $_POST['txt_mail'];
    $contact = $_POST['txt_contact'];

    $chkArtist = "SELECT * FROM tbl_artist WHERE artist_email='$email' AND artist_id!='".$_SESSION['arid']."'";
    $resArtist = $Con->query($chkArtist);

    $chkUser = "SELECT * FROM tbl_user WHERE user_email='$email'";
    $resUser = $Con->query($chkUser);

    if($resArtist->num_rows > 0 || $resUser->num_rows > 0){
        ?>
        <script>
        alert("Email already exists! Please use a different email.");
        </script>
        <?php
    } else {
        $upQry = "UPDATE tbl_artist 
                  SET artist_name='$name', artist_email='$email', artist_contact='$contact' 
                  WHERE artist_id = '".$_SESSION['arid']."'";
        if($Con->query($upQry))
        {
            ?>
            <script>
            alert("Profile Updated Successfully");
            window.location="Myprofile.php";
            </script>
            <?php
        }
    }
}
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Edit Artist Profile</h2>

    <div class="card mx-auto" style="max-width:600px;">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_name" class="form-label">Name</label>
                    <input type="text" name="txt_name" id="txt_name" 
                           value="<?php echo $data['artist_name']?>" 
                           class="form-control"
                           required 
                           placeholder="Name" 
                           pattern="^[A-Z][a-zA-Z ]*$" 
                           title="Name allows only alphabets, spaces and first letter must be capital" 
                           minlength="3" maxlength="50"/>
                </div>

                <div class="mb-3">
                    <label for="txt_mail" class="form-label">Email</label>
                    <input type="email" name="txt_mail" id="txt_mail" 
                           value="<?php echo $data['artist_email']?>" 
                           class="form-control"
                           required 
                           placeholder="Email"/>
                </div>

                <div class="mb-3">
                    <label for="txt_contact" class="form-label">Contact</label>
                    <input type="text" name="txt_contact" id="txt_contact" 
                           value="<?php echo $data['artist_contact']?>" 
                           class="form-control"
                           required 
                           placeholder="Contact Number" 
                           pattern="[6-9]{1}[0-9]{9}" 
                           title="Phone number must start with 6-9 and contain 10 digits" />
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
</section>

<?php include("Footer.php"); ?>
