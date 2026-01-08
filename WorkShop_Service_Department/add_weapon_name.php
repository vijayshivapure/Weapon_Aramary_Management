<?php
include "header.php";
?>

<style>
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

            <!-- PAGE TITLE -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Workshop Service Department</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Master Data</li>

                                <li class="breadcrumb-item active"> <a href="add_weapon_index.php">Weapon Report</a></li>
                                <li class="breadcrumb-item active">Add Weapon Name</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TOAST MESSAGES -->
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

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Add Weapon</h4>
                        </div>
                        <div class="card-body">

                            <form id="addWeaponForm" action="Controller/add_workshop_controller.php" method="POST">
                                <div class="row">

                                    <!-- Weapon Name -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Weapon Name</label>
                                        <input type="text" name="weapon_name" class="form-control" required>
                                    </div>

                                    <!-- Weapon Type -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Weapon Type</label>
                                        <select class="form-select" name="weapon_type" id="weapon_type" required>
                                            <option value="">-- Select Weapon Type --</option>
                                            <option value="Short">Short</option>
                                            <option value="Long">Long</option>
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="status_name" required>
                                            <option value="">-- Select Status --</option>
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </div>

                                    <!-- Spare Parts -->
                                    <div class="col-md-6 mt-4">

                                        <label for="weapon_name" class="form-label">
                                            Spare Parts (<a href="add_sparepart_name.php">Add Spare Name</a>)
                                        </label>

                                        <!-- <label class="form-label">Spare Parts</label> -->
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

                                </div>

                                <!-- Buttons -->
                                <div class="row mt-4">
                                    <div class="col-md-12 d-flex justify-content-center">
                                        <button type="button" onclick="window.history.back()" class="btn btn-success me-2">Back</button>
                                        <button type="submit" name="add_weapon" value="submit" class="btn btn-primary">Submit</button>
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

<script>
    setTimeout(() => {
        const alert = document.getElementById('sessionAlert');
        if (alert) bootstrap.Alert.getOrCreateInstance(alert).close();
    }, 3000);

    // Fetch spare parts dynamically based on weapon type
    document.getElementById('weapon_type').addEventListener('change', function() {
        const type = this.value;
        const dropdown = document.getElementById('sparePartsDropdown');
        dropdown.innerHTML = '<li><span class="text-muted">Loading...</span></li>';
        document.getElementById('selectedSpareBadges').innerHTML = 'Select Spare Parts';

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
                if (data.code === 200 && Array.isArray(data.data)) {
                    dropdown.innerHTML = '';
                    if (data.data.length === 0) {
                        dropdown.innerHTML = '<li><span class="text-muted">No spare parts found</span></li>';
                    }
                    data.data.forEach(sp => {
                        const li = document.createElement('li');
                        li.innerHTML = `<label class="d-flex align-items-center" style="cursor:pointer;">
                    <input type="checkbox" class="form-check-input spare-check me-2" 
                           value="${sp.id}" data-name="${sp.sparePartName}">
                    <span>${sp.sparePartName}</span>
                </label>`;
                        dropdown.appendChild(li);
                    });
                    attachCheckboxListener();
                } else {
                    dropdown.innerHTML = '<li><span class="text-muted">Failed to fetch spare parts</span></li>';
                }
            })
            .catch(err => {
                dropdown.innerHTML = '<li><span class="text-muted">Error fetching spare parts</span></li>';
                console.error(err);
            });
    });

    // Attach event listener for checkboxes
    function attachCheckboxListener() {
        const checkboxes = document.querySelectorAll('.spare-check');
        const badgeBox = document.getElementById('selectedSpareBadges');
        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const selected = Array.from(document.querySelectorAll('.spare-check:checked'));
                if (selected.length === 0) {
                    badgeBox.innerHTML = 'Select Spare Parts';
                } else {
                    badgeBox.innerHTML = '';
                    selected.forEach(chk => {
                        const span = document.createElement('span');
                        span.textContent = chk.getAttribute('data-name');
                        badgeBox.appendChild(span);
                    });
                }
            });
        });
    }

    // On form submit, prepare JSON
    document.getElementById('addWeaponForm').addEventListener('submit', function() {
        const selected = Array.from(document.querySelectorAll('.spare-check:checked'));
        const arr = selected.map(chk => ({
            sparePartId: chk.value,
            sparePartName: chk.getAttribute('data-name')
        }));
        document.getElementById('spare_parts_json').value = JSON.stringify(arr);
    });
</script>

<?php include "footer.php"; ?>