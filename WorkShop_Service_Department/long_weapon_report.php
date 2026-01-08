<?php
include "header.php";

// Fetch workshop weapons using cURL
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $base_url . '/api/workshop/getByWeaponTypeLong', // ✅ Add http://
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST', // ✅ API is GET, not POST
));

$response = curl_exec($curl);
curl_close($curl);

// Debug (optional)
// echo "<pre>$response</pre>";

$data = json_decode($response, true);
?>

<body>
  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">

        <!-- Page Header -->
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h4 class="mb-sm-0">Workshop Weapon List</h4>
              <div class="page-title-right">
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="login.php">Home</a></li>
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
        <!-- Session Alerts -->

        <!-- Weapon Table -->
        <div class="card">
          <div class="card-header d-flex align-items-center bg-primary">
            <h5 class="card-title mb-0 flex-grow-1 text-white">Weapon Report</h5>
            <div>
              <!-- <button id="addRow" class="btn btn-primary">
                <a href="long_weapon_register.php" class="nav-link text-white">Add Weapon Name</a>
              </button> -->
            </div>
          </div>

          <div class="card-body">
            <table id="buttons-datatables" class="display table table-bordered table-striped" style="width:100%;">
              <thead class="text-center bg-light">
                <tr>
                  <th>Sr No.</th>
                  <th>Weapon Name</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!empty($data['data']) && is_array($data['data'])):
                  $counter = 1; // initialize serial number
                  foreach ($data['data'] as $row):
                    $encrypted_id = base64_encode($row['id']);
                ?>
                    <tr class="text-center">
                      <td><?= $counter++; ?></td> <!-- serial number -->
                      <td><?= htmlspecialchars($row['weaponName']); ?></td>
                      <td><?= htmlspecialchars($row['status']); ?></td>
                    </tr>
                  <?php
                  endforeach;
                else: ?>
                  <tr>
                    <td colspan="3" class="text-center text-danger">No weapons found</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php include "footer.php"; ?>