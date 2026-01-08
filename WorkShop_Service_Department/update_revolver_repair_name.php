<?php
include "header.php";

// ===================== VALIDATE ID (POST ONLY) =====================
if (!isset($_POST['revolver_id'])) {
    echo "<script>alert('No ID provided'); window.location.href='revolver_repair_index.php';</script>";
    exit;
}

$id = (int) base64_decode($_POST['revolver_id']);

// ===================== FETCH DATA FROM API =====================
$curl = curl_init();

$postData = json_encode([
    "id" => $id
]);

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/revolver-repair-depart/getById',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $postData,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);

if (curl_errno($curl)) {
    die("<div class='text-danger'>cURL Error: " . curl_error($curl) . "</div>");
}

curl_close($curl);

// ===================== VALIDATE API RESPONSE =====================
$data = json_decode($response, true);

if (!$data || ($data['code'] ?? 0) != 200 || empty($data['data'])) {
    die("<div class='text-center text-danger mt-5'>Error fetching data from API or no data found!</div>");
}

$revolverData = $data['data'];

// Extract values
$revolverName = $revolverData['revolverRepairName'] ?? '';
$status       = $revolverData['status'] ?? '';
$id            = $revolverData['id'] ?? $id;
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- PAGE HEADER -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Workshop Service Department</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data</li>
                                <li class="breadcrumb-item">
                                    <a href="revolver_repair_index.php">Revolver Repair</a>
                                </li>
                                <li class="breadcrumb-item active">Update</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ALERTS -->
            <?php
            if (isset($_SESSION['success_status'])) { ?>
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
            unset($_SESSION['success_status'], $_SESSION['error_status']);
            ?>

            <!-- FORM CARD -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Update Revolver Repair</h4>
                        </div>

                        <div class="card-body">
                            <form action="Controller/check_update_revolver_repair_name.php" method="post">

                                <div class="row">
                                    <!-- Revolver Name -->
                                    <div class="col-md-6 mt-3">
                                        <label for="revolver_name" class="form-label">Revolver Repair Name</label>
                                        <input type="text"
                                            id="revolver_name"
                                            name="revolver_name"
                                            class="form-control"
                                            value="<?= htmlspecialchars($revolverName); ?>"
                                            required>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6 mt-3">
                                        <label for="status_name" class="form-label">Status</label>
                                        <select class="form-select" name="status_name" id="status_name" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="Active" <?= ($status === "Active") ? 'selected' : ''; ?>>Active</option>
                                            <option value="Inactive" <?= ($status === "Inactive") ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>

                                    <!-- Hidden ID -->
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
                                </div>

                                <!-- ACTION BUTTONS -->
                                <div class="text-center mt-4">
                                    <button type="submit"
                                        name="update_revolver"
                                        class="btn btn-warning">
                                        Update
                                    </button>

                                    <a href="revolver_repair_index.php"
                                        class="btn btn-secondary">
                                        Cancel
                                    </a>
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
    // Auto-hide alert after 3 seconds
    setTimeout(function() {
        const alert = document.getElementById('sessionAlert');
        if (alert) {
            bootstrap.Alert.getOrCreateInstance(alert).close();
        }
    }, 3000);
</script>

<?php include "footer.php"; ?>