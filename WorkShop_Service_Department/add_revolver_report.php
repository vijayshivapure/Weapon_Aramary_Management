<?php
include "header.php";

// ================== CURL REQUEST ==================
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => "http://localhost:8080/api/revolver-repair-depart/all",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "POST"
));

$response = curl_exec($curl);
curl_close($curl);

// Decode response
$result = json_decode($response, true);

// Extract data safely
$items = isset($result['data']) && is_array($result['data']) ? $result['data'] : [];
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Revolver Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Revolver Report</li>
                                <li class="breadcrumb-item active">Add Revolver Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success and Error Messages -->
            <?php
            if (isset($_SESSION['success_status'])) {
            ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['success_status']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="Close"></button>
                </div>

            <?php
            } elseif (isset($_SESSION['error_status'])) {
            ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['error_status']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="Close"></button>
                </div>
            <?php
            }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>
            <!-- Ends Here -->

            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h4 class="text-white">Add Revolver Report</h4>
                </div>
                <div class="card-body">

                    <form action="Controller/check_add_revolver_report.php" method="post">

                        <div class="row">

                            <div class="col-md-6 mt-3">
                                <label>Date</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>

                            <!-- ===================== DROPDOWN FIELD ===================== -->
                            <div class="col-md-6 mt-3">
                                <label>Revolver Repair Name</label>
                                <select class="form-control" name="revolver_name" required>
                                    <option value="">-- Select Repair Name --</option>

                                    <?php foreach ($items as $item): ?>
                                        <?php
                                        $repairName = $item['revolverRepairName'] ?? "Unknown";
                                        ?>
                                        <option value="<?= htmlspecialchars($repairName) ?>">
                                            <?= htmlspecialchars($repairName) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>
                            <!-- ============================================================ -->

                            <div class="col-md-6 mt-3">
                                <label>Butt No</label>
                                <input type="text" class="form-control" name="butt_no" placeholder="Enter Butt No" required>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label>Manufacturer No</label>
                                <input type="text" class="form-control" name="manufacturer_no" placeholder="Enter Manufacturer No" required>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label>Department Location</label>
                                <input type="text" class="form-control" name="department_location" placeholder="Enter Department Location" required>
                            </div>

                            <div class="col-md-12 mt-3">
                                <label>Preservation Report</label>
                                <textarea class="form-control" name="preservation_report" rows="2" required></textarea>
                            </div>

                            <div class="col-md-12 mt-3">
                                <label>Quarterly Report</label>
                                <textarea class="form-control" name="quarterly_report" rows="2" required></textarea>
                            </div>

                            <div class="col-md-12 mt-3">
                                <label>Annual Report</label>
                                <textarea class="form-control" name="annual_report" rows="2" required></textarea>
                            </div>

                            <div class="col-md-12 mt-3">
                                <label>Remark</label>
                                <textarea class="form-control" name="remark" rows="2" required></textarea>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-success">Save & Add New</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>


<!-- EXISTING AJAX & TOTAL CALCULATIONS UNTOUCHED -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    });
</script>

<?php include "footer.php"; ?>