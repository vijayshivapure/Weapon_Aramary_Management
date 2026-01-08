<?php
include "header.php";

// Get ID from query string
if (!isset($_GET['id_no'])) {
    die("Invalid request. ID is missing.");
}

$id = intval(base64_decode($_GET['id_no']));

// Fetch data by ID
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/shot-weapon/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
$weapon = $data['data'] ?? null;

if (!$weapon) {
    echo "<h5 class='text-danger text-center mt-4'>No record found for ID: $id</h5>";
    exit;
}
?>

<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Short Weapon Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Workshop Service Department</li>
                                    <li class="breadcrumb-item active">Master Data</li>
                                    <li class="breadcrumb-item"><a href="add_short_weapon_report.php">Short Weapon Report</a></li>
                                    <li class="breadcrumb-item active">Short Weapon Report</li>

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

                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h5 class="card-title mb-0 flex-grow-1">Short Weapon Report</h5>
                        <!-- <div>
            <button id="addRow" class="btn btn-primary">
              <a href="add_user_report.php" class="nav-link text-white" data-key="t-starter">Report</a>
            </button>
          </div> -->
                    </div>
                    <div class="card-body">
                        <form action="../controller/check_update_short_weapon.php" method="post">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($weapon['id']); ?>">

                            <div class="row">
                                <div class="col-md-6 mt-3">
                                    <label for="weaponName">Short Weapon Name</label>
                                    <input type="text" id="weaponName" name="weaponName" class="form-control"
                                        value="<?= htmlspecialchars($weapon['weaponName']); ?>" required>
                                </div>

                                <div class="col-md-6 mt-3">
                                    <label for="status_name">Status</label>
                                    <select class="form-select" name="status_name" id="status_name" required>
                                        <option value="">-- Select Status --</option>
                                        <option value="Active" <?= $weapon['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="Inactive" <?= $weapon['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-3 d-flex justify-content-center gap-2">
                                <button type="submit" class="btn btn-warning">Update</button>
                                <a href="short_weapon_list.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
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