<?php
include "header.php";

// Fetch workshop short weapons using cURL
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/getByWeaponTypeShort',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));
$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
$weapons = isset($data['data']) ? $data['data'] : [];

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = intval(base64_decode($_GET['delete_id']));
    $payload = json_encode(["id" => $delete_id]);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/shot-weapon/delete',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));
    $delete_response = curl_exec($curl);
    curl_close($curl);

    $delete_result = json_decode($delete_response, true);

    if (isset($delete_result['status']) && $delete_result['status'] == 'success') {
        $_SESSION['success_status'] = "Record deleted successfully!";
    } else {
        $_SESSION['error_status'] = "Delete failed!";
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Short Weapon List</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Workshop Service Department</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Messages -->
            <?php if (isset($_SESSION['success_status'])): ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index:1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show">
                        <strong>✅</strong> <?= $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php elseif (isset($_SESSION['error_status'])): ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index:1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show">
                        <strong>⚠️</strong> <?= $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif;
            unset($_SESSION['success_status'], $_SESSION['error_status']); ?>

            <!-- Weapon Table -->
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h5 class="card-title mb-0 flex-grow-1 text-white">Short Weapon Report</h5>
                    <!-- <div>
                        <a href="short_weapon_register.php" class="btn btn-primary text-white">Add Weapon Name</a>
                    </div> -->
                </div>

                <div class="card-body">
                    <table id="buttons-datatables" class="display table table-bordered table-striped" style="width:100%;">
                        <thead class="text-center bg-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Weapon Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($weapons) && is_array($weapons)):
                                $counter = 1; // initialize counter
                                foreach ($weapons as $row):
                                    $encrypted_id = base64_encode($row['id']); ?>
                                    <tr class="text-center">
                                        <td><?= $counter++; ?></td> <!-- auto increment -->
                                        <td><?= htmlspecialchars($row['weaponName']); ?></td>
                                        <td><?= htmlspecialchars($row['status']); ?></td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-danger">No weapons found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>


            </div>
        </div>
    </div>

    <script>
        // Auto-hide the alert after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('sessionAlert');
            if (alert) bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 3000);
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>


    <?php include "footer.php"; ?>