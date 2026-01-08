<?php
include "header.php";

// ===== Fetch Weapon Names via API =====
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/shot-weapon/getAll',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
));

$response = curl_exec($curl);
curl_close($curl);

$weaponNames = [];
if ($response) {
    $data = json_decode($response, true);
    if (isset($data['data']) && is_array($data['data'])) {
        foreach ($data['data'] as $item) {
            if (!empty($item['weaponName'])) {
                $weaponNames[] = $item['weaponName'];
            }
        }
        // Remove duplicates
        $weaponNames = array_unique($weaponNames);
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Add Weapon Spare Parts</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Add Weapon Spare Parts</li>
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
                            <form action="Controller/check_add_sparepart_report.php"
                                class="form-steps was-validated"
                                method="post"
                                enctype="multipart/form-data"
                                onsubmit="return validateForm();">

                                <div class="row">
                                    <!-- Weapon Dropdown -->
                                    <div class="col-md-6 mt-3 position-relative">
                                        <label for="weaponName" class="form-label">Short Weapon Name</label>
                                        <select class="form-select" id="weaponName" name="weaponName" required>
                                            <option value="">Select Weapon</option>
                                            <?php foreach ($weaponNames as $name): ?>
                                                <option value="<?php echo htmlspecialchars($name); ?>">
                                                    <?php echo htmlspecialchars($name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label for="todayCount" class="form-label">Today's Count</label>
                                        <input type="number" class="form-control" id="todayCount" name="todayCount" min="0" required>
                                    </div>

                                    <!-- <div class="col-md-6 mt-3">
                                        <label for="summary" class="form-label">Summary</label>
                                        <input type="text" class="form-control" id="summary" name="summary" placeholder="Enter summary" required>
                                    </div> -->

                                    <div class="col-md-6 mt-3">
                                        <label for="reportDate" class="form-label">Report Date</label>
                                        <input type="date" class="form-control" id="reportDate" name="reportDate" required>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label for="summary" class="form-label">Summary</label>
                                        <textarea class="form-control" id="summary" name="summary" placeholder="Enter Remark" style="height: 70px;" required></textarea>
                                    </div>

                                    <input type="hidden" name="weaponType" id="weaponType" value="">
                                </div>

                                <div class="row">
                                    <div class="col-md-12 mt-4 d-flex justify-content-center gap-3">
                                        <button type="submit" name="submit" value="Save & Add New" class="btn btn-success">
                                            Save & Add New
                                        </button>

                                        <button type="submit" name="submit" value="Submit" class="btn btn-primary">
                                            Submit
                                        </button>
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