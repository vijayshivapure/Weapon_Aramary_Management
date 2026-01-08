<?php
include "header.php";

if (!isset($_GET['id_no'])) {
  echo "<script>alert('No ID provided!'); window.location.href='short_weapon_report.php';</script>";
  exit;
}

$id = base64_decode($_GET['id_no']);

// ======== Fetch Data from API by ID =========
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => $base_url . '/api/shot-weapon/getById',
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
  echo "<script>alert('Error fetching weapon details!'); window.location.href='short_weapon_report.php';</script>";
  exit;
}

$weapon = $data['data'];
$serialNo = 1;
?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Workshop Service Department</h4>

            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Workshop Service Department</li>
                <li class="breadcrumb-item active">Master Data</li>
                <li class="breadcrumb-item active"><a href="add_short_weapon_report.php">Add Shot Weapon</a></li>
                <li class="breadcrumb-item active">Shot Weapon View</li>
              </ol>
            </div>
          </div>
        </div>
      </div>


      

      <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center">
          <h5 class="card-title mb-0 flex-grow-1">User Information</h5>
          <div>
            <button id="addRow" class="btn btn-primary">
              <a href="add_short_weapon_report.php" class="nav-link text-white" data-key="t-starter">Report</a>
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
                <th>Weapon Name</th>
                <td><?= htmlspecialchars($weapon['weaponName']); ?></td>
              </tr>
              <!-- <tr><th>Weapon ID</th><td><?= htmlspecialchars($weapon['weaponId']); ?></td></tr> -->

              <tr>
                <th>Status</th>
                <td><?= htmlspecialchars($weapon['status']); ?></td>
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