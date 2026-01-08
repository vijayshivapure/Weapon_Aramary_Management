<?php
include "header.php";

// ========================= CHECK & DECODE ID (POST) =========================
if (!isset($_POST['daily_id'])) {
    echo "<div class='alert alert-danger text-center mt-4'>Invalid request. No ID received.</div>";
    include "footer.php";
    exit;
}

$encrypted_id = $_POST['daily_id'];
$id = (int) base64_decode($encrypted_id);

if ($id <= 0) {
    echo "<div class='alert alert-danger text-center mt-4'>Invalid ID.</div>";
    include "footer.php";
    exit;
}

// ========================= FETCH DATA FROM API =========================
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/weapon-daily/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

if (!$data || !isset($data['data'])) {
    echo "<div class='alert alert-warning text-center mt-4'>
            Report not found with ID: {$id}
          </div>";
    include "footer.php";
    exit;
}

$report = $data['data'];
?>


<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Weapon Daily Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Weapon Daily Report</li>
                                    <li class="breadcrumb-item active"> <a href="daily_report.php">Weapon Daily Report</a></li>
                                    <li class="breadcrumb-item active">Weapon Daily Report View</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- View Section -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">

                            <div class="card-header">
                                <div class="card-header d-flex align-items-center bg-primary">
                                    <h5 class="card-title mb-0 flex-grow-1 text-white">Weapon Report</h5>
                                    <div>
                                        <button id="addRow" class="btn btn-info text-white">
                                            <a href="daily_report.php" class="nav-link text-white">Report</a>
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <table class="table table-bordered table-striped">
                                        <tbody>
                                            <tr>
                                                <th width="50%">Date</th>
                                                <td><?php echo $report['date']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Weapon Name</th>
                                                <td><?php echo $report['weaponName']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Previous Balance Count</th>
                                                <td><?php echo $report['previousBalanceCount']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Received Count</th>
                                                <td><?php echo $report['receivedCount']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Issued Weapon Count</th>
                                                <td><?php echo $report['issuedWeaponCount']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Balanced Weapon Count</th>
                                                <td><?php echo $report['balancedWeaponCount']; ?></td>
                                            </tr>

                                            <tr>
                                                <th>Remark</th>
                                                <td><?php echo htmlspecialchars($report['remark']); ?></td>
                                            </tr>



                                        </tbody>
                                    </table>



                                </div><!-- card body -->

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