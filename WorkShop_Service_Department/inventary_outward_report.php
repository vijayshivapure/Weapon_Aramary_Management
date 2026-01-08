<?php
include "header.php";

// Get weaponId or sparePartId from POST
$weaponId = $_POST['weapon_id'] ?? '';
$sparePartId = $_POST['sparepart_id'] ?? '';

$outwardData = [];

if (!empty($weaponId) || !empty($sparePartId)) {
    // Prepare request body
    $postData = [];
    if (!empty($weaponId)) $postData['weaponId'] = $weaponId;
    if (!empty($sparePartId)) $postData['sparePartId'] = $sparePartId;

    // Initialize cURL
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://localhost:8080/api/workshop/inventory/outward/getByWeaponIdOrSparePartId',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    // Decode response JSON
    $data = json_decode($response, true);
    $outwardData = $data['data'] ?? [];
}
?>

<style>
    .report a {
        color: white;
    }

    .margin {
        margin-top: 20px;
    }
</style>


<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0"> Inventory Outward Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inventory Management</li>
                                <li class="breadcrumb-item"><a href="inventary_outward_mainwarehouse_report.php"> Outward </a></li>
                                <li class="breadcrumb-item active">Inventory Outward Report</li>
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

            <!-- Card Section -->
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center bg-primary">
                        <h5 class="card-title mb-0 flex-grow-1 text-white">Inventory Outward</h5>
                        <div>
                            <button id="addRow" class="btn btn-info text-white">
                                <a href="inventary_outward_mainwarehouse_report.php" class="nav-link text-white">Back to Report</a>
                            </button>
                        </div>
                    </div>

                    <!-- Filter Form -->
                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <form action="" method="post" class="needs-validation was-validated" novalidate enctype="multipart/form-data">
                                    <div class="d-flex" style="gap:20px;">
                                        <div class="col-md-2 mt-3">
                                            <label for="startDate" class="form-label mx-3" style="color:grey;">Start Date:</label>
                                            <input type="date" class="form-control mx-3" id="startDate" name="startDate" required>
                                        </div>
                                        <div class="col-md-2 mt-3">
                                            <label for="endDate" class="form-label" style="color:grey;">End Date:</label>
                                            <input type="date" class="form-control" id="endDate" name="endDate" required>
                                        </div>
                                        <div class="col-md-2 mt-5">
                                            <button type="submit" id="submitButton" class="btn btn-primary report">Submit</button>
                                        </div>
                                    </div>
                                </form> -->

                    <!-- Data Table -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="buttons-datatables" class="display table table-bordered text-center" style="width:100%">
                                <thead class="table-light">
                                    <tr class="fs-6 text-center">
                                        <th>Sr. No.</th>
                                        <th>Action</th>
                                        <th>Date</th>
                                        <th>Outward No</th>

                                        <th>Weapon Type</th>
                                        <th>Weapon Name</th>
                                        <th>Weapon ID</th>

                                        <th>Manufacturer Name</th>
                                        <th>Manufacturer No</th>
                                        <th>Reference No</th>
                                        <th>Kit Committee No</th>
                                        <th>Total Quantity</th>
                                        <th>Returned Quantity</th>
                                        <!-- <th>Balance Quantity</th> -->
                                        <th>Expiry Date</th>
                                        <th>Distributed By</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>

                                <tbody class="fs-6 text-center">
                                    <?php
                                    if (!empty($outwardData)):
                                        $sr = 1;
                                        foreach ($outwardData as $row):
                                    ?>
                                            <tr>
                                                <td><?= $sr++; ?></td>

                                                <!-- View Button -->
                                                <td>
                                                    <form action='outward_weaponbyId_report.php' method='POST'>
                                                        <input type='hidden' name='outward_id' value='<?= htmlspecialchars($row['id']); ?>'>
                                                        <button type='submit' class='btn btn-success btn-sm'>View</button>
                                                    </form>
                                                </td>
                                                <td><?= htmlspecialchars($row['date']); ?></td>
                                                <td><?= htmlspecialchars($row['outwordNo']); ?></td>
                                                <td><?= htmlspecialchars($row['weaponType']); ?></td>
                                                <td><?= htmlspecialchars($row['weaponName']); ?></td>
                                                <td><?= htmlspecialchars($row['weaponId']); ?></td>



                                                <td><?= htmlspecialchars($row['manufacturerName']); ?></td>

                                                <td><?= htmlspecialchars($row['manufacturerNo']); ?></td>
                                                <td><?= htmlspecialchars($row['referenceNo']); ?></td>
                                                <td><?= htmlspecialchars($row['kitCommiteeNo']); ?></td>

                                                <td><?= htmlspecialchars($row['totalQuantity'] ?? '-'); ?></td>
                                                <td><?= htmlspecialchars($row['returnedQuantity'] ?? '-'); ?></td>

                                                <td><?= htmlspecialchars($row['expiryDate']); ?></td>
                                                <td><?= htmlspecialchars($row['receivedBy'] ?? 'N/A');  ?></td>
                                                <td><?= htmlspecialchars($row['remark']); ?></td>

                                            </tr>
                                        <?php
                                        endforeach;
                                    else:
                                        ?>
                                        <tr>
                                            <td colspan="21" class="text-center text-danger">No outward records found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->
    </div>
</div>
</div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        $('form').submit(function(e) {
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();



            if (new Date(endDate) < new Date(startDate)) {
                alert("End date must be after start date.");
                e.preventDefault();
            }
        });
    });
</script>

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