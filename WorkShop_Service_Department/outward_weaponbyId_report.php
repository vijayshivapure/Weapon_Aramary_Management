<?php
include "header.php";

// ================== Fetch Outward Data by ID via API ==================

// Get ID from POST
$id = isset($_POST['outward_id']) ? intval($_POST['outward_id']) : 0;
$records = [];

if ($id > 0) {

  $curl = curl_init();
  curl_setopt_array($curl, [
    CURLOPT_URL => $base_url . '/api/workshop/inventory/outward/get-by-id',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]), // API expects { "id": x }
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
  ]);

  $response = curl_exec($curl);
  curl_close($curl);

  $data = json_decode($response, true);

  if ($data && isset($data['status']) && $data['status'] === 'success' && !empty($data['data'])) {

    // If response returns one object
    if (isset($data['data'][0])) {
      $records = $data['data']; // array
    } else {
      $records[] = $data['data']; // single
    }
  } else {
    echo "<script>alert('No Outward record found!'); window.location.href='outward_report.php';</script>";
    exit;
  }
} else {
  echo "<script>alert('Invalid record selected!'); window.location.href='outward_report.php';</script>";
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
            <h4 class="mb-sm-0">Inventory Outward Details</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Inventory Management</li>
                <li class="breadcrumb-item"><a href="inventary_outward_report.php">Outward </a></li>
                <li class="breadcrumb-item active">Inventory Outward Details</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Card -->
      <div class="card">
        <div class="card-header d-flex align-items-center bg-primary">
          <h5 class="card-title mb-0 flex-grow-1 text-white">Inventory Outward Information</h5>
          <a href="inventary_outward_mainwarehouse_report.php" class="btn btn-info text-white">Back to Report</a>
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
                  <th>Outward No</th>
                  <td><?= $record['outwordNo'] ?? 'N/A'; ?></td>
                </tr>

                <tr>
                  <th>Date</th>
                  <td><?= $record['date'] ?? 'N/A'; ?></td>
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
                  <th>Spare Part</th>
                  <td><?= $record['sparePart'] ?? 'N/A'; ?></td>
                </tr>



                <tr>
                  <th>Manufacturer Name</th>
                  <td><?= $record['manufacturerName'] ?? 'N/A'; ?></td>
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
                  <th>Total Quantity</th>
                  <td><?= $record['totalQuantity'] ?? 'N/A'; ?></td>
                </tr>

                <tr>
                  <th>Returned Quantity</th>
                  <td><?= $record['returnedQuantity'] ?? 'N/A'; ?></td>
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



              <?php endforeach; ?>

            </tbody>
          </table>

          <!-- EXTRA TABLE FOR BUTT NO & MANUFACTURER NO -->
          <tr>
            <td colspan="2">
              <h5 class="mt-3">Butt & Manufacturer Details</h5>

              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Butt No</th>
                    <th>Manufacturer No</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $buttArray = is_array($record['buttNo']) ? $record['buttNo'] : [];
                  $manuArray = !empty($record['manufacturerNo'])
                    ? explode(",", $record['manufacturerNo'])
                    : [];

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
                    echo "<tr><td colspan='3'>No Butt or Manufacturer Data Found</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </td>
          </tr>


        </div>

      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>