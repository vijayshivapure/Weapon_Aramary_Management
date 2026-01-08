<?php
include "header.php";

// -------------------------
// CHECK id PARAMETER (POST preferred)
// -------------------------
$id = $_POST['id'] ?? $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('No ID provided!'); window.location.href='butt_inward_report.php';</script>";
    exit;
}

// Make sure it's an integer
$id = (int)$id;

// -------------------------
// API REQUEST
// -------------------------
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/butt-inward/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['id' => $id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

// -------------------------
// HANDLE EMPTY RESPONSE
// -------------------------
if (!isset($data['code']) || $data['code'] != 200 || empty($data['data'])) {
    echo "<script>alert('No record found!'); window.location.href='butt_inward_report.php';</script>";
    exit;
}

$record = $data['data'];
?>


<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Butt Inward Details</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Butt Inventory</li>
                                <li class="breadcrumb-item"><a href="butt_mainwarehouse_inward_report.php">Main Warehouse</a></li>
                                <li class="breadcrumb-item "> <a href="butt_allocation_inward_report.php">Butt Inward</a></li>
                                <li class="breadcrumb-item active">Butt Inward View</li>

                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card -->
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h5 class="card-title mb-0 flex-grow-1 text-white">Butt Inward Information</h5>
                    <a href="butt_allocation_inward_report.php" class="btn btn-info">Back to Report</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th width="50%">Sr No.</th>
                                <td><?= $record['id']; ?></td>
                            </tr>

                            <tr>
                                <th>Inward No</th>
                                <td><?= $record['inward_no'] ?: 'N/A'; ?></td>
                            </tr>

                            <tr>
                                <th>Weapon ID</th>
                                <td><?= $record['weaponId'] ?: 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Weapon Name</th>
                                <td><?= $record['weaponName'] ?: 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Received Qty</th>
                                <td><?= $record['receivedButtQTY']; ?></td>
                            </tr>
                            <tr>
                                <th>Total Qty</th>
                                <td><?= $record['totalQTY']; ?></td>
                            </tr>
                            <tr>
                                <th>Available Qty</th>
                                <td><?= $record['availableQTY']; ?></td>
                            </tr>
                            <tr>
                                <th>Received By </th>
                                <td><?= $record['receivedBy']; ?></td>
                            </tr>

                        </tbody>
                    </table>


                    <!-- Separate Table for Butt & Manufacture Numbers -->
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