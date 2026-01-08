<?php
include "header.php";

// -------------------------------
// Fetch Warehouse Records via API
// -------------------------------
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://localhost:8080/workshop/warehouse/list',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST', // Your API expects POST
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);

if ($response === false) {
    die("cURL Error: " . curl_error($curl));
}

curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);
$warehouseData = $data['data'] ?? [];

?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Warehouse Inventory Report</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inventory Management</li>
                                <li class="breadcrumb-item active">inward</li>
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


            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center bg-primary">
                        <h5 class="card-title mb-0 flex-grow-1 text-white">Inward WareHouse Records</h5>
                        <div>
                            <button id="addRow" class="btn btn-info text-white">
                                <a href="Add_inventary_inward.php" class="nav-link" data-key="t-starter">Add Inward</a>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Action</th>

                                        <th>Weapon ID</th>
                                        <th>Weapon Name</th>
                                        <th>Spare Part ID</th>
                                        <th>Spare Part Name</th>
                                        <th>Total Quantity</th>
                                        <th>Received Quantity</th>
                                        <!-- <th>Balance Quantity</th> -->
                                        <!-- <th>Returned Quantity</th> -->
                                        <th>Distributed Quantity</th>
                                        <th>Available Quantity</th>
                                        <th>Weapon Type</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($warehouseData)) {
                                        $sr = 1;
                                        foreach ($warehouseData as $row) {
                                            $weaponId = htmlspecialchars($row['weaponId'] ?? '');
                                            $sparePartId = htmlspecialchars($row['sparePartId'] ?? '');
                                            $weaponType = htmlspecialchars($row['weaponType'] ?? '-');
                                            $weaponName = htmlspecialchars($row['weaponName'] ?? '-');
                                            $sparePartName = htmlspecialchars($row['sparePartName'] ?? '-');
                                            $totalQuantity = htmlspecialchars($row['totalQuantity'] ?? '0');
                                            $receivedQuantity = htmlspecialchars($row['receivedQuantity'] ?? '0');
                                            $distributedQuantity = htmlspecialchars($row['distributedQuantity'] ?? '0');
                                            $availableQuantity = htmlspecialchars($row['availableQuantity'] ?? '0');


                                            echo "<tr>
                                                <td>{$sr}</td>
                                                <td>
                                                    <form action='inventary_inward_report.php' method='POST'>
                                                        <input type='hidden' name='weapon_id' value='{$weaponId}'>
                                                        <input type='hidden' name='sparepart_id' value='{$sparePartId}'>
                                                        <button type='submit' class='btn btn-success btn-sm'>View</button>
                                                    </form>
                                                </td>
                                                <td>{$weaponId}</td>
                                                <td>{$weaponName}</td>
                                                <td>{$sparePartId}</td>
                                                <td>{$sparePartName}</td>
                                                <td>{$totalQuantity}</td>
                                                <td>{$receivedQuantity}</td>
                                                <td>{$distributedQuantity}</td>
                                                <td>{$availableQuantity}</td>
                                                <td>{$weaponType}</td>
                                            </tr>";

                                            $sr++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='15' class='text-center text-danger'>No warehouse records found.</td></tr>";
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

<?php
include "footer.php";
?>