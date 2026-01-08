<?php
include "header.php";

// ========================= DELETE FUNCTIONALITY (POST – NO REDIRECT) =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_revolver_id'])) {

    $decoded_id = base64_decode($_POST['delete_revolver_id']);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/revolver-repair-depart/delete',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode([
            "id" => (int)$decoded_id
        ]),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        $_SESSION['error_status'] = "cURL Error: " . $err;
    } else {
        $deleteResponse = json_decode($response, true);

        if (isset($deleteResponse['code']) && $deleteResponse['code'] == 200) {
            $_SESSION['success_status'] = "Revolver Repair record deleted successfully!";
        } else {
            $_SESSION['error_status'] =
                $deleteResponse['message'] ?? "Failed to delete Revolver Repair record.";
        }
    }
}



// ========================= FETCH DATA =========================
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/revolver-repair-depart/all',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
));
$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
$records = $data['data'] ?? [];
?>


<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Revolver Repair Department</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data</li>
                                <li class="breadcrumb-item active">Add Revolver Repair Department</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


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

            <!-- Table Content -->
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h5 class="card-title mb-0 flex-grow-1 text-white">Revolver Repair Report</h5>
                    <div>
                        <button id="addRow" class="btn btn-info">
                            <a href="add_revolver_repair_name.php" class="nav-link text-white" data-key="t-starter">Add Revolver Repair Name</a>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Sr No.</th>
                                    <th class="text-center">Action</th>
                                    <th class="text-center">Revolver Repair Name</th>
                                    <th class="text-center">Status</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($records)) {
                                    $srNo = 1;
                                    foreach ($records as $row) {
                                        $id = $row['id'];
                                        $encrypted_id = base64_encode($id);
                                        $revolverName = !empty($row['revolverRepairName']) ? $row['revolverRepairName'] : '<em>Not Provided</em>';
                                ?>
                                        <tr id="row-<?= $id; ?>">
                                            <td class="text-center"><?= $srNo++; ?></td>
                                            <td class="text-center">

                                                <!-- DELETE -->
                                                <form method="post" style="display:inline;"
                                                    onsubmit="return confirm('Are you sure you want to delete this record?');">

                                                    <input type="hidden" name="delete_revolver_id"
                                                        value="<?= base64_encode($row['id']) ?>">

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Delete
                                                    </button>
                                                </form>

                                                <!-- UPDATE -->
                                                <form action="update_revolver_repair_name.php" method="post" style="display:inline;">
                                                    <input type="hidden" name="revolver_id"
                                                        value="<?= base64_encode($row['id']) ?>">
                                                    <button type="submit" class="btn btn-warning btn-sm">
                                                        Update
                                                    </button>
                                                </form>

                                                <!-- VIEW -->
                                                <form action="view_revolverRepairByid.php" method="post" style="display:inline;">
                                                    <input type="hidden" name="revolver_id"
                                                        value="<?= base64_encode($row['id']) ?>">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        View
                                                    </button>
                                                </form>

                                            </td>
                                            <td class="text-center"><?= $revolverName; ?></td>
                                            <td class="text-center"><?= $row['status']; ?></td>


                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center text-danger'>No data available</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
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