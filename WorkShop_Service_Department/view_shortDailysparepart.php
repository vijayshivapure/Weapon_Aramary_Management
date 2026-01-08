<?php
include "header.php";

// ===== Fetch Data by ID via API =====
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$weaponData = null;

if ($id > 0) {
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/workshop-daily-sparepart-shotweapon/getById',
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
                        <h4 class="mb-sm-0">View Weapon Spare Parts Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">SparePart Report</li>
                                <li class="breadcrumb-item">Shot Weapon Sparepart Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View-Only Table -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">User Information</h5>
                            <div>
                                <button id="addRow" class="btn btn-primary">
                                    <a href="add_shortweapon_daily_sparepart.php" class="nav-link text-white" data-key="t-starter">Report</a>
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
                                        <th>Remark</th>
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

<?php include "footer.php"; ?>