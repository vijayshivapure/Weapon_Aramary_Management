<?php
include "header.php";

// ====== Fetch ID from URL ======
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$weaponData = null;
$weaponNames = [];

// ====== 1️⃣ Fetch Weapon Names Dynamically ======
$curl1 = curl_init();
curl_setopt_array($curl1, array(
    CURLOPT_URL => $base_url . '/api/long-weapon/getAll',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
));

$response1 = curl_exec($curl1);
curl_close($curl1);

$data1 = json_decode($response1, true);

if (isset($data1['status']) && $data1['status'] === 'success' && isset($data1['data'])) {
    foreach ($data1['data'] as $weapon) {
        $weaponNames[] = $weapon['weaponName'] ?? $weapon['weapon_name'] ?? '';
    }
}

// ====== 2️⃣ Fetch Weapon Data by ID (for edit) ======
if ($id > 0) {
    $curl2 = curl_init();
    curl_setopt_array($curl2, array(
        CURLOPT_URL => $base_url . '/api/workshop/dailySparePartLongWeapon/getById',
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

    $response2 = curl_exec($curl2);
    curl_close($curl2);

    $data2 = json_decode($response2, true);
    if (isset($data2['status']) && $data2['status'] === 'success') {
        $weaponData = $data2['data'];
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0"><?php echo $id ? 'Edit' : 'Add'; ?> Long Weapon Spare Parts</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Workshop Department</li>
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
                            <form action="../controller/check_add_sparepart_long_update.php"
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
                                                <?php
                                                $isSelected = (
                                                    isset($weaponData['weaponName']) &&
                                                    strcasecmp(trim($weaponData['weaponName']), trim($name)) === 0
                                                ) ? 'selected' : '';
                                                ?>
                                                <option value="<?php echo htmlspecialchars($name); ?>" <?php echo $isSelected; ?>>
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
                                        <label for="summary" class="form-label">Summary / Remark</label>
                                        <textarea class="form-control" id="summary" name="summary" placeholder="Enter Remark" style="height: 70px;" required><?php echo htmlspecialchars($weaponData['summary'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mt-4 text-center">
                                        <button type="submit" name="submit" value="save_add_new" class="btn btn-warning me-2">Update</button>
                                        <a href="report_long_weapon.php" class="btn btn-secondary">Cancel</a>
                                    </div>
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