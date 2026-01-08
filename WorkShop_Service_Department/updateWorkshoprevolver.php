<?php
// ✅ Validate POST first
if (!isset($_POST['revolver_id'])) {
    echo "<script>
        alert('No Revolver Repair ID received');
        window.location.href='revolver_add_list.php';
    </script>";
    exit;
}

$decoded_id = base64_decode($_POST['revolver_id'], true);

if (!$decoded_id || !is_numeric($decoded_id)) {
    echo "<script>
        alert('Invalid Revolver Repair ID');
        window.location.href='revolver_add_list.php';
    </script>";
    exit;
}

$decoded_id = (int)$decoded_id;

// ✅ Include header AFTER validation
include "header.php";

// ===============================
// Fetch Revolver Repair by ID
// ===============================
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/revolverReport/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['id' => $decoded_id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    CURLOPT_TIMEOUT => 10
));

$response = curl_exec($curl);

if (curl_errno($curl)) {
    curl_close($curl);
    echo "<script>
        alert('API Connection Error');
        window.location.href='revolver_add_list.php';
    </script>";
    exit;
}

curl_close($curl);

$data = json_decode($response, true);

if (!isset($data['code']) || $data['code'] != 200 || empty($data['data'])) {
    echo "<script>
        alert('Revolver Repair Record not found');
        window.location.href='revolver_add_list.php';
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
                                <li class="breadcrumb-item active">Revolver Repair Report</li>
                                <li class="breadcrumb-item active">Update Revolver Repair</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ Session Alerts -->
            <?php if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index:1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show">
                        <strong>✅</strong> <?= $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index:1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show">
                        <strong>⚠️</strong> <?= $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status'], $_SESSION['error_status']); ?>

            <!-- ✅ Form Card -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="card-title mb-0 text-white">Edit Revolver Repair</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="Controller/update_revolver_report.php">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($sparePartData['id']); ?>">

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label>Date</label>
                                        <input type="date" name="date" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['date']); ?>" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Revolver Repair Name</label>
                                        <input type="text" name="revolverRepairName" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['revolverRepairName']); ?>" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Butt No</label>
                                        <input type="text" name="buttNo" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['buttNo']); ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Manufacturer No</label>
                                        <input type="text" name="manufacturerNo" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['manufacturerNo']); ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Department Location</label>
                                        <input type="text" name="departmentLocation" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['departmentLocation']); ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Preservation Report</label>
                                        <input type="text" name="preservationReport" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['preservationReport']); ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Quarterly Report</label>
                                        <input type="text" name="quarterlyReport" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['quarterlyReport']); ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Annual Report</label>
                                        <input type="text" name="annualReport" class="form-control"
                                            value="<?= htmlspecialchars($sparePartData['annualReport']); ?>">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label>Remark</label>
                                        <textarea name="remark" class="form-control"><?= htmlspecialchars($sparePartData['remark']); ?></textarea>
                                    </div>

                                    <div class="col-12 text-center mt-3">
                                        <button type="submit" name="update_revolver" class="btn btn-warning me-2">
                                            Update
                                        </button>
                                        <a href="add_sparepart_report.php" class="btn btn-secondary">
                                            Cancel
                                        </a>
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
    setTimeout(() => {
        const alert = document.getElementById('sessionAlert');
        if (alert) {
            bootstrap.Alert.getOrCreateInstance(alert).close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>