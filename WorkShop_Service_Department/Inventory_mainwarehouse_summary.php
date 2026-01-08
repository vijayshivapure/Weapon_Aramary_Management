<?php
include "header.php";

// ------------------------------
// Fetch Warehouse Records via API
// ------------------------------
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
                                <li class="breadcrumb-item active">Warehouse</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center bg-primary">
                        <h5 class="card-title mb-0 text-white">Warehouse Records</h5>
                    </div>

                    <!-- Filter Form -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card-body">
                                <form class="needs-validation " novalidate method="post">
                                    <div class="d-flex" style="gap:20px;">
                                        <div class="col-md-2 mt-3">
                                            <label for="startDate" class="form-label mx-3" style="color:grey;">Start Date:</label>
                                            <input type="date" class="form-control mx-3" id="startDate" name="startDate" required>
                                        </div>
                                        <div class="col-md-2 mt-3 ml-5">
                                            <label for="endDate" class="form-label" style="color:grey;">End Date:</label>
                                            <input type="date" class="form-control" id="endDate" name="endDate" required>
                                        </div>
                                        <div class="col-md-2 ml-3 mt-4" style="margin-top: 2.6rem !important;">
                                            <button type="submit" id="submitButton" class="btn btn-primary report" style="color:white">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr. No.</th>

                                        <th>Weapon ID</th>
                                        <th>Weapon Name</th>
                                        <th>Spare Part ID</th>
                                        <th>Spare Part Name</th>
                                        <th>Total Quantity</th>
                                        <th>Received Quantity</th>
                                        <th>Balance Quantity</th>
                                        <th>Returned Quantity</th>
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
                                            $balanceQuantity = htmlspecialchars($row['balanceQuantity'] ?? '-');
                                            $returnedQuantity = htmlspecialchars($row['returnedQuantity'] ?? '0');
                                            $distributedQuantity = htmlspecialchars($row['distributedQuantity'] ?? '0');
                                            $availableQuantity = htmlspecialchars($row['availableQuantity'] ?? '0');


                                            echo "<tr>
            <td>{$sr}</td>

            <td>{$weaponId}</td>
            <td>{$weaponName}</td>
            <td>{$sparePartId}</td>
            <td>{$sparePartName}</td>
            <td>{$totalQuantity}</td>
            <td>{$receivedQuantity}</td>
            <td>{$balanceQuantity}</td>
            <td>{$returnedQuantity}</td>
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

<?php
include "footer.php";
?>