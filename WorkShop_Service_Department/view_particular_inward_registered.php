<?php
include "header.php";

// ✅ Get the ID from URL (example: ?id=3)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
} else {
    echo "<h5 style='color:red; text-align:center;'>Invalid or missing ID!</h5>";
    exit;
}

// ✅ Initialize cURL
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/inward/getById',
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

// ✅ Decode the API response
$data = json_decode($response, true);

// ✅ Check and extract data
if (isset($data['data'])) {
    $inward = $data['data'];
    $inwardNumber = $inward['inward_no'];
    $date = $inward['date'];
    $weaponName = $inward['weaponName'];
    $location = $inward['location'];
    $quantity = $inward['totalQuantity'];
    $description = $inward['remark'];

    // Nested receivedQualityDetails
    $details = $inward['receivedQualityDetails'] ?? null;

    if ($details) {
        $buttNo = $details['buttNo'] ?? 'N/A';
        $manufactureNo = $details['manufactureNo'] ?? $details['manufacture_no'] ?? 'N/A';
        $todayCount = $details['todayCount'] ?? 'N/A';
    } else {
        $buttNo = $manufactureNo = $todayCount = 'N/A';
    }
} else {
    echo "<h5 style='color:red; text-align:center;'>No data found for this ID!</h5>";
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
                            <h4 class="mb-sm-0">Inward Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Particular Inward Registered Report</li>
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

                <div class="table-content">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">Inward Registered Weapon Report</h5>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-striped table-nowrap" id="myTable">
                                    <thead>
                                        <tr class="text-center">
                                            <th scope="col">Sr.No</th>
                                            <th width="30%">Title</th>
                                            <th>Information</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th class="text-center">1</th>
                                            <td class="text-center">Inward No</td>
                                            <td class="text-center"><?= $inwardNumber ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">2</th>
                                            <td class="text-center">Date</td>
                                            <td class="text-center"><?= $date ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">3</th>
                                            <td class="text-center">Weapon Name</td>
                                            <td class="text-center"><?= $weaponName ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">4</th>
                                            <td class="text-center">Location</td>
                                            <td class="text-center"><?= $location ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">5</th>
                                            <td class="text-center">Total Quantity</td>
                                            <td class="text-center"><?= $quantity ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">6</th>
                                            <td class="text-center">Remark</td>
                                            <td class="text-center"><?= $description ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <h5>Particular Weapon Detail</h5>
                                <table class="table table-bordered table-responsive dataTable no-footer custom-table">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Butt No</th>
                                            <th>Manufacturer No</th>
                                            <th>Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($buttNo !== 'N/A') { ?>
                                            <tr class="text-center">
                                                <td><?= $buttNo ?></td>
                                                <td><?= $manufactureNo ?></td>
                                                <td><?= $todayCount ?></td>
                                            </tr>
                                        <?php } else { ?>
                                            <tr>
                                                <td colspan="3" class="text-center">Data Not Available</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- container-fluid -->
        </div> <!-- page-content -->
    </div> <!-- main-content -->

    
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