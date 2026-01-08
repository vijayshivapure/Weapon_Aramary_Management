<?php
include "header.php";

// ================== Fetch Data by ID via API ==================

// Get ID from POST
$id = isset($_POST['inward_id']) ? intval($_POST['inward_id']) : 0;
$records = [];

if ($id > 0) {
  $curl = curl_init();
  curl_setopt_array($curl, [
    CURLOPT_URL => $base_url . '/api/warehouse/inventory/inward/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]), // ⚡ API expects "id"
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
  ]);

  $response = curl_exec($curl);
  curl_close($curl);

  $data = json_decode($response, true);

  if ($data && isset($data['status']) && $data['status'] === 'success' && !empty($data['data'])) {
    $records[] = $data['data']; // Store single record in array
  } else {
    echo "<script>alert('No Inward record found!'); window.location.href='inward_list.php';</script>";
    exit;
  }
} else {
  echo "<script>alert('Invalid record selected!'); window.location.href='inward_list.php';</script>";
  exit;
}

$serialNo = 1;
?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Header -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Inward Details</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Inventory Management</li>
                <li class="breadcrumb-item"><a href="inventary_inward_mainwarehouse_report.php">Inward</a></li>
                <li class="breadcrumb-item active">Inward View</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Card -->
      <div class="card">
        <div class="card-header d-flex align-items-center bg-primary">
          <h5 class="card-title mb-0 flex-grow-1 text-white">Inward Information</h5>
          <a href="inventary_inward_mainwarehouse_report.php" class="btn btn-info text-white">Back to Report</a>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-striped">
            <tbody>
              <?php foreach ($records as $record): ?>

                <tr>
                  <th width="50%">Sr No.</th>
                  <td><?= $serialNo++; ?></td>
                </tr>
                <tr>
                  <th>Weapon ID</th>
                  <td><?= $record['weaponId'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Weapon Name</th>
                  <td><?= $record['weaponName'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Weapon Type</th>
                  <td><?= $record['weaponType'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Received By</th>
                  <td><?= $record['receivedBy'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Total Quantity</th>
                  <td><?= $record['totalQuantity'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Received Quantity</th>
                  <td><?= $record['receivedQuantity'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Balance Quantity</th>
                  <td><?= $record['balanceQuantity'] ?? 'N/A'; ?></td>
                </tr>

                <tr>
                  <th>Reference No</th>
                  <td><?= $record['referenceNo'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Kit Committee No</th>
                  <td><?= $record['kitCommiteeNo'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Expiry Date</th>
                  <td><?= $record['expiryDate'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Received By</th>
                  <td><?= $record['receivedBy'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                  <th>Remark</th>
                  <td><?= $record['remark'] ?? 'N/A'; ?></td>
                </tr>
            </tbody>
          </table>


          <!-- ADD THIS TABLE HERE -->
          <tr>
            <th>
              <h5>Butt & Manufacture Numbers</h5>
            </th>
            <td>
              <table class="table table-bordered table-sm mb-0 text-center">
                <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Butt No</th>
                    <th>Manufacture No</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $buttArray = is_array($record['buttNo']) ? $record['buttNo'] : [];

                  $manuArray = [];
                  if (!empty($record['manufacturerNos'])) {
                    $manuArray = explode(",", $record['manufacturerNos']);  // convert comma string to array
                  }

                  $maxCount = max(count($buttArray), count($manuArray));

                  if ($maxCount > 0) {
                    for ($i = 0; $i < $maxCount; $i++) {
                      echo "<tr>";
                      echo "<td>" . ($i + 1) . "</td>";
                      echo "<td>" . ($buttArray[$i] ?? 'N/A') . "</td>";
                      echo "<td>" . ($manuArray[$i] ?? 'N/A') . "</td>";
                      echo "</tr>";
                    }
                  } else {
                    echo "<tr><td colspan='3'>No Butt or Manufacture Numbers Found</td></tr>";
                  }
                  ?>
                </tbody>


              </table>
            </td>
          </tr>

          <tr>
            <td colspan="2" style="background:#eee;"></td>
          </tr>

        <?php endforeach; ?>
        </tbody>
        </table>
        </div>

      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>