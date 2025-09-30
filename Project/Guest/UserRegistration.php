<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_submit"])) {
    $username    = $_POST["txt_name"];
    $usercontact = $_POST["txt_contact"];
    $useremail   = $_POST["txt_email"];
    $userpassword = $_POST["txt_password"];
    $useraddress = $_POST["txt_address"];
    $place       = $_POST['sel_place'];

    // Check duplicate email
    $chkUser = $Con->query("SELECT * FROM tbl_user WHERE user_email='$useremail'");
    $chkArtist = $Con->query("SELECT * FROM tbl_artist WHERE artist_email='$useremail'");

    if ($chkUser->num_rows > 0 || $chkArtist->num_rows > 0) {
        ?>
        <script>
            alert("Email already exists! Please use another email.");
        </script>
        <?php
    } else {
        $userphoto = $_FILES["file_photo"]['name'];
        $photopath = $_FILES["file_photo"]['tmp_name'];
        move_uploaded_file($photopath, "../Assets/Files/User/" . $userphoto);

        $userproof = $_FILES["file_proof"]['name'];
        $proofpath = $_FILES["file_proof"]['tmp_name'];
        move_uploaded_file($proofpath, "../Assets/Files/User/" . $userproof);

        $insQry = "INSERT INTO tbl_user (user_name, user_email, user_contact, user_address, user_photo, user_proof, user_password, place_id) 
                   VALUES ('$username', '$useremail', '$usercontact', '$useraddress', '$userphoto', '$userproof', '$userpassword', '$place')";

        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("User Registered Successfully!");
                window.location = "Login.php";
            </script>
            <?php
        }
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>User Registration</title>
<link rel="stylesheet" href="../Assets/Templates/Main/css/bootstrap.min.css" />
<link rel="stylesheet" href="../Assets/Templates/Main/css/font-awesome.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="../Assets/JQ/jQuery.js"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<style>
    body { background: #0e0826; color: #fff; font-family: 'Rajdhani', sans-serif; }
    .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .auth-card { width: 100%; max-width: 1100px; background: #160f3d; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.35); }
    .auth-grid { display: grid; grid-template-columns: 1fr 1fr; }
    .auth-visual { background: radial-gradient(1200px 500px at -10% 10%, #5b22ff33, transparent), url('../Assets/Templates/Main/img/hero-bg.png') center/cover no-repeat; padding: 32px; position: relative; }
    .auth-visual .brand { position: absolute; bottom: 24px; left: 24px; display: flex; gap: 12px; align-items: center; }
    .auth-visual .brand img { height: 36px; }
    .auth-form { padding: 40px 36px; }
    .auth-form h2 { font-weight: 700; margin-bottom: 6px; }
    .auth-form p.caption { color: #c9c6e2; margin-bottom: 24px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 14px; }
    label { display: block; font-weight: 600; margin-bottom: 6px; }
    input[type="text"], input[type="tel"], input[type="email"], input[type="password"], select, textarea, input[type="file"] { width: 100%; background: #1f1650; border: 1px solid #2d2370; color: #fff; padding: 12px 14px; border-radius: 8px; outline: none; }
    textarea { min-height: 80px; resize: vertical; }
    input[type="file"] { padding: 10px; }
    .actions { display: flex; gap: 12px; margin-top: 8px; }
    .btn-primary { background: #5b22ff; border: none; color: #fff; padding: 12px 18px; border-radius: 10px; font-weight: 700; letter-spacing: .3px; cursor: pointer; }
    .btn-secondary { background: transparent; border: 1px solid #5b22ff; color: #fff; padding: 12px 18px; border-radius: 10px; font-weight: 700; letter-spacing: .3px; cursor: pointer; }
    .helper { color: #a8a4c6; font-size: 13px; margin-top: 8px; }
    @media (max-width: 992px) { .auth-grid { grid-template-columns: 1fr; } .auth-visual { min-height: 280px; } }
</style>
<script>
function getPlace(did) {
    $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success:function(html){
            $("#sel_place").html(html);
        }
    });
}
</script>
</head>

<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-grid">
            <div class="auth-visual">
                <!-- <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_5ngs2ksb.json" background="transparent" speed="1" style="width: 100%; height: 100%; max-height: 420px;" loop autoplay></lottie-player> -->
                <div class="brand">
                    <img src="../Assets/Templates/Main/img/logo.png" alt="GrooveGate" />
                    <span style="font-size:20px;font-weight:700;">GrooveGate</span>
                </div>
            </div>
            <div class="auth-form">
                <h2>Create your account</h2>
                <p class="caption">Book DJs, singers, and artists in minutes.</p>

                <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="txt_name">Full Name</label>
                            <input type="text" name="txt_name" id="txt_name" required placeholder="Enter Full Name" pattern="^[A-Z][a-zA-Z ]*$" title="Name allows only alphabets and spaces, first letter must be capital" minlength="3" maxlength="50" />
                        </div>
                        <div class="form-group">
                            <label for="txt_contact">Contact</label>
                            <input type="tel" name="txt_contact" id="txt_contact" required placeholder="Enter Contact Number" pattern="[6-9]{1}[0-9]{9}" title="Phone number must start with 6-9 and contain 10 digits" />
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="txt_email">Email</label>
                            <input type="email" name="txt_email" id="txt_email" required placeholder="Enter Email" />
                        </div>
                        <div class="form-group">
                            <label for="txt_password">Password</label>
                            <input type="password" name="txt_password" id="txt_password" required placeholder="Create a strong password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters" />
                        </div>
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label for="txt_address">Address</label>
                        <textarea name="txt_address" id="txt_address" required placeholder="Enter Address" minlength="10" maxlength="250"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="file_photo">Photo</label>
                            <input type="file" name="file_photo" id="file_photo" required accept="image/*" />
                        </div>
                        <div class="form-group">
                            <label for="file_proof">ID/Proof</label>
                            <input type="file" name="file_proof" id="file_proof" required />
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sel_district">District</label>
                            <select name="sel_district" id="sel_district" required onchange="getPlace(this.value)">
                                <option value="">--Select District--</option>
                                <?php
                                $selQry = "SELECT * FROM tbl_district";
                                $res = $Con->query($selQry);
                                while ($data = $res->fetch_assoc()) {
                                    echo "<option value='".$data['district_id']."'>".$data['district_name']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="sel_place">Place</label>
                            <select name="sel_place" id="sel_place" required>
                                <option value="">--Select Place--</option>
                            </select>
                        </div>
                    </div>

                    <div class="actions">
                        <input type="submit" class="btn-primary" name="btn_submit" value="Create account" />
                        <input type="reset" class="btn-secondary" value="Reset" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
