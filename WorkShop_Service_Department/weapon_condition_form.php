<?php
include "header.php";
// include 'config.php';

// Fetch weapon data from API using cURL
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/getAll', // ensure http:// is added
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

// Decode JSON response
$data = json_decode($response, true);
$weaponData = $data['data'] ?? [];

// Extract unique weapon names (to avoid duplicates)
$weaponNames = [];
foreach ($weaponData as $item) {
    if (!in_array($item['weaponName'], $weaponNames)) {
        $weaponNames[] = $item['weaponName'];
    }
}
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
                        <h4 class="mb-sm-0">Add Weapon Condition Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Workshop Service Department</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✅</strong> <?php echo $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>⚠️</strong> <?php echo $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>


            <!-- Weapon Condition Form -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Add Weapon Condition Report</h4>
                        </div>
                        <div class="card-body">
                            <form action="Controller/check_weapon_condition.php" method="post" >
                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        <label for="date" class="form-label">Date</label>
                                        <input type="date" class="form-control" id="date" name="date" required>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label for="weapon_name" class="form-label">
                                            Weapon Name (<a href="add_weapon_index.php">Add Weapon Name</a>)
                                        </label>
                                        <select class="form-select" name="weapon_name" id="weapon_name" required>
                                            <option value="">-- Select Weapon Name --</option>
                                            <?php foreach ($weaponNames as $weaponName): ?>
                                                <option value="<?php echo htmlspecialchars($weaponName); ?>">
                                                    <?php echo htmlspecialchars($weaponName); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label for="description" class="form-label">Remark</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter Remark" required></textarea>
                                    </div>

                                    <!-- Dynamic Table -->
                                    <div class="field_wrapper mt-4">
                                        <div class="table-responsive">
                                            <table class="table" id="dynamic_field">
                                                <tr>
                                                    <td>
                                                        <label for="butt_no" class="form-label">Butt No</label>
                                                        <input type="text" class="form-control" name="butt_no[]" required>
                                                    </td>
                                                    <td>
                                                        <label for="manufacture_no" class="form-label">Manufacturer No</label>
                                                        <input type="text" class="form-control" name="manufacture_no[]" required>
                                                    </td>
                                                    <td>
                                                        <label for="weapon_condition" class="form-label">Weapon Condition</label>
                                                        <select class="form-select" name="weapon_condition[]" required>
                                                            <option value="">-- Select Condition --</option>
                                                            <option value="Good">Good</option>
                                                            <option value="Bad">Bad</option>
                                                            <option value="Average">Average</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <button type="button" name="add" id="add" class="btn btn-success mt-4">Add More</button>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" name="submit" class="btn btn-primary">Save & Add new</button>
                                        <button type="submit" name="submit" class="btn btn-success">Submit</button>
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

<!-- Dynamic Field Script -->
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        var i = 1;
        $('#add').click(function() {
            i++;
            $('#dynamic_field').append(`
           <tr id="row${i}" class="dynamic-added">
               <td><input type="text" class="form-control" name="butt_no[]" required></td>
               <td><input type="text" class="form-control" name="manufacture_no[]" required></td>
               <td>
                   <select class="form-select" name="weapon_condition[]" required>
                       <option value="">-- Select Condition --</option>
                       <option value="Good">Good</option>
                       <option value="Bad">Bad</option>
                       <option value="Average">Average</option>
                   </select>
               </td>
               <td><button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove">X</button></td>
           </tr>
       `);
        });

        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            $('#row' + button_id + '').remove();
        });
    });
</script>


<script>
    // Auto-hide the alert after 3 seconds (3000ms)
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>


<?php include "footer.php"; ?>