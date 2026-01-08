<?php
include "header.php";

/* =========================
   HANDLE DELETE (NO OUTPUT)
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['revolver_id'])) {

    $decoded_id = base64_decode($_POST['revolver_id']);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://localhost:8080/api/workshop/revolverReport/delete',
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
            $_SESSION['success_status'] = "Revolver deleted successfully!";
        } else {
            $_SESSION['error_status'] =
                $deleteResponse['message'] ?? "Failed to delete Revolver.";
        }
    }
}






// Fetch API data
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/revolverReport/getAll',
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
?>


<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Workshop Service Department</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Add Weapon Report</li>
                                <li class="breadcrumb-item active">Add Weapon name</li>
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
            <div class="card">
                <div class="card-header d-flex align-items-center bg-primary">
                    <h4 class="text-white">Revolver Reports</h4>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="text-center bg-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Actions</th>
                                <th>Revolver Repair Name</th>
                                <th>Butt No</th>
                                <th>Manufacturer No</th>
                                <th>Department Location</th>
                                <th>Preservation Report</th>
                                <th>Quarterly Report</th>
                                <th>Annual Report</th>
                                <th>Remark</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = json_decode($response, true);
                            if (!empty($data['data'])) {
                                $srNo = 1;
                                foreach ($data['data'] as $row) {
                                    $encryptedName = base64_encode($row['revolverRepairName']);
                            ?>
                                    <tr>
                                        <td><?php echo $srNo++; ?></td>
                                        <td style="display: flex; gap: 8px; justify-content: center;">

                                            <!-- DELETE -->
                                            <form method="post" class="delete-form" style="display:inline;">
                                                <input type="hidden" name="revolver_id" value="<?= base64_encode($row['id']) ?>">
                                                <button type="button" class="btn btn-danger btn-sm delete-btn">
                                                    Delete
                                                </button>
                                            </form>

                                            <!-- UPDATE -->
                                            <form action="updateWorkshoprevolver.php" method="post" style="display:inline;">
                                                <input type="hidden" name="revolver_id" value="<?= base64_encode($row['id']) ?>">
                                                <button type="submit" class="btn btn-warning btn-sm">
                                                    Update
                                                </button>
                                            </form>

                                            <!-- VIEW -->
                                            <form action="viewWorkshoprevolver.php" method="post" style="display:inline;">
                                                <input type="hidden" name="revolver_id" value="<?= base64_encode($row['id']) ?>">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    View
                                                </button>
                                            </form>
                                        </td>
                                        <td><?php echo $row['revolverRepairName']; ?></td>
                                        <td><?php echo $row['buttNo']; ?></td>
                                        <td><?php echo $row['manufacturerNo']; ?></td>
                                        <td><?php echo $row['departmentLocation']; ?></td>
                                        <td><?php echo $row['preservationReport']; ?></td>
                                        <td><?php echo $row['quarterlyReport']; ?></td>
                                        <td><?php echo $row['annualReport']; ?></td>
                                        <td><?php echo $row['remark']; ?></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-center'>Data Not Available</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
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
                    form.submit();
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