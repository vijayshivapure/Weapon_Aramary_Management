<?php
include "header.php";

if (!isset($_POST['user_id'])) {
  echo "<script>alert('No ID provided!'); window.location.href='user_report.php';</script>";
  exit;
}

$id = (int) $_POST['user_id'];

// ======== Fetch Data from API by ID =========
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://localhost:8080/api/workshop-user/getById',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => json_encode(['id' => (int)$id]),
  CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

if (!isset($data['code']) || (int)$data['code'] !== 200 || empty($data['data'])) {
  echo "<script>alert('Error fetching user details!'); window.location.href='user_report.php';</script>";
  exit;
}

$user = $data['data'];
$serialNo = 1; // frontend-generated serial number
?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Header -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">User Details</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Master Data</li>
                <li class="breadcrumb-item active"><a href="add_user_report.php">User Report</a></li>
                <li class="breadcrumb-item active">View User</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <?php
      if (isset($_SESSION['success_status'])) { ?>
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
          <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✅</strong> <?php echo $_SESSION['success_status']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        </div>
      <?php } elseif (isset($_SESSION['error_status'])) { ?>
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
          <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️</strong> <?php echo $_SESSION['error_status']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        </div>
      <?php }
      unset($_SESSION['success_status']);
      unset($_SESSION['error_status']);
      ?>

      <!-- Card -->
      <div class="card ">
        <div class="card-header d-flex align-items-center bg-primary">
          <h5 class="card-title mb-0 flex-grow-1 text-white">User Information</h5>
          <div>
            <button id="addRow" class="btn btn-info">
              <a href="add_user_report.php" class="nav-link text-white text-white" data-key="t-starter">Report</a>
            </button>
          </div>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped">
            <tbody>
              <tr>
                <th width="30%">Serial No.</th>
                <td><?= $serialNo ?></td>
              </tr>
              <tr>
                <th>Name</th>
                <td><?= htmlspecialchars($user['name']) ?></td>
              </tr>
              <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user['email']) ?></td>
              </tr>

              <tr>
                <th>Mobile Number</th>
                <td><?= htmlspecialchars($user['mobileno']) ?></td>
              </tr>
              <tr>
                <th>Designation</th>
                <td><?= htmlspecialchars($user['designation']) ?></td>
              </tr>


            </tbody>
          </table>


        </div>
      </div>

    </div>
  </div>
</div>


<script>
  // Auto-hide the alert after 3 seconds (3000ms)
  setTimeout(function() {
    var alert = document.getElementById('sessionAlert');
    if (alert) {
      var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }
  }, 3000);
</script>

<?php include "footer.php"; ?>