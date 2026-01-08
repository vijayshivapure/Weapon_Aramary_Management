<?php
include "header.php";

// Get weaponId or sparePartId from POST
$weaponId = $_POST['weapon_id'] ?? '';
$sparePartId = $_POST['sparepart_id'] ?? '';


if (!empty($weaponId) || !empty($sparePartId)) {
  // Prepare request body
  $postData = [];
  if (!empty($weaponId)) $postData['weaponId'] = $weaponId;
  if (!empty($sparePartId)) $postData['sparePartId'] = $sparePartId;

  // Initialize cURL
  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/warehouse/inventory/inward/getByWeaponIdOrSparePartId',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($postData),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
  ));
  $response = curl_exec($curl);
  curl_close($curl);

  // Decode response JSON
  $data = json_decode($response, true);
  $inwardData = isset($data['data']) ? $data['data'] : [];
}
?>



<style>
  .report a {
    color: white;
  }

  .margin {
    margin-top: 20px;
  }
</style>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"> Inventory Inward Report</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Inventory Management</li>
                <li class="breadcrumb-item"><a href="inventary_inward_mainwarehouse_report.php">Inward</a></li>
                <li class="breadcrumb-item active"> Inward Report</li>

              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-12">
        <div class="card">
          <div class="card-header d-flex align-items-center bg-primary">
            <h5 class="card-title mb-0 flex-grow-1 text-white">Inventory Inward</h5>
            <div>
              <button id="addRow" class="btn btn-info text-white">
                <a href="inventary_inward_mainwarehouse_report.php" class="nav-link" data-key="t-starter">Back to Report</a>
              </button>
            </div>
            <!-- <div>
              <button id="addRow" class="btn btn-primary">
                <a href="Add_inventary_inward.php" class="nav-link" data-key="t-starter">Add Inward</a>
              </button>
            </div> -->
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

          <!-- <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <form class="" novalidate method="post" enctype="multipart/form-data">
                  <div class="d-flex" style="gap:20px;">
                    <div class="col-md-2 mt-3">
                      <label for="startDate" class="form-label mx-3" style="color:grey;">Start Date:</label>
                      <input type="date" class="form-control mx-3" id="startDate" name="startDate" required>
                    </div>
                    <div class="col-md-2 mt-3 ml-5">
                      <label for="endDate" class="form-label" style="color:grey;">End Date:</label>
                      <input type="date" class="form-control" id="endDate" name="endDate" required>
                    </div>
                    <div class="col-md-2 ml-5 mt-5">
                      <button type="submit" id="submitButton" class="btn btn-primary report" style="color:white">Submit</button>
                    </div>
                  </div>
                </form> -->

                <div class="card-body">
                  <div class="table-responsive">
                    <table id="buttons-datatables" class="display table table-bordered text-center" style="width:100%">
                      <thead class="table-light">
                        <tr class="fs-6 text-center">
                          <th>Sr. No.</th>
                          <th>Action</th>
                          <th>Inward No</th>
                          <th>Date</th>
                          <th>Weapon Type</th>
                          <th>Weapon Name</th>
                          <th>Weapon ID</th>
                          <th>Spare Part Name</th>
                          <th>Manufacturer Name</th>
                          <th>Received By</th>
                          <th>Butt No</th>
                          <th>Manufacturer No</th>

                          <th>Reference No</th>
                          <th>Kit Committee No</th>
                          <th>Total Quantity</th>
                          <th>Received Quantity</th>
                          <th>Balance Quantity</th>
                          <th>Expiry Date</th>
                          <th>Received By</th>
                          <th>Remark</th>
                        </tr>
                      </thead>
                      <tbody class="fs-6 text-center">
                        <?php
                        if (!empty($inwardData)) {
                          $sr = 1;
                          foreach ($inwardData as $row) {

                            $weaponId = htmlspecialchars($row['weaponId']);
                            $inwardNo = !empty($row['inwardNo']) ? $row['inwardNo'] : '-';
                            $date = !empty($row['date']) ? $row['date'] : '-';
                            $weaponType = !empty($row['weaponType']) ? $row['weaponType'] : '-';
                            $weaponName = !empty($row['weaponName']) ? $row['weaponName'] : '-';
                            $sparePart = !empty($row['sparePartName']) ? $row['sparePartName'] : '-';
                            $manufacturerNames = !empty($row['manufacturerNames']) ? $row['manufacturerNames'] : '-';
                            $received_by = !empty($row['receivedBy']) ? $row['receivedBy'] : '-';


                            // Convert arrays to JSON for popup
                            // Convert buttNo (already array)
                            $buttArray = !empty($row['buttNo']) ? $row['buttNo'] : [];

                            // Convert manufacturerNos (string OR array) → array
                            $manuArray = [];
                            if (!empty($row['manufacturerNos'])) {

                              if (is_array($row['manufacturerNos'])) {
                                // already array
                                $manuArray = $row['manufacturerNos'];
                              } else {
                                // string → split by comma
                                $manuArray = array_map('trim', explode(',', $row['manufacturerNos']));

                                // remove empty items
                                $manuArray = array_filter($manuArray, fn($v) => $v !== '');
                              }
                            }

                            // Encode safely
                            $buttJson = !empty($buttArray)
                              ? htmlspecialchars(json_encode($buttArray), ENT_QUOTES, 'UTF-8')
                              : '';

                            $manuJson = !empty($manuArray)
                              ? htmlspecialchars(json_encode($manuArray), ENT_QUOTES, 'UTF-8')
                              : '';


                            // Popup Buttons
                            $manufacturerNo = !empty($manuArray)
                              ? "<button class='btn btn-warning btn-sm show-manu' data-manu='{$manuJson}'>View</button>"
                              : "-";

                            $buttNoList = !empty($buttArray)
                              ? "<button class='btn btn-primary btn-sm show-butt' data-butt='{$buttJson}'>View</button>"
                              : "-";

                            $referenceNo = !empty($row['referenceNo']) ? $row['referenceNo'] : '-';
                            $kitCommitteeNo = !empty($row['kitCommiteeNo']) ? $row['kitCommiteeNo'] : '-';
                            $totalQuantity = !empty($row['totalQuantity']) ? $row['totalQuantity'] : '-';
                            $receivedQuantity = !empty($row['receivedQuantity']) ? $row['receivedQuantity'] : '-';
                            $balanceQuantity = !empty($row['balanceQuantity']) ? $row['balanceQuantity'] : '-';
                            $expiryDate = !empty($row['expiryDate']) ? $row['expiryDate'] : '-';
                            $receivedBy = !empty($row['receivedBy']) ? $row['receivedBy'] : '-';
                            $remark = !empty($row['remark']) ? $row['remark'] : '-';

                            echo "<tr>
                <td>{$sr}</td>

                <td>
                    <form action='inward_weaponbyId_report.php' method='POST'>
                        <input type='hidden' name='inward_id' value='{$row['id']}'>
                        <button type='submit' class='btn btn-success btn-sm'>View</button>
                    </form>
                </td>

                <td>{$inwardNo}</td>
                <td>{$date}</td>
                <td>{$weaponType}</td>
                <td>{$weaponName}</td>
                <td>{$weaponId}</td>
                <td>{$sparePart}</td>
                <td>{$manufacturerNames}</td>
                <td>{$receivedBy}</td>
                <td>{$buttNoList}</td>
                <td>{$manufacturerNo}</td>
              
                <td>{$referenceNo}</td>
                <td>{$kitCommitteeNo}</td>
                <td>{$totalQuantity}</td>
                <td>{$receivedQuantity}</td>
                <td>{$balanceQuantity}</td>
                <td>{$expiryDate}</td>
                <td>{$receivedBy}</td>
                <td>{$remark}</td>
            </tr>";

                            $sr++;
                          }
                        } else {
                          echo "<tr><td colspan='19' class='text-center text-danger'>No data found</td></tr>";
                        }
                        ?>
                      </tbody>

                    </table>
                  </div>
                </div>


              </div>
            </div>
          </div><!-- end row -->
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  // Show Butt Numbers
  $(document).on("click", ".show-butt", function() {
    let buttArray = JSON.parse($(this).attr("data-butt"));
    let html = "<ol>";
    buttArray.forEach(num => html += `<li>${num}</li>`);
    html += "</ol>";
    Swal.fire({
      title: "Butt Numbers",
      html: html,
      width: 500
    });
  });

  // Show Manufacture Numbers
  $(document).on("click", ".show-manu", function() {
    let manuArray = JSON.parse($(this).attr("data-manu"));
    let html = "<ol>";
    manuArray.forEach(num => html += `<li>${num}</li>`);
    html += "</ol>";
    Swal.fire({
      title: "Manufacture Numbers",
      html: html,
      width: 500
    });
  });
</script>


<!-- // Auto-hide the alert after 3 seconds (3000ms) -->
<script>
  setTimeout(function() {
    var alert = document.getElementById('sessionAlert');
    if (alert) {
      var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }
  }, 3000);
</script>

<?php include "footer.php"; ?>