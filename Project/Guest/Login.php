<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {

    $email = $_POST['txt_email'];
    $pass = $_POST['txt_password'];

    $selUser = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $pass . "'";
    $resUser = $Con->query($selUser);

    $selAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $pass . "'";
    $resAdmin = $Con->query($selAdmin);

    $selArtist = "SELECT * FROM tbl_artist WHERE artist_email='" . $email . "' AND artist_password='" . $pass . "'";
    $resArtist = $Con->query($selArtist);

    if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser["user_id"];
        $_SESSION['uname'] = $dataUser["user_name"];
        header("location:../User/HomePage.php");
    } 
    else if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        header("location:../Admin/HomePage.php");
    } 
    else if ($dataArtist = $resArtist->fetch_assoc()) {
        if ($dataArtist['artist_status'] == 1) {
            $_SESSION['arid'] = $dataArtist['artist_id'];
            $_SESSION['arname'] = $dataArtist['artist_name'];
            header("location:../Artist/HomePage.php");
        } 
        else if ($dataArtist['artist_status'] == 0) {
            ?>
            <script>
                alert("Your registration is pending. Please wait for admin verification.");
            </script>
            <?php
        } 
        else if ($dataArtist['artist_status'] == 2) {
            ?>
            <script>
                alert("Your registration has been rejected. Contact support for details.");
            </script>
            <?php
        }
    } 
    else {
        ?>
        <script>
            alert("Invalid email or password");
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login</title>
<link rel="stylesheet" href="../Assets/Templates/Main/css/bootstrap.min.css" />
<link rel="stylesheet" href="../Assets/Templates/Main/css/font-awesome.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<style>
    body { background: #0e0826; color: #fff; font-family: 'Rajdhani', sans-serif; }
    .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .auth-card { width: 100%; max-width: 980px; background: #160f3d; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.35); }
    .auth-grid { display: grid; grid-template-columns: 1fr 1fr; }
    .auth-visual { background: radial-gradient(1200px 500px at -10% 10%, #5b22ff33, transparent), url('../Assets/Templates/Main/img/hero-bg.png') center/cover no-repeat; padding: 32px; position: relative; display:flex; align-items:center; justify-content:center; }
    .auth-visual .brand { position: absolute; bottom: 24px; left: 24px; display: flex; gap: 12px; align-items: center; }
    .auth-visual .brand img { height: 36px; }
    .auth-form { padding: 48px 40px; display:flex; align-items:center; }
    .auth-form-inner { width:100%; }
    h2 { font-weight: 700; margin-bottom: 6px; }
    p.caption { color: #c9c6e2; margin-bottom: 24px; }
    .form-group { margin-bottom: 14px; }
    label { display:block; font-weight:600; margin-bottom:6px; }
    input[type="text"], input[type="email"], input[type="password"] { width: 100%; background: #1f1650; border: 1px solid #2d2370; color: #fff; padding: 12px 14px; border-radius: 8px; outline: none; }
    .actions { display:flex; align-items:center; justify-content:space-between; margin-top: 10px; }
    .btn-primary { background:#5b22ff; border:none; color:#fff; padding:12px 18px; border-radius:10px; font-weight:700; letter-spacing:.3px; cursor:pointer; }
    .helper { color:#a8a4c6; font-size:13px; margin-top:8px; }
    .links { margin-top:12px; display:flex; gap:10px; color:#c9c6e2; font-size:14px; }
    a.inline { color:#b7a6ff; text-decoration:none; }
    a.inline:hover { text-decoration:underline; }
    @media (max-width: 992px) { .auth-grid { grid-template-columns: 1fr; } .auth-visual { min-height: 260px; } .actions { flex-direction: column; align-items: stretch; gap:10px; } }
</style>
</head>

<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-grid">
            <div class="auth-visual">
                <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_5azwoxb2.json" background="transparent" speed="1" style="width: 100%; height: 100%; max-height: 360px;" loop autoplay></lottie-player>
                <div class="brand">
                    <img src="../Assets/Templates/Main/img/logo.png" alt="GrooveGate" />
                    <span style="font-size:20px;font-weight:700;">GrooveGate</span>
                </div>
            </div>
            <div class="auth-form">
                <div class="auth-form-inner">
                    <h2>Welcome back</h2>
                    <p class="caption">Sign in to continue booking or managing your gigs.</p>
                    <form id="form1" name="form1" method="post" action="">
                        <div class="form-group">
                            <label for="txt_email">Email</label>
                            <input type="email" name="txt_email" id="txt_email" required placeholder="Enter your email" />
                        </div>
                        <div class="form-group">
                            <label for="txt_password">Password</label>
                            <input type="password" name="txt_password" id="txt_password" required placeholder="Enter your password" />
                        </div>
                        <div class="actions">
                            <button type="submit" name="btn_submit" class="btn-primary">Sign in</button>
                            <span class="helper">New here? <a class="inline" href="UserRegistration.php">Create an account</a> or <a class="inline" href="ArtistRegistration.php">Join as an artist</a>.</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
