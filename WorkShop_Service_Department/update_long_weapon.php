<?php
include "header.php";

// Get and decode the encrypted ID from URL
$encrypted_id = $_GET['id_no'] ?? '';
$id = base64_decode($encrypted_id);

// Fallback in case ID not found
if (empty($id)) {
    die("<div style='padding:20px; color:red;'>Invalid or missing ID</div>");
}

// Fetch data by ID using API
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/long-weapon/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$json_response = json_decode($response);

// Extract data safely
if (!empty($json_response->data)) {
    $weaponData = $json_response->data;
    $weaponName = $weaponData->weaponName ?? '';
    $status = $weaponData->status ?? '';
} else {
    $weaponName = '';
    $status = '';
}
?>

<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- Page Header -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Update Long Weapon</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Workshop Service Department</li>
                                    <li class="breadcrumb-item active">Master Data </li>
                                    <li class="breadcrumb-item active"><a href="long_weapon_report.php"> Long Weapon Report</a></li>
                                    <li class="breadcrumb-item active">Update Long Weapon</li>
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

                <!-- Update Form -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Update Weapon</h4>
                            </div>

                            <div class="card-body">
                                <form action="../controller/check_update_long_weapon.php" method="post">
                                    <div class="row">
                                        <!-- Weapon Name -->
                                        <div class="col-md-6 mt-3">
                                            <label for="weapon_name" class="form-label">Weapon/Round Name</label>
                                            <input type="text" id="weapon_name" name="weapon_name" class="form-control"
                                                value="<?= htmlspecialchars($weaponName) ?>" required>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-md-6 mt-3">
                                            <label for="status_name" class="form-label">Status</label>
                                            <select class="form-select" name="status_name" id="status_name" required>
                                                <option value="">--Select Status--</option>
                                                <option value="Active" <?= ($status == "Active") ? 'selected' : '' ?>>Active</option>
                                                <option value="Inactive" <?= ($status == "Inactive") ? 'selected' : '' ?>>Inactive</option>
                                            </select>
                                        </div>

                                        <!-- Hidden ID -->
                                        <div class="col-md-6 mt-3 mb-3">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 mt-2 d-flex justify-content-center gap-3">
                                            <button id="update_material" name="update_material" class="btn btn-success">Update</button>
                                            <button href="long_weapon_report.php" name="cancel_update" class="btn btn-secondary">Cancel</button>
                                        </div>
                                    </div>

                                </form>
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

    <?php
    include "footer.php";
