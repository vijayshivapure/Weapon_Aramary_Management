<?php
include "header.php";

// ========================= CHECK & DECODE ID (POST) =========================
if (!isset($_POST['daily_id'])) {
    echo "<div class='alert alert-danger text-center mt-4'>Invalid request. No ID received.</div>";
    include "footer.php";
    exit;
}

$encrypted_id = $_POST['daily_id'];
$id = (int) base64_decode($encrypted_id);

if ($id <= 0) {
    echo "<div class='alert alert-danger text-center mt-4'>Invalid ID received.</div>";
    include "footer.php";
    exit;
}

// ========================= FETCH DATA FROM API =========================
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/weapon-daily/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

if (!$data || !isset($data['data'])) {
    echo "<div class='alert alert-warning text-center mt-4'>
            Report not found with ID: {$id}
          </div>";
    include "footer.php";
    exit;
}

$report = $data['data'];
?>

<style>
    .mt-4 {
        position: relative;
        justify-content: center;
    }
</style>

<body>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Edit Daily Weapon Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Workshop Service Department</li>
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

                <!-- Form Section -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Update Daily Report</h4>
                            </div>

                            <div class="card-body">
                                <form action="Controller/check_updateDailyReport.php" method="post">

                                    <!-- Hidden ID -->
                                    <input type="hidden" name="id" value="<?php echo $report['id']; ?>">

                                    <div class="row">

                                        <!-- Date -->
                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">Date</label>
                                            <input type="date" class="form-control" name="date"
                                                value="<?php echo $report['date']; ?>" required>
                                        </div>

                                        <!-- Weapon Name -->
                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">Weapon Name</label>
                                            <select class="form-select" name="weapon_name" required>
                                                <option value="">-- Select Weapon Name --</option>

                                                <?php
                                                // Fetch all weapon names
                                                $curl = curl_init();
                                                curl_setopt_array($curl, array(
                                                    CURLOPT_URL => $base_url . '/api/workshop/getAll',
                                                    CURLOPT_RETURNTRANSFER => true,
                                                    CURLOPT_CUSTOMREQUEST => 'POST',
                                                ));
                                                $res = curl_exec($curl);
                                                curl_close($curl);

                                                $result = json_decode($res, true);

                                                if ($result && isset($result['data'])) {
                                                    foreach ($result['data'] as $item) {
                                                        $weapon = trim($item['weaponName']);
                                                        $selected = ($weapon == $report['weaponName']) ? "selected" : "";
                                                        echo "<option value='$weapon' $selected>$weapon</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Previous Count -->
                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">Previous Balance Count</label>
                                            <input type="number" class="form-control" name="previous_count"
                                                value="<?php echo $report['previousBalanceCount']; ?>" required>
                                        </div>

                                        <!-- Received Count -->
                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">Received Count</label>
                                            <input type="number" class="form-control" name="received_count"
                                                value="<?php echo $report['receivedCount']; ?>" required>
                                        </div>

                                        <!-- Issued Count -->
                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">Issued Weapon Count</label>
                                            <input type="number" class="form-control" name="issued_weapon_count"
                                                value="<?php echo $report['issuedWeaponCount']; ?>" required>
                                        </div>

                                        <!-- Balanced Count -->
                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">Balanced Weapon Count</label>
                                            <input type="number" class="form-control" name="balanced_weapon_count"
                                                value="<?php echo $report['balancedWeaponCount']; ?>" required>
                                        </div>

                                        <!-- Remark -->
                                        <div class="col-md-12 mt-3">
                                            <label class="form-label">Remark</label>
                                            <textarea class="form-control" name="remark" rows="3" required><?php
                                                                                                            echo htmlspecialchars($report['remark']);
                                                                                                            ?></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                                <button type="submit" name="submit" class="btn btn-warning">Update</button>
                                                <a href="daily_report.php" class="btn btn-secondary">Cancel</a>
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