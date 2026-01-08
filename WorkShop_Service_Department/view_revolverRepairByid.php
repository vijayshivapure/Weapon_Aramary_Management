<?php
include "header.php";

// ✅ Check ID from POST (URL hidden)
if (!isset($_POST['revolver_id'])) {
  echo "<script>alert('No ID provided'); window.location.href='revolver_repair_index.php';</script>";
  exit;
}

$encrypted_id = $_POST['revolver_id'];
$id = (int) base64_decode($encrypted_id);

// ================= Fetch Data from API =================
$curl = curl_init();
$postData = json_encode(["id" => $id]);

curl_setopt_array($curl, array(
  CURLOPT_URL => $base_url . '/api/revolver-repair-depart/getById',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => $postData,
  CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

// ✅ Validate API response (same as weapon page)
if (!$data || ($data['code'] ?? 0) != 200 || empty($data['data'])) {
  die("<div class='text-center text-danger mt-5'>Error fetching data from API or no data found!</div>");
}

$revolverData = $data['data'];

// ✅ Frontend Serial Number
$serialNo = 1;
?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Header -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Revolver Repair</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Master Data</li>
                <li class="breadcrumb-item active">
                  <a href="revolver_repair_index.php">Revolver Repair Report</a>
                </li>
                <li class="breadcrumb-item active">View</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Card -->
      <div class="card">
        <div class="card-header d-flex align-items-center bg-primary">
          <h5 class="card-title mb-0 flex-grow-1 text-white">
            Revolver Repair Information
          </h5>
          <div>
            <button class="btn btn-info">
              <a href="revolver_repair_index.php" class="nav-link text-white">
                Report
              </a>
            </button>
          </div>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped">
            <tbody>
              <tr>
                <th width="30%">Sr No.</th>
                <td><?= $serialNo ?></td>
              </tr>
              <tr>
                <th>Revolver Repair Name</th>
                <td><?= htmlspecialchars($revolverData['revolverRepairName'] ?? 'N/A') ?></td>
              </tr>
              <tr>
                <th>Status</th>
                <td><?= htmlspecialchars($revolverData['status'] ?? 'N/A') ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>