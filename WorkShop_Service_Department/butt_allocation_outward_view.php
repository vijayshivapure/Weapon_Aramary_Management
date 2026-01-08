<?php
include "header.php";

// -------------------------
// GET outward ID (POST or GET)
// -------------------------
$id = $_POST['id'] ?? $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('No ID provided!'); window.location.href='butt_inward_report.php';</script>";
    exit;
}

// Convert to integer (if needed)
$id = (int)$id;

// -------------------------
// API REQUEST USING CURL
// -------------------------
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/butt-outward/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
    CURLOPT_HTTPHEADER => array("Content-Type: application/json"),
));

$response = curl_exec($curl);
$error = curl_error($curl);
curl_close($curl);

// -------------------------
// CHECK CURL ERROR
// -------------------------
if ($error) {
    echo "<script>alert('cURL Error: $error'); window.location.href='butt_allocation_outward_report.php';</script>";
    exit;
}

// -------------------------
// DECODE API RESPONSE
// -------------------------
$data = json_decode($response, true);

if (!$data || $data['status'] !== "success") {
    echo "<script>alert('Invalid API Response'); window.location.href='butt_allocation_outward_report.php';</script>";
    exit;
}

// Extract actual record
$record = $data['data'];

?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Butt Outward Details</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <!-- <li class="breadcrumb-item active">Butt Inventory</li> -->
                                <li class="breadcrumb-item"><a href="butt_mainwarehouse_outward_report.php">Butt MainWareHouse Outward</a></li>
                                <li class="breadcrumb-item"><a href="butt_allocation_outward_report.php">Butt Outward</a></li>
                                <li class="breadcrumb-item active">Butt Outward Details</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card -->
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h5 class="card-title mb-0 flex-grow-1 text-white">Butt Outward Details</h5>
                    <a href="butt_allocation_outward_report.php" class="btn btn-info text-white">Back to Report</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>

                            <tr>
                                <th width="50%">Sr No.</th>
                                <td><?= htmlspecialchars($record['id']) ?></td>
                            </tr>
                            <tr>
                                <th>Date</th>
                                <td><?= htmlspecialchars($record['date'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Outward Number</th>
                                <td><?= htmlspecialchars($record['outwardNo'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Butt Request Number</th>
                                <td><?= htmlspecialchars($record['buttrequestno'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Weapon ID</th>
                                <td><?= htmlspecialchars($record['weaponId'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Weapon Name</th>
                                <td><?= htmlspecialchars($record['weaponName'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Received Qty</th>
                                <td><?= htmlspecialchars($record['receivedButtQTY'] ?? '0') ?></td>
                            </tr>
                            <tr>
                                <th>Total Qty</th>
                                <td><?= htmlspecialchars($record['totalQTY'] ?? '0') ?></td>
                            </tr>
                            <tr>
                                <th>Available Qty</th>
                                <td><?= htmlspecialchars($record['availableQTY'] ?? '0') ?></td>
                            </tr>
                            <tr>
                                <th>Return Qty</th>
                                <td><?= htmlspecialchars($record['returnQTY'] ?? '0') ?></td>
                            </tr>
                            <tr>
                                <th>Received By</th>
                                <td><?= htmlspecialchars($record['received_by'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Remark</th>
                                <td><?= htmlspecialchars($record['remark'] ?? 'N/A') ?></td>
                            </tr>

                        </tbody>
                    </table>

                    <!-- Butt & Manufacture Table -->
                    <div class="mt-4">
                        <h5>Butt & Manufacture Numbers</h5>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Sr No</th>
                                    <th>Butt No</th>
                                    <th>Manufacture No</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $buttArray = is_array($record['buttNo']) ? $record['buttNo'] : [];
                                $manuArray = is_array($record['manufactureNo']) ? $record['manufactureNo'] : [];

                                $maxCount = max(count($buttArray), count($manuArray));

                                if ($maxCount > 0) {
                                    for ($i = 0; $i < $maxCount; $i++) {
                                        echo "<tr>";
                                        echo "<td>" . ($i + 1) . "</td>";
                                        echo "<td>" . ($buttArray[$i] ?? 'N/A') . "</td>";
                                        echo "<td>" . ($manuArray[$i] ?? 'N/A') . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No Butt or Manufacture Numbers Found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>





                </div>

            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>