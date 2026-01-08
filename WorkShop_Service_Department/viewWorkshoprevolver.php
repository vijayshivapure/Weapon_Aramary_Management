<?php
include "header.php";

/* ============================
   1. Validate & Decode POST ID
============================ */
if (!isset($_POST['revolver_id'])) {
    echo "<script>alert('No ID provided'); window.location.href='revolver_report.php';</script>";
    exit;
}

/* Decode Base64 ID */
$decodedId = base64_decode($_POST['revolver_id'], true);

/* Validate decoded ID */
if ($decodedId === false || !is_numeric($decodedId)) {
    echo "<script>alert('Invalid ID'); window.location.href='revolver_report.php';</script>";
    exit;
}

$id = (int) $decodedId;

if ($id <= 0) {
    echo "<script>alert('Invalid request'); window.location.href='revolver_report.php';</script>";
    exit;
}

/* ============================
   2. Call Revolver Report API
============================ */
$curl = curl_init();

$postData = json_encode([
    "id" => $id
]);

curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/workshop/revolverReport/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $postData,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);

if ($response === false) {
    die("<div class='text-center text-danger mt-5'>cURL Error: " . curl_error($curl) . "</div>");
}

curl_close($curl);

/* ============================
   3. Decode & Validate Response
============================ */
$data = json_decode($response, true);

if (!$data || $data['code'] != 200 || empty($data['data'])) {
    die("<div class='text-center text-danger mt-5'>Error fetching Revolver Report data!</div>");
}

$revolverData = $data['data'];

/* Frontend Serial No */
$serialNo = 1;
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Workshop Revolver Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Masterdata</li>
                                <li class="breadcrumb-item active">
                                    <a href="revolver_report.php">Revolver Report</a>
                                </li>
                                <li class="breadcrumb-item active">View</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card -->
            <div class="card">
                <div class="card-header bg-primary d-flex align-items-center">
                    <h5 class="card-title mb-0 text-white flex-grow-1">
                        Revolver Repair Details
                    </h5>
                    <a href="revolver_add_list.php" class="btn btn-info text-white">
                        Back
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th width="30%">Sr No.</th>
                                <td><?= $serialNo ?></td>
                            </tr>

                            <tr>
                                <th>Date</th>
                                <td><?= htmlspecialchars($revolverData['date'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Revolver Repair Name</th>
                                <td><?= htmlspecialchars($revolverData['revolverRepairName'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Butt No</th>
                                <td><?= htmlspecialchars($revolverData['buttNo'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Manufacturer No</th>
                                <td><?= htmlspecialchars($revolverData['manufacturerNo'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Department Location</th>
                                <td><?= htmlspecialchars($revolverData['departmentLocation'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Preservation Report</th>
                                <td><?= htmlspecialchars (  $revolverData['preservationReport'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Quarterly Report</th>
                                <td><?= htmlspecialchars ( $revolverData['quarterlyReport'] ?? 'N/A') ?></td>
                            </tr>

                            <tr>
                                <th>Annual Report</th>
                                <td><?= htmlspecialchars (  $revolverData['annualReport'] ?? 'N/A' )?> </td>
                            </tr>

                            <tr>
                                <th>Remark</th>
                                <td><?= htmlspecialchars($revolverData['remark'] ?? 'N/A') ?></td>
                            </tr>

                 
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>