<?php
include "header.php";

$encrypted_id = $_GET['id_no'];
$id = base64_decode($encrypted_id);

// --- Fetch daily report by ID ---
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/weapon-daily/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => (int)$id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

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

                <!-- Daily Report Table -->
                <div class="table-content">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">Daily Report Details</h5>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center" style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Weapon Name</th>
                                            <th>Previous Count</th>
                                            <th>Received Count</th>
                                            <th>Issued Count</th>
                                            <th>Balanced Weapon Count</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (isset($data['data']) && !empty($data['data'])) {
                                            $row = $data['data'];
                                        ?>
                                            <tr>
                                                <td><?php echo date('d/m/y', strtotime($row['date'])); ?></td>
                                                <td><?php echo htmlspecialchars($row['weaponName']); ?></td>
                                                <td><?php echo htmlspecialchars($row['previousBalanceCount']); ?></td>
                                                <td><?php echo htmlspecialchars($row['receivedCount']); ?></td>
                                                <td><?php echo htmlspecialchars($row['issuedWeaponCount']); ?></td>
                                                <td><?php echo htmlspecialchars($row['balancedWeaponCount']); ?></td>
                                                <td><?php echo htmlspecialchars($row['remark']); ?></td>
                                            </tr>
                                        <?php
                                        } else {
                                            echo "<tr><td colspan='7' class='text-danger'>No Data Found</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- end card-body -->
                    </div><!-- end card -->
                </div><!-- end table-content -->

            </div><!-- end container-fluid -->
        </div><!-- end page-content -->
    </div><!-- end main-content -->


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