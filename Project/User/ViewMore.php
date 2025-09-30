<?php
include("../Assets/Connection/Connection.php");
session_start();

$artist_id = $_GET['aid'];

// Artist Details
$selArtist = "SELECT a.*, p.place_name, d.district_name 
              FROM tbl_artist a 
              INNER JOIN tbl_place p ON a.place_id = p.place_id
              INNER JOIN tbl_district d ON p.district_id = d.district_id
              WHERE a.artist_id = '".$artist_id."'";
$resArtist = $Con->query($selArtist);
$artist = $resArtist->fetch_assoc();

// Artist Packages
$selPackages = "SELECT * FROM tbl_package WHERE artist_id='".$artist_id."'";
$resPackages = $Con->query($selPackages);

// Artist Gallery
$selGallery = "SELECT * FROM tbl_gallery WHERE artist_id='".$artist_id."' ORDER BY gallery_date DESC";
$resGallery = $Con->query($selGallery);

// Artist Rating
$ratingData = $Con->query("SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE artist_id='".$artist_id."'")->fetch_assoc();
$average_rating = $ratingData['avg_rate'] ?? 0;
$total_review = $ratingData['count_rate'] ?? 0;

include("Header.php");
?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">

<!-- Artist Profile Card -->
<div class="card mb-4 shadow-sm">
    <div class="row g-0">
        <div class="col-md-4 text-center p-3">
            <img src="../Assets/Files/Artist/<?php echo $artist['artist_photo']; ?>" class="img-fluid rounded" style="max-height:250px;">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h3 class="card-title"><?php echo $artist['artist_name']; ?></h3>
                <p><strong>Email:</strong> <?php echo $artist['artist_email']; ?></p>
                <p><strong>Contact:</strong> <?php echo $artist['artist_contact']; ?></p>
                <p><strong>Location:</strong> <?php echo $artist['place_name'].', '.$artist['district_name']; ?></p>
                <p>
                    <?php
                    $full_stars = floor($average_rating);
                    $decimal_part = $average_rating - $full_stars;
                    for ($s = 1; $s <= 5; $s++) {
                        if ($s <= $full_stars) echo '<i class="fas fa-star" style="color:#FC3"></i>';
                        else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>';
                        else echo '<i class="far fa-star" style="color:#999"></i>';
                    }
                    echo ' '.number_format($average_rating,1).' ('.$total_review.' reviews)';
                    ?>
                    <br/>
                    <a href="ViewReview.php?aid=<?php echo $artist['artist_id']?>">View Reviews</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Packages Section -->
<h3 class="mb-3 text-center">Packages</h3>
<div class="row">
    <?php
    if($resPackages->num_rows > 0){
        while($pkg = $resPackages->fetch_assoc()){
            ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $pkg['package_name']; ?></h5>
                        <p class="card-text"><?php echo $pkg['package_details']; ?></p>
                        <p class="card-text"><strong>Amount:</strong> <?php echo $pkg['package_amount']; ?></p>
                        <a href="Booking.php?pid=<?php echo $pkg['package_id']; ?>" class="btn btn-success w-100">Book Now</a>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<div class="col-12"><div class="alert alert-warning text-center">No Packages Available</div></div>';
    }
    ?>
</div>

<!-- Gallery Section -->
<h3 class="mb-3 text-center mt-5">Gallery</h3>
<div class="row">
<?php
if($resGallery->num_rows > 0){
    while($gal = $resGallery->fetch_assoc()){
        $ext = pathinfo($gal['gallery_file'], PATHINFO_EXTENSION);
        ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <?php if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])){ ?>
                    <img src="../Assets/Files/Gallery/<?php echo $gal['gallery_file']; ?>" class="card-img-top" style=" object-fit:contain;">
                <?php } else if(in_array(strtolower($ext), ['mp4','webm','ogg'])){ ?>
                    <video controls class="w-100" style=" object-fit:contain;">
                        <source src="../Assets/Files/Gallery/<?php echo $gal['gallery_file']; ?>" type="video/<?php echo $ext; ?>">
                    </video>
                <?php } ?>
                <div class="card-body">
                    <p class="card-text mb-1"><?php echo $gal['gallery_desc']; ?></p>
                    <small class="text-muted"><?php echo $gal['gallery_date']; ?></small>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="col-12"><div class="alert alert-warning text-center">No Gallery Items Found</div></div>';
}
?>
</div>

</div>
</section>

<?php include("Footer.php"); ?>
