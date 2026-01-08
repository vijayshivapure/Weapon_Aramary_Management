<?php
include "header.php";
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

                <!-- Page Title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Add Daily Weapon</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Weapon Daily Report</li>
                                    <li class="breadcrumb-item active">Add Daily Weapon</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alert messages -->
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
                            <div class="card-header d-flex align-items-center bg-primary">
                                <h4 class="card-title mb-0 text-white">Add Daily Report</h4>
                            </div>
                            <div class="card-body">
                                <form action="Controller/check_daily_report_form.php" method="post" enctype="multipart/form-data">
                                    <div class="row">

                                        <!-- Date -->
                                        <div class="col-md-6 mt-3">
                                            <label for="date" class="form-label">Date</label>
                                            <input type="date" class="form-control" id="date" name="date" required>
                                        </div>

                                        <!-- Weapon Name Dropdown -->
                                        <div class="col-md-6 mt-3">
                                            <label for="weapon_name" class="form-label">
                                                Weapon Name (<a href="add_weapon_index.php">Add Weapon Name</a>)
                                            </label>
                                            <select class="form-select" name="weapon_name" id="weapon_name" required>
                                                <option value="">-- Select Weapon Name --</option>
                                                <?php
                                                // Fetch weapon data via API
                                                $curl = curl_init();
                                                curl_setopt_array($curl, array(
                                                    CURLOPT_URL => $base_url . '/api/workshop/getAll',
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

                                                if ($response) {
                                                    $result = json_decode($response, true);
                                                    if ($result && isset($result['data'])) {
                                                        $weaponNames = [];
                                                        foreach ($result['data'] as $item) {
                                                            $weaponName = trim($item['weaponName']);
                                                            if ($weaponName && !in_array($weaponName, $weaponNames)) {
                                                                $weaponNames[] = $weaponName;
                                                                echo '<option value="' . htmlspecialchars($weaponName) . '">' . htmlspecialchars($weaponName) . '</option>';
                                                            }
                                                        }
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Previous Count -->
                                        <div class="col-md-6 mt-3">
                                            <label for="previous_count" class="form-label">Previous Balance Count</label>
                                            <input type="number" class="form-control" id="previous_count" name="previous_count" placeholder="Enter Previous Count" required>
                                        </div>

                                        <!-- Received Count -->
                                        <div class="col-md-6 mt-3">
                                            <label for="received_count" class="form-label">Received Count</label>
                                            <input type="number" class="form-control" id="received_count" name="received_count" placeholder="Enter Received Count" required>
                                        </div>

                                        <!-- Issued Count -->
                                        <div class="col-md-6 mt-3">
                                            <label for="issued_weapon_count" class="form-label">Issued Weapon Count</label>
                                            <input type="number" class="form-control" id="issued_weapon_count" name="issued_weapon_count" placeholder="Enter Issued Count" required>
                                        </div>

                                        <!-- Balanced Count -->
                                        <div class="col-md-6 mt-3">
                                            <label for="balanced_weapon_count" class="form-label">Balanced Weapon Count</label>
                                            <input type="number" class="form-control" id="balanced_weapon_count_input" name="balanced_weapon_count" placeholder="Enter Balanced Weapon Count" required>
                                        </div>

                                        <!-- Remark -->
                                        <div class="col-md-6 mt-3">
                                            <label for="remark" class="form-label">Remark</label>
                                            <textarea class="form-control" id="remark" name="remark" placeholder="Enter Remark" rows="3" required></textarea>
                                        </div>

                                        <!-- Submit -->
                                        <div class="row mt-4">
                                            <div class="col-md-12 d-flex justify-content-center">
                                                <!-- Save & Continue Button -->
                                                <button type="button" onclick="window.history.back()" class="btn btn-success me-2">Back</button>

                                                <!-- Submit Button -->
                                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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