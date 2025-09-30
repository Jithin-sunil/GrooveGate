<?php
include('Header.php');
include('../Assets/Connection/Connection.php');

// Fetch counts
$userCount   = $Con->query("SELECT COUNT(*) as c FROM tbl_user")->fetch_assoc()['c'];
$artistCount = $Con->query("SELECT COUNT(*) as c FROM tbl_artist")->fetch_assoc()['c'];
$bookingCount = $Con->query("SELECT COUNT(*) as c FROM tbl_booking")->fetch_assoc()['c'];
$totalIncome  = $Con->query("SELECT IFNULL(SUM(booking_amount*0.05),0) as amt 
                             FROM tbl_booking 
                             WHERE booking_status=4")->fetch_assoc()['amt']; // Adjusted status to 4 based on tbl_booking data
?>

<div class="row">
  <!-- Users -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="ti ti-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Artists -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="ti ti-user fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Artists</h6>
          <h4 class="fw-bold mb-0"><?php echo $artistCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Bookings -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="ti ti-calendar fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Bookings</h6>
          <h4 class="fw-bold mb-0"><?php echo $bookingCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Income -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle p-3 me-3">
          <i class="ti ti-currency-rupee fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Income (5%)</h6>
          <h4 class="fw-bold mb-0">₹<?php echo $totalIncome; ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Packages -->
<div class="col-lg-12">
  <div class="card w-100">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Recent Packages</h5>
      <div class="row">
        <?php
        $packages = $Con->query("SELECT p.*, a.artist_name, c.category_name 
                                 FROM tbl_package p 
                                 INNER JOIN tbl_artist a ON p.artist_id=a.artist_id
                                 INNER JOIN tbl_category c ON a.category_id=c.category_id
                                 ORDER BY p.package_id DESC LIMIT 4");
        while($row = $packages->fetch_assoc()) {
        ?>
        <div class="col-sm-6 col-xl-3">
          <div class="card overflow-hidden rounded-2">
            <div class="card-body pt-3 p-4">
              <h6 class="fw-semibold fs-4"><?php echo $row['package_name']; ?></h6>
              <p class="mb-1">Artist: <?php echo $row['artist_name']; ?> (<?php echo $row['category_name']; ?>)</p>
              <p class="mb-1">Details: <?php echo $row['package_details']; ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold fs-4 mb-0">₹<?php echo $row['package_amount']; ?></h6>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Bookings -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Bookings</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Package</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $qry = $Con->query("SELECT b.*, u.user_name, p.package_name 
                                  FROM tbl_booking b
                                  INNER JOIN tbl_user u ON b.user_id=u.user_id 
                                  INNER JOIN tbl_package p ON b.package_id=p.package_id 
                                  ORDER BY b.booking_id DESC LIMIT 5");
              while($r = $qry->fetch_assoc()) {
                $status = ($r['booking_status']==4) ? 'Completed' : 'Pending';
              ?>
              <tr>
                <td><?php echo $r['booking_id']; ?></td>
                <td><?php echo $r['user_name']; ?></td>
                <td><?php echo $r['package_name']; ?></td>
                <td>₹<?php echo $r['booking_amount'] ?: 'N/A'; ?></td>
                <td>
                  <span class="badge bg-<?php echo ($status=='Completed')?'success':'warning'; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Latest Complaints -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Latest Complaints</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>From</th>
                <th>Title</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $complaints = $Con->query("SELECT c.*, u.user_name, a.artist_name 
                                         FROM tbl_complaint c 
                                         LEFT JOIN tbl_user u ON c.user_id=u.user_id 
                                         LEFT JOIN tbl_artist a ON c.artist_id=a.artist_id 
                                         ORDER BY c.complaint_id DESC LIMIT 5");
              while($c = $complaints->fetch_assoc()) {
                $cstatus = ($c['complaint_status']==0) ? "Pending" : "Replied";
                $from = $c['user_name'] ?: ($c['artist_name'] ?: 'Unknown');
              ?>
              <tr>
                <td><?php echo $c['complaint_id']; ?></td>
                <td><?php echo $from; ?></td>
                <td><?php echo $c['complaint_title']; ?></td>
                <td><?php echo $cstatus; ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('Footer.php');
?>