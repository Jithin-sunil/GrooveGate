<?php
include("../Assets/Connection/Connection.php");
session_start();

$selQry = "SELECT * FROM tbl_user u 
           INNER JOIN tbl_place p ON p.place_id = u.place_id 
           INNER JOIN tbl_district d ON d.district_id = p.district_id 
           WHERE user_id = '".$_SESSION['uid']."'";
$result = $Con->query($selQry);
$data = $result->fetch_assoc();
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">User Profile</h2>
    
    <div class="card mx-auto" style="max-width:600px;">
        <div class="card-body text-center">
            <img src="../Assets/Files/User/<?php echo $data['user_photo']; ?>" 
                 class="rounded-circle mb-3" 
                 width="120" height="120" alt="User Photo">
            
            <table class="table table-borderless text-start">
                <tr>
                    <th>Name</th>
                    <td><?php echo $data['user_name']; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo $data['user_email']; ?></td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td><?php echo $data['user_contact']; ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?php echo $data['user_address']; ?></td>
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
