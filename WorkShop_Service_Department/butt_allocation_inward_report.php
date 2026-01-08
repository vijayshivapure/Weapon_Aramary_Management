<?php
include "header.php";

$weaponId = $_POST['weaponId'] ?? $_GET['weaponId'] ?? 1;

// --- Fetch Data from Butt Inward API by WeaponId ---
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://localhost:8080/api/butt-inward/getByWeaponId',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => json_encode(['weaponId' => $weaponId]),
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);
$inwardData = $data['data'] ?? [];
?>

<style>
  .report a {
    color: white;
  }

  .margin {
    margin-top: 20px;
  }
</style>

<body>
  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">

        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h4 class="mb-sm-0"> Butt Inward Report</h4>
              <div class="page-title-right">
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item active">Butt Inventory</li>
                  <li class="breadcrumb-item"><a href="butt_mainwarehouse_inward_report.php">Main Warehouse</a></li>
                  <li class="breadcrumb-item active">Butt Inward</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-12">
          <div class="card">
            <div class="card-header d-flex align-items-center bg-primary">
              <h5 class="card-title mb-0 flex-grow-1 text-white">Butt Inward Report</h5>
              <a href="butt_mainwarehouse_inward_report.php" class="btn btn-info">Back to Report</a>

              <!-- <div>
                <button id="addRow" class="btn btn-primary">
                  <a href="butt_allocation_form.php" class="nav-link">Add Butt Inward</a>
                </button>
              </div> -->
            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table id="buttons-datatables" class="display table table-bordered" style="width:100%">
                  <thead class="table-light">
                    <tr class="fs-6 text-center">
                      <th>Sr. No.</th>
                      <th>Action</th>
                      <th>Inward No</th>
                      <th>Butt Request No</th>
                      <th>Weapon Name</th>
                      <th>Total Qty</th>
                      <th>Received Qty</th>
                      <th>Available Qty</th>
                      <th>Received By</th>
                      <th>Butt No</th>
                      <th>Manufacture No</th>
                    </tr>
                  </thead>

                  <tbody class="fs-6 text-center">
                    <?php
                    if (!empty($inwardData)) {
                      $sr = 1;
                      foreach ($inwardData as $row) {

                        $buttJson = htmlspecialchars(json_encode($row['buttNo']), ENT_QUOTES, 'UTF-8');
                        $manuJson = htmlspecialchars(json_encode($row['manufactureNo']), ENT_QUOTES, 'UTF-8');

                        // If buttNo or manufactureNo is null, show "Not Available"
                        $buttDisplay = !empty($row['buttNo']) ? "<button class='btn btn-primary btn-sm show-butt' data-butt='{$buttJson}'>View</button>" : "Not Available";
                        $manuDisplay = !empty($row['manufactureNo']) ? "<button class='btn btn-warning btn-sm show-manu' data-manu='{$manuJson}'>View</button>" : "Not Available";

                        echo "<tr>
                        <td>{$sr}</td>
                        <td>
                            <form action='butt_allocation_inward_view.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='id' value='{$row['id']}'>
                                <button type='submit' class='btn btn-success btn-sm'>View</button>
                            </form>
                        </td>
                        <td>{$row['inward_no']}</td>
                        <td>{$row['buttrequestno']}</td>
                        <td>{$row['weaponName']}</td>
                        <td>{$row['totalQTY']}</td>
                        <td>{$row['receivedButtQTY']}</td>
                        <td>{$row['availableQTY']}</td>
                        <td>{$row['receivedBy']}</td>
                        <td>{$buttDisplay}</td>
                        <td>{$manuDisplay}</td>
                    </tr>";

                        $sr++;
                      }
                    } else {
                      echo "<tr><td colspan='11' class='text-center text-danger'>No data found</td></tr>";
                    }
                    ?>
                  </tbody>

                </table>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Show Butt Numbers in Popup
    $(document).on("click", ".show-butt", function() {
      let buttArray = JSON.parse($(this).attr("data-butt"));
      let html = "<ol>";
      buttArray.forEach(num => html += `<li>${num}</li>`);
      html += "</ol>";
      Swal.fire({
        title: "Butt Numbers",
        html: html,
        icon: "none",
        width: 500,
        confirmButtonText: "Close"
      });
    });

    // Show Manufacture Numbers in Popup
    $(document).on("click", ".show-manu", function() {
      let manuArray = JSON.parse($(this).attr("data-manu"));
      let html = "<ol>";
      manuArray.forEach(num => html += `<li>${num}</li>`);
      html += "</ol>";
      Swal.fire({
        title: "Manufacture Numbers",
        html: html,
        icon: "none",
        width: 500,
        confirmButtonText: "Close"
      });
    });
  </script>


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