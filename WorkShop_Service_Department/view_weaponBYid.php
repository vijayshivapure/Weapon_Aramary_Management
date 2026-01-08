<?php
include "header.php";

if (!isset($_POST['weapon_id'])) {
  echo "<script>alert('No ID provided'); window.location.href='weapon_report.php';</script>";
  exit;
}

$id = (int) $_POST['weapon_id'];

// --- Fetch Data from API ---
$curl = curl_init();
$postData = json_encode(["id" => (int)$id]);

curl_setopt_array($curl, array(
  CURLOPT_URL => $base_url . '/api/workshop/getById',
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

// Validate response
if (!$data || $data['code'] != 200 || empty($data['data'])) {
  die("<div class='text-center text-danger mt-5'>Error fetching data from API or no data found!</div>");
}

$weaponData = $data['data'];

// Dynamically generate Serial No (frontend)
$serialNo = 1;
?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">


      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Workshop Weapon List</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Masterdata</li>
                <li class="breadcrumb-item active"> <a href="add_weapon_index.php"> Add Weapon Name</a></li>
                <li class="breadcrumb-item active">Workshop Weapon List</li>

              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="card ">
        <div class="card-header d-flex align-items-center bg-primary">
          <h5 class="card-title mb-0 flex-grow-1 text-white">Weapon Report</h5>
          <div>
            <button id="addRow" class="btn btn-info text-white">
              <a href="add_weapon_index.php" class="nav-link text-white" data-key="t-starter">Report</a>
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
                <th>Weapon Name</th>
                <td><?= htmlspecialchars($weaponData['weaponName'] ?? 'N/A') ?></td>
              </tr>
              <tr>
                <th>Weapon Type</th>
                <td><?= htmlspecialchars($weaponData['weaponType'] ?? 'N/A') ?></td>
              </tr>
              <tr>
                <th>Spare Part Name</th>
                <td>
                  <?php
                  if (!empty($weaponData['spareParts']) && is_array($weaponData['spareParts'])) {
                    $names = array_map(function ($sp) {
                      return htmlspecialchars($sp['sparePartName'] ?? '');
                    }, $weaponData['spareParts']);
                    echo implode(', ', $names);
                  } else {
                    echo 'N/A';
                  }
                  ?>
                </td>
              </tr>
              <tr>
              <tr>
                <th>Status</th>
                <td><?= htmlspecialchars($weaponData['status'] ?? 'N/A') ?></td>
              </tr>
            </tbody>
          </table>


        </div>
      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>