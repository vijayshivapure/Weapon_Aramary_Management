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


<style>
    .mt-4 {
        position: relative;
        justify-content: center;
    }
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- ✅ Page Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Workshop Service Department</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Spare Part Report</li>
                                <li class="breadcrumb-item active"> <a href="short_weapon_report.php"> Shot Weapon Spare Part Report</a></li>
                                <li class="breadcrumb-item active">Update Spare Part</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ Session Alerts -->
            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✅</strong> <?= $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>⚠️</strong> <?= $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>

            <!-- ✅ Form Section -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0  text-white">Edit Spare Part</h4>
                        </div>

                        <div class="card-body">
                            <?php if ($sparePartData): ?>
                                <form action="Controller/update_workshop_controller.php" method="POST">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($sparePartData['id']) ?>">

                                    <div class="row">
                                        <div class="col-md-6 mt-3">
                                            <label for="spare_part_name" class="form-label">Spare Part Name</label>
                                            <input type="text" id="spare_part_name" name="spare_part_name" class="form-control"
                                                value="<?= htmlspecialchars($sparePartData['sparePartName']) ?>" required>
                                        </div>



                                        <div class="col-md-6 mt-3">
                                            <label for="weapon_type" class="form-label">Weapon Type</label>
                                            <select class="form-select" name="weapon_type" id="weapon_type" required>
                                                <option value="">-- Select Weapon Type --</option>
                                                <option value="Short" <?= ($sparePartData['weaponType'] === 'Short') ? 'selected' : '' ?>>Short</option>
                                                <option value="Long" <?= ($sparePartData['weaponType'] === 'Long') ? 'selected' : '' ?>>Long</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mt-3">
                                            <label for="status_name" class="form-label">Status</label>
                                            <select class="form-select" name="status_name" id="status_name" required>
                                                <option value="">-- Select Status --</option>
                                                <option value="Active" <?= ($sparePartData['status'] === 'Active') ? 'selected' : '' ?>>Active</option>
                                                <option value="Inactive" <?= ($sparePartData['status'] === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-12 text-center">
                                            <button type="submit" name="update_sparepart" class="btn btn-warning me-2">
                                                Update
                                            </button>
                                            <a href="add_sparepart_report.php" class="btn btn-secondary">
                                                Cancel
                                            </a>
                                        </div>
                                    </div>

                                </form>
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

<script>
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>