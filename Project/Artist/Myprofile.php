<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_artist a 
           INNER JOIN tbl_place p ON a.place_id = p.place_id 
           INNER JOIN tbl_district d ON p.district_id = d.district_id 
           WHERE artist_id = '".$_SESSION['arid']."'";

$result = $Con->query($selQry);
$data = $result->fetch_assoc();
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Artist Profile</h2>
    
    <div class="card mx-auto" style="max-width:600px;">
        <div class="card-body text-center">
            <img src="../Assets/Files/Artist/<?php echo $data['artist_photo']; ?>" 
                 class="rounded-circle mb-3" 
                 width="120" height="120" alt="Artist Photo">
            
            <table class="table table-borderless text-start">
                <tr>
                    <th>Name</th>
                    <td><?php echo $data['artist_name']; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo $data['artist_email']; ?></td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td><?php echo $data['artist_contact']; ?></td>
                </tr>
                <tr>
                    <th>District</th>
                    <td><?php echo $data['district_name']; ?></td>
                </tr>
                <tr>
                    <th>Place</th>
                    <td><?php echo $data['place_name']; ?></td>
                </tr>
            </table>

            <div class="mt-3">
                <a href="Editprofile.php" class="btn btn-primary me-2">Edit Profile</a>
                <a href="Changepassword.php" class="btn btn-warning">Change Password</a>
            </div>
        </div>
    </div>
</div>
</section>

<?php include("Footer.php"); ?>
