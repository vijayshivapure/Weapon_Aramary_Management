<?php
include "header.php";

// --- Fetch weapon types and names from API ---
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/getAll',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
$weapons = [];

if (isset($data['data'])) {
    foreach ($data['data'] as $item) {
        $weapons[] = [
            "id" => $item['id'],              // workshop internal ID
            "name" => $item['weaponName'],    // weapon name
            "type" => $item['weaponType']
        ];
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- PAGE HEADER -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0"> Add Butt Inward</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Butt Inventory</li>
                                <li class="breadcrumb-item"><a href="butt_mainwarehouse_inward_report.php">Main Warehouse</a></li>
                                <li class="breadcrumb-item "> <a href="butt_allocation_inward_report.php">Butt Inward</a></li>
                                <li class="breadcrumb-item active">Add Butt Inward</li>

                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ALERT MESSAGES -->
            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <strong>Success!</strong> <?= $_SESSION['success_status']; ?>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong>Error!</strong> <?= $_SESSION['error_status']; ?>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>

            <div class="card">
                <div class="card-body">

                    <form action="Controller/check_add_butt_inward.php" method="POST">
                        <div class="row">

                            <!-- DATE -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" required="">
                            </div>

                            <!-- WEAPON NAME DROPDOWN (Your requested format) -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Weapon Name</label>
                                <select class="form-select" id="weapon_name_select" required>
                                    <option value="">-- Select Weapon --</option>
                                    <?php foreach ($weapons as $w): ?>
                                        <option value="<?= $w['id'] ?>" data-name="<?= $w['name'] ?>">
                                            <?= $w['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Hidden fields (backend needs weaponId & weaponName) -->
                            <input type="hidden" id="selected_weapon_id" name="weaponId">
                            <input type="hidden" id="weaponName" name="weaponName">

                            <!-- BUTT REQUEST NO -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Butt Request No</label>
                                <input type="text" class="form-control" name="buttrequestno" required>
                            </div>

                            <!-- RECEIVED QUANTITY -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Received Butt Quantity</label>
                                <input type="number" class="form-control" name="receivedButtQTY" required>
                            </div>

                            <!-- Expiery Date -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label"> Expiry Date </label>
                                <input type="date" class="form-control" name="date" required="">
                            </div>


                            <!-- Received By Dropdown -->
                            <div class="col-md-6 mt-3" id="received_by_div" style="display:none;">
                                <label class="form-label">Received By</label>

                                <select class="form-select" id="received_by_select">
                                    <option value="">-- Select User --</option>
                                </select>

                                <!-- Hidden fields (for form submit) -->
                                <input type="hidden" class="form-control" name="receivedBy" id="receivedBy" required>
                                <input type="hidden" name="received_by_id" id="received_by_id">
                            </div>

                            <!-- REMARK -->
                            <div class="col-md-12 mt-3">
                                <label class="form-label">Remark</label>
                                <textarea class="form-control" name="remark" required></textarea>
                            </div>

                            <!-- SUBMIT BUTTON -->
                            <div class="text-center mt-4">
                                <button type="button" onclick="window.history.back()" class="btn btn-secondary me-2">Back</button>
                                <button type="submit" class="btn btn-primary">Submit Inward</button>

                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const receivedDiv = document.getElementById("received_by_div");
        const receivedSel = document.getElementById("received_by_select");
        const receivedName = document.getElementById("receivedBy");
        const receivedId = document.getElementById("received_by_id");

        // Show dropdown immediately (or trigger based on your logic)
        receivedDiv.style.display = "block";

        // Call API to get users
        fetch("http://localhost:8080/api/workshop-user/getAll", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                }
            })
            .then(response => response.json())
            .then(data => {

                if (!data || !data.data || !Array.isArray(data.data)) {
                    console.error("Invalid user list response");
                    return;
                }

                // Populate dropdown
                data.data.forEach(user => {
                    const option = document.createElement("option");
                    option.value = user.id; // user ID
                    option.text = user.name ;
                    option.setAttribute("data-name", user.name);
                    receivedSel.appendChild(option);
                });
            })
            .catch(error => {
                console.error("Error fetching users:", error);
            });

        // On change → set hidden fields
        receivedSel.addEventListener("change", function() {
            const selectedOption = receivedSel.options[receivedSel.selectedIndex];

            receivedId.value = selectedOption.value || "";
            receivedName.value = selectedOption.getAttribute("data-name") || "";
        });

    });
</script>


<!-- JS to auto-fill hidden fields -->
<script>
    document.getElementById("weapon_name_select").addEventListener("change", function() {
        const selected = this.options[this.selectedIndex];

        document.getElementById("selected_weapon_id").value = selected.value;
        document.getElementById("weaponName").value = selected.dataset.name;
    });
</script>

<?php include "footer.php"; ?>