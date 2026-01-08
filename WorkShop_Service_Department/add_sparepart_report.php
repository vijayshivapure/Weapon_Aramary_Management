<?php
include "header.php";

// ========================= DELETE FUNCTIONALITY (POST – NO REDIRECT) =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_sparepart_id'])) {

    $decoded_id = base64_decode($_POST['delete_sparepart_id'], true);

    // Validate decoded ID
    if (!$decoded_id || !is_numeric($decoded_id)) {
        $_SESSION['error_status'] = "Invalid spare part ID.";
    } else {

        $payload = json_encode([
            "id" => (int)$decoded_id
        ]);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://localhost:8080/api/workshop/sparepart/delete', // ✅ FIXED
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST', // ✅ POST (as per your API)
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
            CURLOPT_TIMEOUT => 10,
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

    // ❌ No redirect (same behavior as your current code)
}



// ========================= FETCH DATA FROM API =========================
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/api/workshop/sparepart/getAll', // ✅ FIXED
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',   // ✅ POST as per your API
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
    CURLOPT_TIMEOUT => 10,
));

$response = curl_exec($curl);

if (curl_errno($curl)) {
    echo "cURL Error: " . curl_error($curl);
    exit;
}

curl_close($curl);

$data = json_decode($response, true);

?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- PAGE TITLE -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Spare Part Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data</li>
                                <li class="breadcrumb-item active">Spare Part Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ALERTS -->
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

        <!-- ========================= SPARE PART TABLE ========================= -->
        <div class="card">
            <div class="card-header d-flex align-items-center bg-primary">
                <h5 class="card-title mb-0 flex-grow-1 text-white">Spare Part List</h5>
                <div>
                    <button class="btn btn-info">
                        <a href="add_sparepart_name.php" class="nav-link text-white">Add Spare Part</a>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <table id="buttons-datatables" class="display table table-bordered" style="width:100%;">
                    <thead>
                        <tr class="text-center">
                            <th>Sr. No</th>
                            <th>Action</th>
                            <th>Spare Part Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if (!empty($data['data']) && is_array($data['data'])) {
                            $srNo = 1;
                            foreach ($data['data'] as $row) {
                                $encodedId = base64_encode($row['id']);
                        ?>
                                <tr class="text-center">
                                    <td><?= $srNo++ ?></td>
                                    <td>

                                        <form method="post" class="delete-form" style="display:inline;">
                                            <input type="hidden" name="delete_sparepart_id"
                                                value="<?= base64_encode($row['id']) ?>">

                                            <button type="button" class="btn btn-danger btn-sm delete-btn">
                                                Delete
                                            </button>
                                        </form>

                                        <!-- UPDATE (POST) -->
                                        <form action="update_spare_part.php" method="post" style="display:inline;">
                                            <input type="hidden" name="spare_part_id"
                                                value="<?= base64_encode($row['id']) ?>">
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                Update
                                            </button>
                                        </form>

                                        <form action="view_spartPartBYid.php" method="post" style="display:inline;">
                                            <input type="hidden" name="spare_part_id"
                                                value="<?= base64_encode($row['id']) ?>">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                View
                                            </button>
                                        </form>
                                    </td>
                                    <td><?= htmlspecialchars($row['sparePartName']) ?></td>
                                    <td><?= htmlspecialchars($row['status']) ?></td>

                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="4" class="text-center">No spare parts found</td>
                            </tr>
                        <?php } ?>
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