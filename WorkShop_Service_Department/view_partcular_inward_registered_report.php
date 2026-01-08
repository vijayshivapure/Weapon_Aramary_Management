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
    CURLOPT_URL => $base_url . '/api/workshop/inward-registered/getById',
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
    $inwardNo = $record['inward_no'] ?? '';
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
                        <h4 class="mb-sm-0">Inward Registered Details</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inward/Outward Registered</li>
                                <li class="breadcrumb-item"> <a href="Inward_registered.php">Inward Registered </a></li>
                                <li class="breadcrumb-item active">Inward Registered View</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>



            <!-- OUTWARD REGISTERED DETAILS -->
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h5 class="card-title mb-0 flex-grow-1 text-white">Inward Registered Weapon Report</h5>
                    <a href="inward_registered.php" class="btn btn-info">Back to Report</a>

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
                                    <th>Inward No</th>
                                    <td><?= $inwardNo ?: 'N/A'; ?></td>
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

                                <!-- Butt & Manufacturer Details -->
                                <?php if (!empty($buttNos)): ?>
                                    <tr>
                                        <th>Butt & Manufacturer Details</th>
                                        <td>
                                            <table class="table table-bordered table-sm mb-0 text-center">
                                                <thead>
                                                    <tr>
                                                        <th>Butt No</th>
                                                        <th>Manufacturer No</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php for ($i = 0; $i < count($buttNos); $i++): ?>
                                                        <tr>
                                                            <td><?= $buttNos[$i]; ?></td>
                                                            <td><?= $manufacturerNos[$i] ?? ''; ?></td>
                                                        </tr>
                                                    <?php endfor; ?>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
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