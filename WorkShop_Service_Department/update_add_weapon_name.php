<?php
include "header.php";

if (!isset($_POST['weapon_id'])) {
  echo "<script>alert('No ID provided'); window.location.href='weapon_report.php';</script>";
  exit;
}

$id = (int) $_POST['weapon_id'];


// --- cURL CALL ---
$curl = curl_init();

$postData = json_encode([
    "id" => (int)$id
]);

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/getById', // ✅ Added http://
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $postData, // ✅ use dynamic ID
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);

if (curl_errno($curl)) {
    die("cURL Error: " . curl_error($curl));
}

curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);

if (!$data || $data['code'] != 200) {
    die("Failed to fetch data from API.");
}

$weaponData = $data['data'];

// Extract fields from response
$weaponName = $weaponData['weaponName'] ?? '';
$weaponType = $weaponData['weaponType'] ?? '';
$status = $weaponData['status'] ?? '';
$id = $weaponData['id'] ?? '';

?>




<style>
    .mt-4 {
        position: relative;
        justify-content: center;
    }

    .custom-multi-select {
        border: 1px solid #ced4da;
        padding: 8px;
        border-radius: 5px;
        background: #fff;
        cursor: pointer;
        min-height: 38px;
    }

    .custom-multi-select:hover {
        border-color: #86b7fe;
    }

    .selected-badges span {
        background: #0d6efd;
        color: white;
        padding: 3px 7px;
        margin: 2px;
        border-radius: 3px;
        font-size: 12px;
        display: inline-block;
    }

    .dropdown-menu {
        width: 100%;
        max-height: 250px;
        overflow-y: auto;
    }
</style>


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
                                <li class="breadcrumb-item active">Masterdata</li>
                                <li class="breadcrumb-item"><a href="add_weapon_index.php">Add Weapon Name</a></li>
                                <li class="breadcrumb-item active">Update Weapon</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_SESSION['success_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?php echo $_SESSION['success_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php } elseif (isset($_SESSION['error_status'])) { ?>
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div id="sessionAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?php echo $_SESSION['error_status']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php }
            unset($_SESSION['success_status']);
            unset($_SESSION['error_status']);
            ?>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Update Weapon</h4>
                        </div>

                        <div class="card-body">
                            <form id="updateWeaponForm" action="Controller/check_update_add_weapon_name.php" method="post">
                                <div class="row">
                                    <!-- Weapon Name -->
                                    <div class="col-md-6 mt-3">
                                        <label for="weapon_name" class="form-label">Weapon Name</label>
                                        <input type="text" id="weapon_name" name="weapon_name"
                                            class="form-control"
                                            value="<?php echo htmlspecialchars($weaponName); ?>" required>
                                    </div>

                                    <!-- Weapon Type -->
                                    <div class="col-md-6 mt-3">
                                        <label for="weapon_type" class="form-label">Weapon Type</label>
                                        <select class="form-select" name="weapon_type" id="weapon_type" required>
                                            <option value="">-- Select Weapon Type --</option>
                                            <option value="Short" <?php echo ($weaponType == "Short") ? 'selected' : ''; ?>>Short</option>
                                            <option value="Long" <?php echo ($weaponType == "Long") ? 'selected' : ''; ?>>Long</option>
                                        </select>
                                    </div>

                                    <!-- Spare Parts -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Spare Parts</label>
                                        <div class="dropdown w-100">
                                            <div class="custom-multi-select dropdown-toggle" data-bs-toggle="dropdown">
                                                <div class="selected-badges" id="selectedSpareBadges">Select Spare Parts</div>
                                            </div>
                                            <ul class="dropdown-menu p-2" id="sparePartsDropdown">
                                                <li><span class="text-muted">Select weapon type first</span></li>
                                            </ul>
                                        </div>
                                        <input type="hidden" name="spare_parts_json" id="spare_parts_json">
                                    </div>


                                    <!-- Status -->
                                    <div class="col-md-6 mt-3">
                                        <label for="status_name" class="form-label">Status</label>
                                        <select class="form-select" name="status_name" id="status_name" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="Active" <?php echo ($status == "Active") ? 'selected' : ''; ?>>Active</option>
                                            <option value="Inactive" <?php echo ($status == "Inactive") ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="In Progress" <?php echo ($status == "In Progress") ? 'selected' : ''; ?>>In Progress</option>
                                        </select>
                                    </div>

                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                                </div>

                                <div class="text-center mt-4">
                                    <button id="update_material" name="update_material" class="btn btn-warning">Update</button>
                                    <a href="add_weapon_index.php" class="btn btn-secondary">Back</a>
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
    const weaponTypeSelect = document.getElementById('weapon_type');
    const sparePartsDropdown = document.getElementById('sparePartsDropdown');
    const selectedBadges = document.getElementById('selectedSpareBadges');
    const sparePartsInput = document.getElementById('spare_parts_json');

    // Existing spare parts from backend
    let existingSpareParts = sparePartsInput.value ? JSON.parse(sparePartsInput.value) : [];

    // Populate badges for existing spare parts
    function populateBadges() {
        selectedBadges.innerHTML = '';
        if (existingSpareParts.length) {
            existingSpareParts.forEach(sp => {
                const span = document.createElement('span');
                span.textContent = sp.sparePartName;
                selectedBadges.appendChild(span);
            });
        } else {
            selectedBadges.innerHTML = 'Select Spare Parts';
        }
    }
    populateBadges();

    // Fetch spare parts dynamically based on weapon type
    function fetchSparePartsByType(type) {
        sparePartsDropdown.innerHTML = '<li><span class="text-muted">Loading...</span></li>';
        selectedBadges.innerHTML = 'Select Spare Parts';
        if (!type) return;

        fetch('http://localhost:8080/api/workshop/sparepart/getAllByWeaponType', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    weaponType: type
                })
            })
            .then(res => res.json())
            .then(data => {
                sparePartsDropdown.innerHTML = '';
                if (data.code === 200 && Array.isArray(data.data)) {
                    if (data.data.length === 0) {
                        sparePartsDropdown.innerHTML = '<li><span class="text-muted">No spare parts found</span></li>';
                    } else {
                        data.data.forEach(sp => {
                            const li = document.createElement('li');
                            li.innerHTML = `<label class="d-flex align-items-center" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input spare-check me-2" value="${sp.id}" data-name="${sp.sparePartName}">
                        <span>${sp.sparePartName}</span>
                    </label>`;
                            sparePartsDropdown.appendChild(li);
                        });
                        preCheckExistingSpareParts();
                        attachCheckboxListener();
                    }
                } else {
                    sparePartsDropdown.innerHTML = '<li><span class="text-muted">Failed to fetch spare parts</span></li>';
                }
            })
            .catch(err => {
                sparePartsDropdown.innerHTML = '<li><span class="text-muted">Error fetching spare parts</span></li>';
                console.error(err);
            });
    }

    // Pre-check existing spare parts
    function preCheckExistingSpareParts() {
        const checkboxes = document.querySelectorAll('.spare-check');
        checkboxes.forEach(cb => {
            if (existingSpareParts.some(sp => sp.sparePartId == cb.value)) {
                cb.checked = true;
            }
        });
        updateBadges();
    }

    // Update selected badges dynamically
    function updateBadges() {
        const selected = Array.from(document.querySelectorAll('.spare-check:checked'));
        selectedBadges.innerHTML = selected.length ? '' : 'Select Spare Parts';
        selected.forEach(chk => {
            const span = document.createElement('span');
            span.textContent = chk.dataset.name;
            selectedBadges.appendChild(span);
        });
    }

    // Attach change listener to checkboxes
    function attachCheckboxListener() {
        document.querySelectorAll('.spare-check').forEach(cb => {
            cb.addEventListener('change', updateBadges);
        });
    }

    // Weapon type change triggers fetch
    weaponTypeSelect.addEventListener('change', function() {
        fetchSparePartsByType(this.value);
    });

    // On form submit, prepare JSON array
    document.getElementById('updateWeaponForm').addEventListener('submit', function() {
        const selected = Array.from(document.querySelectorAll('.spare-check:checked'));
        const arr = selected.map(chk => ({
            sparePartId: chk.value,
            sparePartName: chk.dataset.name
        }));
        sparePartsInput.value = JSON.stringify(arr);
    });

    // Optional: fetch spare parts automatically for current weapon type on page load
    if (weaponTypeSelect.value) {
        fetchSparePartsByType(weaponTypeSelect.value);
    }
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