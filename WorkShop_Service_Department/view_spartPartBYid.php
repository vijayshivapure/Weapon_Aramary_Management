<?php
// ✅ Validate POST first
if (!isset($_POST['spare_part_id'])) {
    echo "<script>
        alert('No Spare Part ID received');
        window.location.href='add_sparepart_report.php';
    </script>";
    exit;
}

$decoded_id = base64_decode($_POST['spare_part_id'], true);

if (!$decoded_id || !is_numeric($decoded_id)) {
    echo "<script>
        alert('Invalid Spare Part ID');
        window.location.href='add_sparepart_report.php';
    </script>";
    exit;
}

$decoded_id = (int)$decoded_id;

// ✅ Now include header (AFTER validation)
include "header.php";


// Fetch spare part by ID
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/workshop/sparepart/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['id' => $decoded_id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    CURLOPT_TIMEOUT => 10
));

$response = curl_exec($curl);

if (curl_errno($curl)) {
    echo "<script>
        alert('API Connection Error');
        window.location.href='add_sparepart_report.php';
    </script>";
    exit;
}

curl_close($curl);

$data = json_decode($response, true);

if (!isset($data['code']) || $data['code'] != 200 || empty($data['data'])) {
    echo "<script>
        alert('Spare Part not found');
        window.location.href='add_sparepart_report.php';
    </script>";
    exit;
}

$sparePartData = $data['data'];
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">View Spare Part</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                                <li class="breadcrumb-item active">Spare Part Details</li>

                                <li class="breadcrumb-item active">Spare Part Details</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Section -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h5 class="card-title mb-0 flex-grow-1 text-white">Spare Part Details</h5>
                            <div>
                                <button id="addRow" class="btn btn-info text-white">
                                    <a href="add_sparepart_report.php" class="nav-link text-white" data-key="t-starter">Report</a>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">

                            <?php if ($sparePartData): ?>
                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        <tr>
                                            <th width="30%">Sr No.</th>
                                            <td><?= htmlspecialchars($sparePartData['id']) ?></td>
                                        </tr>

                                        <tr>
                                            <th>Spare Part Name</th>
                                            <td><?= htmlspecialchars($sparePartData['sparePartName']) ?></td>
                                        </tr>





                                        <tr>
                                            <th>Status</th>
                                            <td><?= htmlspecialchars($sparePartData['status']) ?></td>
                                        </tr>
                                    </tbody>
                                </table>


                            <?php else: ?>
                                <p class="text-danger text-center mt-3">No data found for the given ID.</p>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->
</div>

<?php include "footer.php"; ?>