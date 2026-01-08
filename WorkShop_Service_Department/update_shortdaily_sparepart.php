<?php
include "header.php";

// ===== Fetch Data by ID via API =====

// Get ID from URL (e.g., add_shortweapon_daily_sparepart.php?id=1)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$weaponData = null;

if ($id > 0) {
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/workshop-daily-sparepart-shotweapon/getById',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);

    if (isset($data['status']) && $data['status'] === 'success') {
        $weaponData = $data['data'];
    }
}

// Example: fetch weapon names for dropdown
$weaponNames = ['AK-47', 'MP5', 'INSAS', 'M4A1']; // static sample, or use another API
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0"><?php echo $id ? 'Edit' : 'Add'; ?> Weapon Spare Parts</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Magazine Department</li>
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

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Weapon Spare Parts Report</h4>
                        </div>
                        <div class="card-body">
                            <form action="../controller/check_add_sparepart_short_update.php"
                                class="form-steps was-validated"
                                method="post"
                                enctype="multipart/form-data"
                                onsubmit="return validateForm();">

                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($weaponData['id'] ?? ''); ?>">

                                <div class="row">
                                    <!-- Weapon Dropdown -->
                                    <div class="col-md-6 mt-3 position-relative">
                                        <label for="weaponName" class="form-label">Weapon Name</label>
                                        <select class="form-select" id="weaponName" name="weaponName" required>
                                            <option value="">Select Weapon</option>
                                            <?php foreach ($weaponNames as $name): ?>
                                                <option value="<?php echo htmlspecialchars($name); ?>"
                                                    <?php echo (isset($weaponData['weaponName']) && $weaponData['weaponName'] === $name) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label for="todayCount" class="form-label">Today's Count</label>
                                        <input type="number" class="form-control" id="todayCount" name="todayCount"
                                            min="0" required
                                            value="<?php echo htmlspecialchars($weaponData['todaysCount'] ?? ''); ?>">
                                    </div>



                                    <div class="col-md-6 mt-3">
                                        <label for="reportDate" class="form-label">Report Date</label>
                                        <input type="date" class="form-control" id="reportDate" name="reportDate"
                                            required
                                            value="<?php echo htmlspecialchars($weaponData['reportDate'] ?? ''); ?>">
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea class="form-control" id="summary" name="summary" placeholder="Enter Remark" style="height: 70px;" required><?php echo htmlspecialchars($weaponData['summary'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                        <button type="submit" class="btn btn-warning">Update</button>
                                        <button type="submit" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function validateForm() {
        var weapon = document.getElementById("weaponName").value.trim();
        if (weapon === "") {
            alert("Please select a weapon name.");
            return false;
        }
        return true;
    }

    // Auto-hide the alert after 3 seconds
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>