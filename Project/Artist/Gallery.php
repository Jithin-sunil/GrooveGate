<?php
include("../Assets/Connection/Connection.php");
session_start();

$artist_id = $_SESSION['arid'];

if(isset($_POST['btn_upload'])){
    $description = $_POST['txt_description'];
    $file_name   = $_FILES['file_upload']['name'];
    $tmp_name    = $_FILES['file_upload']['tmp_name'];
    $ext         = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    $allowed_ext = array('jpg','jpeg','png','gif','mp4','mov','avi','webm');
    
    if(in_array($ext, $allowed_ext)){
        $new_file_name = time().'_'.$file_name;
        move_uploaded_file($tmp_name,"../Assets/Files/Gallery/".$new_file_name);
        
        $insQry = "INSERT INTO tbl_gallery (artist_id, gallery_file, gallery_desc, gallery_date) 
                   VALUES ('$artist_id', '$new_file_name', '$description', CURDATE())";
        $Con->query($insQry);
    }
}

if(isset($_GET['delid'])){
    $delid = $_GET['delid'];
    $fileQry = $Con->query("SELECT gallery_file FROM tbl_gallery WHERE gallery_id='$delid' AND artist_id='$artist_id'");
    if($fileQry->num_rows > 0){
        $fileData = $fileQry->fetch_assoc();
        if(file_exists("../Assets/Files/Gallery/".$fileData['gallery_file'])){
            unlink("../Assets/Files/Gallery/".$fileData['gallery_file']);
        }
        $Con->query("DELETE FROM tbl_gallery WHERE gallery_id='$delid' AND artist_id='$artist_id'");
    }
}

$selQry = "SELECT * FROM tbl_gallery WHERE artist_id='$artist_id' ORDER BY gallery_date DESC";
$result = $Con->query($selQry);
?>

<?php include("Header.php"); ?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
    <h2 class="text-center mb-4">Artist Gallery</h2>

    <div class="card mx-auto mb-4" style="max-width:700px;">
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="txt_description" class="form-label">Description</label>
                    <textarea class="form-control" name="txt_description" id="txt_description" rows="3" placeholder="Enter description"></textarea>
                </div>
                <div class="mb-3">
                    <label for="file_upload" class="form-label">Upload File</label>
                    <input type="file" class="form-control" name="file_upload" id="file_upload" required />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_upload" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <h2 class="text-center mb-3">My Gallery</h2>
    <div class="row">
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $file_path = "../Assets/Files/Gallery/".$row['gallery_file'];
                $ext = strtolower(pathinfo($row['gallery_file'], PATHINFO_EXTENSION));
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php 
                        if(in_array($ext, array('jpg','jpeg','png','gif'))){
                            echo "<img src='$file_path' class='card-img-top' style=' object-fit:contain;' />";
                        } elseif(in_array($ext, array('mp4','mov','avi','webm'))){
                            echo "<video class='card-img-top' height='200' controls>
                                    <source src='$file_path' type='video/$ext'>
                                  </video>";
                        }
                        ?>
                        <div class="card-body">
                            <p class="card-text"><?php echo $row['gallery_desc']; ?></p>
                            <p class="card-text"><small class="text-muted"><?php echo $row['gallery_date']; ?></small></p>
                            <a href="Gallery.php?delid=<?php echo $row['gallery_id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="col-12"><div class="alert alert-info text-center">No Gallery Items Found</div></div>';
        }
        ?>
    </div>
</div>
</section>

<?php include("Footer.php"); ?>
