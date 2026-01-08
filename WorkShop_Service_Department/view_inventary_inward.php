<?php
include "header.php";

// ✅ Step 1: Check if ID is passed
if (!isset($_GET['id_no']) || empty($_GET['id_no'])) {
    echo "<h5 class='text-center text-danger'>Invalid request! No ID provided.</h5>";
    exit;
}

$id = $_GET['id_no'];

// ✅ Step 2: Fetch record for given ID using cURL
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/warehouse-inward/getById', // endpoint that returns the JSON you showed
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
$err = curl_error($curl);
curl_close($curl);

// ✅ Step 3: Handle response
if ($err) {
    echo "<h5 class='text-center text-danger'>cURL Error: $err</h5>";
    exit;
}

$data = json_decode($response, true);

if (!isset($data['status']) || $data['status'] !== 'success' || empty($data['data'])) {
    echo "<h5 class='text-center text-danger'>No data found for this ID!</h5>";
    exit;
}

$record = $data['data'];
?>

<!-- ✅ Step 4: Display Record -->
<div class="container mt-5">
    <h3 class="text-center mb-4">Warehouse Inward Record Details</h3>

    <table class="table table-bordered table-striped">
        <tr><th>ID</th><td><?= htmlspecialchars($record['id']) ?></td></tr>
        <tr><th>Date</th><td><?= htmlspecialchars($record['date']) ?></td></tr>
        <tr><th>Weapon Type</th><td><?= htmlspecialchars($record['weaponType']) ?></td></tr>
        <tr><th>Weapon Name</th><td><?= htmlspecialchars($record['weaponName']) ?></td></tr>
        <tr><th>Weapon ID</th><td><?= htmlspecialchars($record['weaponId']) ?></td></tr>
        <tr><th>Manufacturer Name</th><td><?= htmlspecialchars($record['manufacturerName']) ?></td></tr>
        <tr><th>Manufacturer No</th><td><?= htmlspecialchars($record['manufacturerNo']) ?></td></tr>
        <tr><th>Kit Committee No</th><td><?= htmlspecialchars($record['kitCommitteeNo']) ?></td></tr>
        <tr><th>Reference No</th><td><?= htmlspecialchars($record['referenceNo']) ?></td></tr>
        <tr><th>Total Quantity</th><td><?= htmlspecialchars($record['totalQuantity']) ?></td></tr>
        <tr><th>Received Quantity</th><td><?= htmlspecialchars($record['receivedQuantity']) ?></td></tr>
        <tr><th>Balance Quantity</th><td><?= htmlspecialchars($record['balanceQuantity']) ?></td></tr>
        <tr><th>Expiry Date</th><td><?= htmlspecialchars($record['expiryDate']) ?></td></tr>
        <tr><th>Received By</th><td><?= htmlspecialchars($record['receivedBy']) ?></td></tr>
        <tr><th>Remark</th><td><?= htmlspecialchars($record['remark']) ?></td></tr>
        <tr><th>Created At</th><td><?= htmlspecialchars($record['createdAt']) ?></td></tr>
        <tr><th>Updated At</th><td><?= htmlspecialchars($record['updatedAt']) ?></td></tr>
    </table>

    <div class="text-center">
        <a href="inventary_inward_report.php" class="btn btn-primary">Back to Report</a>
    </div>
</div>

<?php include "footer.php"; ?>
