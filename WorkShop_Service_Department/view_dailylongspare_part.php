<?php
include "header.php";

// ===== Get ID from URL =====
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$weaponData = null;

// ===== Fetch Weapon Data by ID =====
if ($id > 0) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/workshop/dailySparePartLongWeapon/getById',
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

    if (isset($data['status']) && $data['status'] === 'success') {
        $weaponData = $data['data'];
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">View Long Weapon Spare Parts</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Workshop Department</li>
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

            <!-- Data Card -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">Long Weapon Daily Spare Parts</h5>
                            <div>
                                <button id="addRow" class="btn btn-primary">
                                    <a href="add_longweapon_daily_sparepartReport.php" class="nav-link text-white" data-key="t-starter">Report</a>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">

                            <?php if (!$weaponData) { ?>
                                <div class="alert alert-danger">No record found.</div>
                            <?php } else { ?>

                                <table class="table table-bordered table-striped">
                                    <tr>
                                        <th width="30%">Weapon Name</th>
                                        <td><?php echo htmlspecialchars($weaponData['weaponName']); ?></td>
                                    </tr>

                                    <tr>
                                        <th>Today's Count</th>
                                        <td><?php echo htmlspecialchars($weaponData['todaysCount']); ?></td>
                                    </tr>

                                    <tr>
                                        <th>Report Date</th>
                                        <td><?php echo htmlspecialchars($weaponData['reportDate']); ?></td>
                                    </tr>

                                    <tr>
                                        <th>Summary / Remark</th>
                                        <td><?php echo htmlspecialchars($weaponData['summary']); ?></td>
                                    </tr>
                                </table>
                            <?php } ?>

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

<?php include "footer.php"; ?>