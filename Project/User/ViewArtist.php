<?php
include("../Assets/Connection/Connection.php");
session_start();

$categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';
$districtFilter = isset($_GET['district']) ? $_GET['district'] : '';
$placeFilter    = isset($_GET['place']) ? $_GET['place'] : '';

$where = " WHERE 1=1 ";

if($categoryFilter != ''){ $where .= " AND a.category_id = '$categoryFilter' "; }
if($districtFilter != ''){ $where .= " AND d.district_id = '$districtFilter' "; }
if($placeFilter != ''){ $where .= " AND p.place_id = '$placeFilter' "; }

$selQry = "SELECT *
           FROM tbl_artist a
           INNER JOIN tbl_category c ON a.category_id = c.category_id
           INNER JOIN tbl_place p ON a.place_id = p.place_id
           INNER JOIN tbl_district d ON p.district_id = d.district_id
           $where";
$result = $Con->query($selQry);

$categories = $Con->query("SELECT * FROM tbl_category");
$districts  = $Con->query("SELECT * FROM tbl_district");

include("Header.php"); 
?>

<section class="spad" style="padding-top:100px;padding-bottom:40px;">
<div class="container">
<h2 class="text-center mb-4">View Artists</h2>

<!-- Filter Form -->
<form method="get" action="" class="mb-4 text-center">
    <select name="category" class="form-select d-inline-block w-auto me-2">
        <option value="">--All Categories--</option>
        <?php while($cat = $categories->fetch_assoc()){ ?>
            <option value="<?php echo $cat['category_id']; ?>" <?php if($categoryFilter==$cat['category_id']) echo 'selected'; ?>>
                <?php echo $cat['category_name']; ?>
            </option>
        <?php } ?>
    </select>

    <select name="district" id="district" onchange="getPlaces(this.value)" class="form-select d-inline-block w-auto me-2">
        <option value="">--All Districts--</option>
        <?php while($dist = $districts->fetch_assoc()){ ?>
            <option value="<?php echo $dist['district_id']; ?>" <?php if($districtFilter==$dist['district_id']) echo 'selected'; ?>>
                <?php echo $dist['district_name']; ?>
            </option>
        <?php } ?>
    </select>

    <select name="place" id="place" class="form-select d-inline-block w-auto me-2">
        <option value="">--All Places--</option>
        <?php
        if($districtFilter != ''){
            $places = $Con->query("SELECT * FROM tbl_place WHERE district_id='$districtFilter'");
            while($pl = $places->fetch_assoc()){
                $selected = ($placeFilter==$pl['place_id']) ? 'selected' : '';
                echo "<option value='".$pl['place_id']."' $selected>".$pl['place_name']."</option>";
            }
        }
        ?>
    </select>

    <button type="submit" class="btn btn-primary me-2">Filter</button>
    <button type="button" class="btn btn-secondary" onclick="window.location='ViewArtist.php'">Reset</button>
</form>

<!-- Artist Cards -->
<div class="row">
    <?php
    if($result->num_rows > 0){
        while($artist = $result->fetch_assoc()){
            // Calculate rating
            $average_rating = 0; $total_review = 0;
            $query = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate 
                      FROM tbl_rating WHERE artist_id = '" . $artist["artist_id"] . "'";
            $resultS = $Con->query($query)->fetch_assoc();
            if($resultS['count_rate']>0){
                $average_rating = $resultS['avg_rate'];
                $total_review = $resultS['count_rate'];
            }
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
    ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="../Assets/Files/Artist/<?php echo $artist['artist_photo']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h5 class="card-title"><?php echo $artist['artist_name']; ?></h5>
                <p class="card-text mb-1"><strong>Email:</strong> <?php echo $artist['artist_email']; ?></p>
                <p class="card-text mb-1"><strong>Contact:</strong> <?php echo $artist['artist_contact']; ?></p>
                <p class="card-text mb-1"><strong>Category:</strong> <?php echo $artist['category_name']; ?></p>
                <p class="card-text mb-1"><strong>Location:</strong> <?php echo $artist['place_name'] . ', ' . $artist['district_name']; ?></p>
                <p class="card-text mb-2">
                    <?php
                    for ($s = 1; $s <= 5; $s++) {
                        if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3"></i>'; }
                        else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>'; }
                        else { echo '<i class="far fa-star" style="color:#999"></i>'; }
                    }
                    ?>
                    <br><small><?php echo number_format($average_rating,1).' ('.$total_review.' reviews)'; ?></small>
                </p>
                <a href="ViewMore.php?aid=<?php echo $artist['artist_id']?>" class="btn btn-sm btn-primary w-100">View More</a>
                <a href="ViewReview.php?aid=<?php echo $artist['artist_id']?>" class="btn btn-sm btn-secondary w-100 mt-1">View Reviews</a>
            </div>
        </div>
    </div>
    <?php
        }
    } else {
        echo '<div class="col-12"><div class="alert alert-warning text-center">No Artists Found</div></div>';
    }
    ?>
</div>

</div>
</section>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlaces(did){
    $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success: function(html){
            $("#place").html(html);
        }
    });
}
</script>

<?php include("Footer.php"); ?>
