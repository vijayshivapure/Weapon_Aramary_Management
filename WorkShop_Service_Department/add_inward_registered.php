<?php
include "header.php";
?>

<?php
$distributionId = null;

if (isset($_POST['id_no'])) {
    $distributionId = base64_decode($_POST['id_no']); // decode id_no → distributionId
}
?>


<?php echo "<script>console.log('distributionId:', '$distributionId')</script>"; ?>


<style>
    .mt-4 {
        position: relative;
        justify-content: center;
    }

    /* Remove default dropdown arrow */
    select.form-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: none !important;
    }

    select.form-select::-ms-expand {
        display: none;
    }
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0"> Add Inward Registered</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inward/Outward Registered</li>
                                <li class="breadcrumb-item active"> <a href="inward_registered.php">Inward Registered </a></li>
                                <li class="breadcrumb-item active"> Add Inward Registered</li>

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

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center bg-primary">
                            <h4 class="card-title mb-0 text-white">Inward Registered Form</h4>
                        </div>

                        <div class="card-body">

                            <form action="Controller/check_add_inward_registered.php"
                                method="post">

                                <div class="row">

                                    <!-- Date -->
                                    <div class="col-md-6 mt-3">
                                        <label for="date" class="form-label">Date</label>
                                        <input type="date" class="form-control" id="date" name="date" required>
                                    </div>


                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Weapon Type</label>
                                        <select class="form-select" name="weapon_type" id="weapon_type" required>
                                            <option value="">-- Select Type --</option>
                                            <option value="Weapon">Weapon</option>
                                            <option value="SparePart">Spare Part</option>

                                            <input type="hidden" name="weapon_type_hidden" id="weapon_type_hidden">

                                        </select>
                                    </div>

                                    <!-- Weapon Name Dropdown -->
                                    <div class="col-md-6 mt-3" id="weapon_dropdown_div" style="display:none;">
                                        <label class="form-label">Weapon Name</label>
                                        <select class="form-select" id="weapon_name">
                                            <option value="">-- Select Weapon --</option>
                                        </select>
                                        <input type="hidden" id="weapon_id" name="weapon_id">
                                        <input type="hidden" id="weapon_name_hidden" name="weapon_name_hidden">
                                    </div>

                                    <!-- Spare Part Dropdown (Name only visible) -->
                                    <div class="col-md-6 mt-3" id="sparepart_dropdown_div" style="display:none;">
                                        <label class="form-label">Spare Part Name</label>
                                        <select class="form-select" name="sparepart_name" id="sparepart_name">
                                            <option value="">-- Select Spare Part --</option>
                                        </select>
                                    </div>

                                    <!-- Hidden inputs for Spare Part ID and Name -->
                                    <input type="hidden" name="sparePartId" id="sparePartId">
                                    <input type="hidden" name="sparePartName" id="sparePartName">



                                    <!-- TOTAL QUANTITY -->
                                    <div class="col-md-6 mt-3">
                                        <!-- Total Quantity -->
                                        <div class="form-group">
                                            <label for="totalQuantity" class="form-label">Total Quantity</label>
                                            <input type="number" class="form-control" id="totalQuantity" name="totalQuantity" min="1" required>
                                            <span id="qtyCounter" style="position:absolute; right:20px; top:70%; transform:translateY(-50%); font-size:13px; font-weight:600;">
                                                Out Of <span id="available_weapon_display">0</span>
                                            </span>
                                        </div>
                                    </div>


                                    <!-- Location -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location" id="location" min="1" required>
                                    </div>

                                    <!-- Received By Dropdown -->
                                    <div class="col-md-6 mt-3" id="received_by_div" style="display:none;">
                                        <label class="form-label">Received By</label>

                                        <select class="form-select" id="received_by_select">
                                            <option value="">-- Select User --</option>
                                        </select>

                                        <!-- Hidden fields (for form submit) -->
                                        <input type="hidden" name="received_by" id="received_by">
                                        <input type="hidden" name="received_by_id" id="received_by_id">
                                    </div>



                                    <!-- Remark -->
                                    <div class="col-md-12 mt-3">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea class="form-control" id="remark" name="remark" placeholder="Enter Remark" rows="3" required></textarea>
                                    </div>

                                    <!-- Butt No table (only for Weapons) -->
                                    <div class="col-md-12 mt-4" id="butt_table_wrapper" style="display:none;">
                                        <label class="form-label">Butt Numbers</label>
                                        <div class="table-responsive">
                                            <table class="table" id="dynamic_field">
                                                <thead>
                                                    <tr>
                                                        <th>Butt No</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="butt_rows"></tbody>
                                            </table>
                                            <div id="duplicate_error" style="color:red; display:none; margin-top:5px;">
                                                Duplicate Butt No detected! Each Butt No must be unique.
                                            </div>

                                            <div id="out_of_stock_msg" style="color:red; display:none; margin-top:10px;">
                                                No Butt Numbers available for this weapon (Out of Stock)
                                            </div>

                                            <div id="butt_missing_msg" style="color:red; display:none; font-weight:bold; margin-top:5px;">
                                                Butt Numbers are not present for this weapon!
                                            </div>
                                        </div>
                                    </div>

                                    <input type="hidden" id="distribution_id" name="distribution_id" value="<?= $distributionId ?>">




                                    <!-- Submit Button -->
                                    <div class="row mt-4">
                                        <div class="col-md-12 d-flex justify-content-center">
                                            <button type="button" onclick="window.history.back()" class="btn btn-secondary me-2">Back</button>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>

                                </div> <!-- end row -->
                            </form>
                        </div> <!-- end card-body -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        /* =========================================
           ELEMENT REFERENCES
        ========================================= */
        const weaponTypeEl = document.getElementById('weapon_type');
        const weaponDropdown = document.getElementById('weapon_name');
        const spareDropdown = document.getElementById('sparepart_name');
        const weaponIdHidden = document.getElementById('weapon_id');
        const sparePartIdHidden = document.getElementById('sparePartId');
        const sparePartNameHidden = document.getElementById('sparePartName');
        const qtyInput = document.getElementById('totalQuantity');
        const availableSpan = document.getElementById('available_weapon_display');
        const weaponDiv = document.getElementById('weapon_dropdown_div');
        const spareDiv = document.getElementById('sparepart_dropdown_div');
        const distributionIdEl = document.getElementById('distribution_id');
        const buttRows = document.getElementById('butt_rows');
        const buttTableWrapper = document.getElementById('butt_table_wrapper');
        const duplicateError = document.getElementById('duplicate_error');
        const outOfStockMsg = document.getElementById('out_of_stock_msg');

        /* =========================================
           GLOBAL VARIABLES
        ========================================= */
        window.availableButts = [];

        /* =========================================
           INITIALIZE PAGE STATE
        ========================================= */
        function initializePage() {
            weaponDiv.style.display = 'none';
            spareDiv.style.display = 'none';
            buttTableWrapper.style.display = 'none';
            outOfStockMsg.style.display = 'none';
            duplicateError.style.display = 'none';
            qtyInput.disabled = true;
            availableSpan.innerText = '0';

            // Load initial data
            loadOutOfCount();
        }

        /* =========================================
           APPLY AVAILABLE COUNT
        ========================================= */
        function applyAvailableQty(count) {
            const qty = parseInt(count) || 0;
            availableSpan.innerText = qty;
            qtyInput.disabled = qty <= 0;
        }

        /* =========================================
           FETCH BUTT NUMBERS (ONCE)
        ========================================= */
        async function fetchButtNumbersOnce() {
            if (weaponTypeEl.value !== "Weapon") return;
            if (!distributionIdEl || !distributionIdEl.value) return;
            if (window.availableButts.length > 0) return;

            try {
                const res = await fetch(
                    "http://localhost:8080/api/inventary/butts/get-by-distributionId", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            distributionId: distributionIdEl.value
                        })
                    }
                );

                const json = await res.json();
                console.log("BUTT API RESPONSE:", json);

                if (json.code === 200 && Array.isArray(json.data)) {
                    window.availableButts = json.data.map(b => b.buttNo);
                } else {
                    window.availableButts = [];
                }
            } catch (err) {
                console.error("Butt API error:", err);
                window.availableButts = [];
            }
        }

        /* =========================================
           BUILD BUTT SELECT BOXES
        ========================================= */
        async function buildButtSelects() {
            const qty = parseInt(qtyInput.value) || 0;

            buttRows.innerHTML = "";
            duplicateError.style.display = "none";

            if (weaponTypeEl.value !== "Weapon" || qty <= 0) {
                buttTableWrapper.style.display = "none";
                return;
            }

            await fetchButtNumbersOnce();

            if (!window.availableButts || window.availableButts.length === 0) {
                buttTableWrapper.style.display = "none";
                outOfStockMsg.style.display = "block";
                return;
            }

            outOfStockMsg.style.display = "none";
            buttTableWrapper.style.display = "block";

            for (let i = 0; i < qty; i++) {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>
                        <select class="form-select butt-select" name="butt_no[]" required>
                            <option value="">-- Select Butt No --</option>
                        </select>
                    </td>
                `;
                buttRows.appendChild(tr);

                const select = tr.querySelector("select");
                window.availableButts.forEach(butt => {
                    const opt = document.createElement("option");
                    opt.value = butt;
                    opt.textContent = butt;
                    select.appendChild(opt);
                });
            }

            attachDuplicateCheck();
        }

        /* =========================================
           DUPLICATE CHECK FUNCTIONALITY
        ========================================= */
        function attachDuplicateCheck() {
            document.querySelectorAll(".butt-select").forEach(sel => {
                sel.addEventListener("change", () => {
                    const values = [...document.querySelectorAll(".butt-select")]
                        .map(s => s.value)
                        .filter(Boolean);
                    const duplicate = new Set(values).size !== values.length;

                    if (duplicate) {
                        duplicateError.style.display = "block";
                        duplicateError.textContent = "Duplicate Butt No detected! Each Butt No must be unique.";
                        sel.value = "";
                    } else {
                        duplicateError.style.display = "none";
                    }
                });
            });
        }

        /* =========================================
           WEAPON TYPE CHANGE HANDLER
        ========================================= */
        weaponTypeEl.addEventListener('change', async function() {
            weaponDropdown.innerHTML = '<option value="">-- Select Weapon --</option>';
            spareDropdown.innerHTML = '<option value="">-- Select Spare Part --</option>';

            if (this.value !== 'Weapon') {
                weaponIdHidden.value = '';
                document.getElementById('weapon_name_hidden').value = '';
            }

            if (this.value !== 'SparePart') {
                sparePartIdHidden.value = '';
                sparePartNameHidden.value = '';
            }

            qtyInput.value = '';
            applyAvailableQty(0);
            buttRows.innerHTML = "";
            buttTableWrapper.style.display = "none";
            outOfStockMsg.style.display = "none";

            weaponDiv.style.display = 'none';
            spareDiv.style.display = 'none';

            if (this.value === 'Weapon') {
                weaponDiv.style.display = 'block';

                const res = await fetch('http://localhost:8080/api/workshop/getAll', {
                    method: 'POST'
                });
                const data = await res.json();

                data.data?.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.id;
                    opt.textContent = item.weaponName;
                    weaponDropdown.appendChild(opt);
                });

            } else if (this.value === 'SparePart') {
                spareDiv.style.display = 'block';

                const res = await fetch('http://localhost:8080/api/workshop/sparepart/getAll', {
                    method: 'POST'
                });
                const data = await res.json();

                data.data?.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.id;
                    opt.textContent = item.sparePartName;
                    spareDropdown.appendChild(opt);
                });
            }

            loadOutOfCount();
        });

        /* =========================================
           LOAD OUT OF COUNT FROM DISTRIBUTION
        ========================================= */
        async function loadOutOfCount() {
            if (!distributionIdEl || !distributionIdEl.value) {
                applyAvailableQty(0);
                return;
            }

            try {
                const res = await fetch(
                    "http://localhost:8080/api/outward-registered/getById", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            id: distributionIdEl.value
                        })
                    }
                );

                const json = await res.json();
                console.log("OUT OF API RESPONSE:", json);

                if (json.code !== 200 || !json.data) {
                    applyAvailableQty(0);
                    return;
                }

                const data = json.data;

                /* SET WEAPON TYPE (LOCKED) */
                weaponTypeEl.value = data.weaponType;
                weaponTypeEl.disabled = true;
                document.getElementById('weapon_type_hidden').value = data.weaponType;

                /* SET WEAPON / SPAREPART NAME */
                weaponDropdown.innerHTML = '';
                spareDropdown.innerHTML = '';

                if (data.weaponType === "Weapon") {
                    weaponDiv.style.display = 'block';
                    spareDiv.style.display = 'none';

                    const opt = document.createElement('option');
                    opt.value = data.weaponId;
                    opt.textContent = data.weaponName;
                    opt.selected = true;

                    weaponDropdown.appendChild(opt);
                    weaponDropdown.disabled = true;

                    weaponIdHidden.value = data.weaponId;
                    document.getElementById('weapon_name_hidden').value = data.weaponName;

                } else if (data.weaponType === "SparePart") {
                    spareDiv.style.display = 'block';
                    weaponDiv.style.display = 'none';

                    const opt = document.createElement('option');
                    opt.value = data.sparePartId;
                    opt.textContent = data.sparePartName;
                    opt.selected = true;

                    spareDropdown.appendChild(opt);
                    spareDropdown.disabled = true;

                    sparePartIdHidden.value = data.sparePartId;
                    sparePartNameHidden.value = data.sparePartName;
                }

                /* SET OUT OF COUNT */
                if (data.balanceQuantity !== null) {
                    applyAvailableQty(data.balanceQuantity);
                } else {
                    applyAvailableQty(0);
                }

            } catch (err) {
                console.error("Out Of API Error:", err);
                applyAvailableQty(0);
            }
        }

        /* =========================================
           WEAPON SELECT HANDLER
        ========================================= */
        weaponDropdown.addEventListener('change', function() {
            const weaponId = this.value;
            const weaponName = this.options[this.selectedIndex].text;

            console.log('Selected Weapon:', weaponId, weaponName);

            document.getElementById('weapon_id').value = weaponId;
            document.getElementById('weapon_name_hidden').value = weaponName;
        });

        /* =========================================
           SPAREPART SELECT HANDLER
        ========================================= */
        spareDropdown.addEventListener('change', function() {
            sparePartIdHidden.value = this.value;
            sparePartNameHidden.value = this.options[this.selectedIndex].text;
        });

        /* =========================================
           QUANTITY VALIDATION
        ========================================= */
        qtyInput.addEventListener('input', function() {
            const entered = parseInt(this.value) || 0;
            const available = parseInt(availableSpan.innerText) || 0;
            this.style.border = entered > available ? '2px solid red' : '';

            // Build butt selects when quantity changes
            buildButtSelects();
        });

        /* =========================================
           INITIALIZE PAGE
        ========================================= */
        initializePage();
    });
</script>



<script>
    document.addEventListener("DOMContentLoaded", function() {

        const receivedDiv = document.getElementById("received_by_div");
        const receivedSel = document.getElementById("received_by_select");
        const receivedName = document.getElementById("received_by");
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
                    option.text = user.name;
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