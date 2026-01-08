<?php
include "header.php";

// === Fetch Data from API ===
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $base_url . '/api/workshop-daily-sparepart-shotweapon/getAll',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
));

$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);
?>

<body>
  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h4 class="mb-sm-0">Short Weapon Daily Report</h4>
              <div class="page-title-right">
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item active">Workshop Service Department</li>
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

        <!-- Table -->
        <div class="table-content">
          <div class="card">
            <div class="card-header d-flex align-items-center bg-primary">
              <h5 class="card-title mb-0 flex-grow-1 text-white" style="color: black; font-weight: 600;">
                Short Weapon List
              </h5>
              <div>
                <button id="addRow" class="btn btn-info text-white">
                  <a href="add_spareparts.php" class="nav-link text-white" data-key="t-starter">Add Weapon Name</a>
                </button>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12">
                <div class="card-body">
                  <table id="buttons-datatables" class="display table table-bordered dataTable no-footer" style="width: 100%;">
                    <thead class="table-light">
                      <tr>
                        <th class="text-center">Sr.No</th>
                        <th class="text-center">Short Weapon Name</th>
                        <th class="text-center">Today Count</th>
                        <th class="text-center">Summary</th>
                        <th class="text-center">Report Date</th>
                        <th class="text-center">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if (isset($data['status']) && $data['status'] === 'success' && !empty($data['data'])) {
                        $count = 1;
                        foreach ($data['data'] as $row) {
                          $weaponName = htmlspecialchars($row['weaponName'] ?? '-');
                          $todaysCount = htmlspecialchars($row['todaysCount'] ?? '-');
                          $summary = htmlspecialchars($row['summary'] ?? '-');
                          $reportDate = htmlspecialchars($row['reportDate'] ?? ($row['createdAt'] ?? '-'));
                          $id = $row['id'] ?? '';

                          echo "<tr>";
                          echo "<td class='text-center'>{$count}</td>";
                          echo "<td class='text-center'>{$weaponName}</td>";
                          echo "<td class='text-center'>{$todaysCount}</td>";
                          echo "<td class='text-center'>{$summary}</td>";
                          echo "<td class='text-center'>{$reportDate}</td>";
                          echo "<td class='text-center'>
                          <a href=\"view_shortDailysparepart.php?id=$id\" class='btn btn-success btn-sm'>View</a>
                          <a href=\"update_shortdaily_sparepart.php?id=$id\" class='btn btn-warning btn-sm'>Update</a>
                          <a href=\"Controller/delete_shortdaily_sparepart.php?id=$id\" 
                          onclick=\"return confirm('Are you sure you want to delete this record?')\" 
                          class='btn btn-danger btn-sm'>
                          Delete
                          </a>
                          </td>";
                          echo "</tr>";
                          $count++;
                        }
                      } else {
                        echo "<tr><td colspan='6' class='text-center text-danger'>No data found</td></tr>";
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

  <!-- jQuery + DataTables JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <?php include "footer.php"; ?>