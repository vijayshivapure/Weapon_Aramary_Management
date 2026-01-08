<?php
include "header.php";

// Get and decode ID
if (isset($_POST['id_no'])) {
    $encoded_id = $_POST['id_no'];
    $id = base64_decode($encoded_id);
    if (!is_numeric($id)) {
        echo "<script>alert('Invalid ID'); window.location.href='report_outward_registered.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No ID provided'); window.location.href='report_outward_registered.php';</script>";
    exit;
}


// Initialize variables
$outwardNumber = $date = $weaponName = $weaponType = $weaponId = $location = $totalQuantity = $balanceQuantity = $inwardNo = $outwardNo = $remark = "";
$sparePartId = $sparePartName = "";
$buttNos = $manufacturerNos = [];

// Fetch API data using cURL
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $base_url . '/api/outward-registered/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => intval($id)]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
]);

$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);

// Check for success
if ($data && isset($data['code']) && $data['code'] == 200 && isset($data['data'])) {
    $record = $data['data'];

    $date = $record['date'] ?? '';
    $weaponName = $record['weaponName'] ?? '';
    $weaponType = $record['weaponType'] ?? '';
    $weaponId = $record['weaponId'] ?? '';
    $location = $record['location'] ?? '';
    $totalQuantity = $record['totalQuantity'] ?? '';
    $balanceQuantity = $record['balanceQuantity'] ?? '';

    $remark = $record['remark'] ?? '';
    $sparePartId = $record['sparePartId'] ?? '';
    $sparePartName = $record['sparePartName'] ?? '';
    $buttNos = $record['buttNo'] ?? [];
    $manufacturerNos = $record['manufacturerNo'] ?? [];
} else {
    echo "<script>alert('No data found for this ID'); window.location.href='report_outward_registered.php';</script>";
    exit;
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Outward Registered Details</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inward/Outward Registered</li>
                                <li class="breadcrumb-item"> <a href="outward_registered.php">Outward Registered </a></li>
                                <li class="breadcrumb-item active">Outward Registered View</li>


                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SESSION ALERT -->
            <?php if (isset($_SESSION['success_status'])): ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✅</strong> <?= $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php elseif (isset($_SESSION['error_status'])): ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>⚠️</strong> <?= $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif;
            unset($_SESSION['success_status'], $_SESSION['error_status']);
            ?>

            <!-- OUTWARD REGISTERED DETAILS -->
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h5 class="card-title mb-0 flex-grow-1 text-white">Outward Registered Weapon Report</h5>
                    <a href="outward_registered.php" class="btn btn-info text-white">Back to Report</a>

                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody>

                                <tr>
                                    <th width="50%">Date</th>
                                    <td><?= $date ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Weapon Type</th>
                                    <td><?= $weaponType ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Weapon Name</th>
                                    <td><?= $weaponName ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Weapon ID</th>
                                    <td><?= $weaponId ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td><?= $location ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Total Quantity</th>
                                    <td><?= $totalQuantity ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Balance Quantity</th>
                                    <td><?= $balanceQuantity ?: 'N/A'; ?></td>
                                </tr>

                                <tr>
                                    <th>Remark</th>
                                    <td><?= $remark ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Spare Part ID</th>
                                    <td><?= $sparePartId ?: 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Spare Part Name</th>
                                    <td><?= $sparePartName ?: 'N/A'; ?></td>
                                </tr>
                            </tbody>
                        </table>


                        <!-- Butt & Manufacturer Details -->
                        <?php
                        // Convert to arrays safely
                        $buttArray = !empty($buttNos) && is_array($buttNos) ? $buttNos : [];
                        $manuArray = !empty($manufacturerNos) && is_array($manufacturerNos) ? $manufacturerNos : [];

                        // Get max length to avoid undefined index issues
                        $maxCount = max(count($buttArray), count($manuArray));
                        ?>

                        <?php if ($maxCount > 0): ?>
                            <div class="mt-4">
                                <h5>Butt & Manufacture Numbers</h5>

                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sr No</th>
                                            <th>Butt No</th>
                                            <th>Manufacture No</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php for ($i = 0; $i < $maxCount; $i++): ?>
                                            <tr class="text-center">
                                                <td><?= $i + 1 ?></td>
                                                <td><?= htmlspecialchars($buttArray[$i] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($manuArray[$i] ?? 'N/A') ?></td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="mt-4">
                                <h5>Butt & Manufacture Numbers</h5>
                                <div class="alert alert-warning text-center">
                                    No Butt or Manufacture Numbers Found
                                </div>
                            </div>
                        <?php endif; ?>

                        </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Auto-hide the alert after 3 seconds
    setTimeout(function() {
        const alert = document.getElementById('sessionAlert');
        if (alert) {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>