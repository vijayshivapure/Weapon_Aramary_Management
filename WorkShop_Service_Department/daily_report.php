<?php
include "header.php";

// ===================== DELETE OPERATION (POST – NO URL) =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_daily_id'])) {

    $delete_id = (int) base64_decode($_POST['delete_daily_id']);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/workshop/weapon-daily/delete',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(["id" => $delete_id]),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));


    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if (curl_errno($curl)) {
        $_SESSION['error_status'] = "cURL Error: " . curl_error($curl);
        curl_close($curl);
    } else {
        curl_close($curl);
        $deleteResponse = json_decode($response, true);

        if (
            $httpCode === 200 &&
            isset($deleteResponse['code']) &&
            $deleteResponse['code'] == 200
        ) {
            $_SESSION['success_status'] = "Spare part deleted successfully!";
        } else {
            $_SESSION['error_status'] =
                $deleteResponse['message'] ?? "Failed to delete spare part.";
        }
    }
}


// -------------------- FETCH ALL RECORDS --------------------
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/weapon-daily/getAll',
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

$data = json_decode($response, true);

?>

<style>
    .report a {
        color: white;
    }
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">


            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Weapon Daily Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Weapon Daily Report</li>
                                <li class="breadcrumb-item active">Weapon Daily Report</li>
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


            <!-- Table -->
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center bg-primary">
                        <h5 class="card-title mb-0 flex-grow-1 text-white">Add Daily Report</h5>
                        <div>
                            <a href="Add_daily_report.php" class="btn btn-info text-white">Add Daily Report</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr.No.</th>
                                        <th>Action</th>
                                        <th>Date</th>
                                        <th>Weapon Name</th>
                                        <th>Previous Count</th>
                                        <th>Received</th>
                                        <th>Issued</th>
                                        <th>Balanced</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($data['data'])) {
                                        $sr = 1;
                                        foreach ($data['data'] as $row) {

                                            $encrypted_id = base64_encode($row['id']);
                                    ?>
                                            <tr>
                                                <td><?= $sr ?></td>
                                                <td>
                                                    <div class="btn-group">

                                                        <!-- VIEW -->
                                                        <form action="view_dailyReport.php" method="post" style="display:inline;">
                                                            <input type="hidden" name="daily_id" value="<?= $encrypted_id ?>">
                                                            <button type="submit" class="btn btn-success btn-sm me-2">
                                                                View
                                                            </button>
                                                        </form>

                                                        <!-- UPDATE -->
                                                        <form action="update_daily_report.php" method="post" style="display:inline;">
                                                            <input type="hidden" name="daily_id" value="<?= $encrypted_id ?>">
                                                            <button type="submit" class="btn btn-warning btn-sm me-2">
                                                                Update
                                                            </button>
                                                        </form>

                                                        <!-- DELETE -->
                                                        <form method="post" class="delete-form" style="display:inline;">
                                                            <input type="hidden" name="delete_daily_id" value="<?= base64_encode($row['id']) ?>">
                                                            <button type="button" class="btn btn-danger btn-sm delete-btn">
                                                                Delete
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                                <td><?= date('d/m/y', strtotime($row['date'])) ?></td>
                                                <td><?= htmlspecialchars($row['weaponName']) ?></td>
                                                <td><?= htmlspecialchars($row['previousBalanceCount']) ?></td>
                                                <td><?= htmlspecialchars($row['receivedCount']) ?></td>
                                                <td><?= htmlspecialchars($row['issuedWeaponCount']) ?></td>
                                                <td><?= htmlspecialchars($row['balancedWeaponCount']) ?></td>
                                                <td><?= htmlspecialchars($row['remark']) ?></td>


                                            </tr>
                                        <?php
                                            $sr++;
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="9" class="text-danger text-center">No records found</td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>

                            </table>
                        </div>
                    </div><!-- end card-body -->
                </div><!-- end card -->
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {

            const form = this.closest('.delete-form');

            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this record!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // ✅ submit only after confirmation
                }
            });
        });
    });
</script>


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