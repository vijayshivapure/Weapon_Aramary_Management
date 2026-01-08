<?php
include "header.php";
?>


<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">


            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Outward Registered</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inward/Outward Registered</li>
                                <li class="breadcrumb-item active">Outward Registered</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


            <!-- SESSION MESSAGES -->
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
                            <h4 class="card-title mb-0 text-white">Outward Registered Form</h4>
                        </div>

                        <div class="card-body">

                            <form action="Controller/check_addoutward_registered.php"
                                method="post">

                                <div class="row">

                                    <!-- DATE -->
                                    <div class="col-md-6 mt-3">
                                        <label for="date" class="form-label">Date</label>
                                        <input type="date" class="form-control" id="date" name="date" required>
                                    </div>




                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Weapon Type</label>
                                        <select class="form-select" name="weapon_type" id="weapon_type" onchange="updateDropdowns()" required>
                                            <option value="">-- Select Type --</option>
                                            <option value="Weapon">Weapon</option>
                                            <option value="SparePart">Spare Part</option>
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

                                        <!-- Hidden inputs for Spare Part ID and Name -->
                                        <input type="hidden" name="sparePartId" id="sparePartId">
                                        <input type="hidden" name="sparePartName" id="sparePartName">
                                    </div>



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

                                    <!-- TOTAL QUANTITY -->
                                    <!-- <div class="col-md-6 mt-3">
                                        <label class="form-label">Inward No</label>
                                        <input type="text" class="form-control" name="inward_no" id="inward_no" min="1" required>
                                    </div> -->


                                    <!-- LOCATION -->
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location" required>
                                    </div>

                                    <!-- OutwardNo -->
                                    <!-- <div class="col-md-6 mt-3">
                                        <label class="form-label">Outward No</label>
                                        <input type="text" class="form-control" name="outward_no" id="outward_no" min="1" required>
                                    </div> -->

                                    <!-- Received By Dropdown -->
                                    <div class="col-md-6 mt-3" id="received_by_div" style="display:none;">
                                        <label class="form-label">Ditributed By</label>

                                        <select class="form-select" id="received_by_select">
                                            <option value="">-- Select User --</option>
                                        </select>

                                        <!-- Hidden fields (for form submit) -->
                                        <input type="hidden" name="received_by" id="received_by">
                                        <input type="hidden" name="received_by_id" id="received_by_id">
                                    </div>


                                    <!-- REMARK -->
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">Remark</label>
                                        <textarea class="form-control" name="remark" required></textarea>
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


                                    <div class="row mt-4">
                                        <div class="col-md-12 d-flex justify-content-center">
                                            <button type="button" onclick="window.history.back()" class="btn btn-secondary me-2">Back</button>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>

                                    </tr>
                                    </table>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<script>
    (function() {
        // DOM references
        const weaponTypeEl = document.getElementById('weapon_type');
        const weaponDropdown = document.getElementById('weapon_name');
        const spareDropdown = document.getElementById('sparepart_name');
        const weaponIdHidden = document.getElementById('weapon_id');
        const sparePartIdHidden = document.getElementById('sparePartId');
        const sparePartNameHidden = document.getElementById('sparePartName');
        const returnedQtyInput = document.getElementById('totalQuantity');
        const availableSpan = document.getElementById('available_weapon_display');

        // Initially hide dropdowns
        document.getElementById('weapon_dropdown_div').style.display = 'none';
        document.getElementById('sparepart_dropdown_div').style.display = 'none';
        returnedQtyInput.disabled = true;
        availableSpan.innerText = '0';

        function applyAvailableQty(n) {
            const qty = parseInt(n) || 0;
            availableSpan.innerText = qty;
            returnedQtyInput.disabled = qty <= 0;

            if (parseInt(returnedQtyInput.value) > qty) {
                returnedQtyInput.style.border = '2px solid red';
            } else {
                returnedQtyInput.style.border = '';
            }
        }

        async function loadAvailableQuantityByWeapon(weaponId) {
            if (!weaponId) return;

            const res = await fetch(
                'http://localhost:8080/workshop/warehouse/getAvailableQTYByWeaponId', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        weaponId: String(weaponId)
                    })
                }
            );

            const json = await res.json();
            applyAvailableQty(json.code === 200 ? json.data : 0);
        }

        async function loadAvailableQuantityBySparePart(sparePartId) {
            if (!sparePartId) return;

            const res = await fetch(
                'http://localhost:8080/workshop/warehouse/getAvailableQuantityBySparePartId', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        sparePartId: String(sparePartId)
                    })
                }
            );

            const json = await res.json();
            applyAvailableQty(json.code === 200 ? json.data : 0);
        }

        // Weapon / SparePart type change
        weaponTypeEl.addEventListener('change', async function() {
            const type = this.value;

            weaponDropdown.innerHTML = '<option value="">-- Select Weapon --</option>';
            spareDropdown.innerHTML = '<option value="">-- Select Spare Part --</option>';

            weaponIdHidden.value = '';
            sparePartIdHidden.value = '';
            sparePartNameHidden.value = '';
            returnedQtyInput.value = '';
            availableSpan.innerText = '0';
            returnedQtyInput.disabled = true;

            document.getElementById('weapon_dropdown_div').style.display = 'none';
            document.getElementById('sparepart_dropdown_div').style.display = 'none';

            if (type === 'Weapon') {
                document.getElementById('weapon_dropdown_div').style.display = 'block';

                const res = await fetch('http://localhost:8080/api/workshop/getAll', {
                    method: 'POST'
                });
                const data = await res.json();

                if (data.data) {
                    data.data.forEach(item => {
                        let opt = document.createElement('option');
                        opt.value = item.id; // ✅ FIXED
                        opt.textContent = item.weaponName;
                        weaponDropdown.appendChild(opt);
                    });
                }
            } else if (type === 'SparePart') {
                document.getElementById('sparepart_dropdown_div').style.display = 'block';

                const res = await fetch('http://localhost:8080/api/workshop/sparepart/getAll', {
                    method: 'POST'
                });
                const data = await res.json();

                if (data.data) {
                    data.data.forEach(item => {
                        let opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.sparePartName;
                        spareDropdown.appendChild(opt);
                    });
                }
            }
        });

        // Weapon selection
        weaponDropdown.addEventListener('change', function() {
            const weaponId = this.value;
            const weaponName = this.options[this.selectedIndex].textContent;

            weaponIdHidden.value = weaponId;
            document.getElementById('weapon_name_hidden').value = weaponName;

            returnedQtyInput.value = '';
            availableSpan.innerText = '0';
            returnedQtyInput.disabled = true;

            if (weaponId) loadAvailableQuantityByWeapon(weaponId);
        });

        // Spare part selection
        spareDropdown.addEventListener('change', function() {
            const id = this.value;
            const name = this.options[this.selectedIndex].textContent;

            sparePartIdHidden.value = id;
            sparePartNameHidden.value = name;

            returnedQtyInput.value = '';
            availableSpan.innerText = '0';
            returnedQtyInput.disabled = true;

            if (id) loadAvailableQuantityBySparePart(id);
        });

        // Quantity validation
        returnedQtyInput.addEventListener('input', function() {
            const entered = parseInt(this.value) || 0;
            const available = parseInt(availableSpan.innerText) || 0;

            if (entered > available) {
                this.style.border = '2px solid red';
            } else {
                this.style.border = '';
            }
        });

    })();
</script>










<script>
    // ---------------------------------------------------------
    //   BUTT NUMBERS SECTION
    // ---------------------------------------------------------
    // DOM references
    const weaponTypeEl = document.getElementById('weapon_type');
    const weaponNameEl = document.getElementById('weapon_name');
    const weaponIdHidden = document.getElementById('weapon_id');
    const totalQuantityEl = document.getElementById('totalQuantity'); // Use this instead of returnedQtyEl
    const buttRows = document.getElementById('butt_rows');
    const buttTableWrapper = document.getElementById('butt_table_wrapper');
    const duplicateError = document.getElementById('duplicate_error');
    const outOfStockMsg = document.getElementById('out_of_stock_msg');

    // State
    let availableButts = [];

    // ----------------------------------------------
    // Show/HIDE duplicate message
    // ----------------------------------------------
    function showDuplicateMessage(text) {
        if (!text) {
            duplicateError.style.display = 'none';
            duplicateError.innerText = '';
        } else {
            duplicateError.style.display = 'block';
            duplicateError.innerText = text;
        }
    }

    // ----------------------------------------------
    // FETCH BUTT NOS BY WEAPON ID
    // ----------------------------------------------
    async function fetchAvailableButts(weaponId) {
        if (!weaponId) return;

        try {
            const res = await fetch("http://localhost:8080/api/inventary/butts/get-buttNos-by-weaponId", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    weaponId
                })
            });

            const json = await res.json();
            console.log("BUTT API:", json);

            if (json.code === 200 && Array.isArray(json.data) && json.data.length > 0) {
                availableButts = json.data.map(item => item.buttNo).filter(Boolean);

                // 🔥 Set available count
                document.getElementById("available_weapon_display").innerText = availableButts.length;

                outOfStockMsg.style.display = "none";
                buildButtSelects();
            } else {
                availableButts = [];

                // ❗ Reset the count
                document.getElementById("available_weapon_display").innerText = 0;

                buttRows.innerHTML = "";
                buttTableWrapper.style.display = "none";
                outOfStockMsg.style.display = "block";
            }


            buildButtSelects();

        } catch (err) {
            console.error("BUTT ERROR:", err);
        }
    }




    // ----------------------------------------------
    // BUILD SELECT BOXES BASED ON RETURNED QUANTITY
    // ----------------------------------------------
    function buildButtSelects() {
        const qty = parseInt(totalQuantityEl.value) || 0; // Use totalQuantity
        buttRows.innerHTML = "";
        showDuplicateMessage("");

        if (weaponTypeEl.value !== "Weapon" || qty <= 0) {
            buttTableWrapper.style.display = "none";
            return;
        }

        if (availableButts.length === 0) {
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
        </td>`;
            buttRows.appendChild(tr);

            const select = tr.querySelector("select");
            availableButts.forEach(butt => {
                const opt = document.createElement("option");
                opt.value = butt;
                opt.textContent = butt;
                select.appendChild(opt);
            });
        }

        attachDuplicateCheck();
    }


    // ----------------------------------------------
    // DUPLICATE CHECK
    // ----------------------------------------------
    function attachDuplicateCheck() {
        document.querySelectorAll(".butt-select").forEach(sel => {
            sel.addEventListener("change", () => {
                const values = [...document.querySelectorAll(".butt-select")]
                    .map(s => s.value)
                    .filter(Boolean);

                const duplicate = new Set(values).size !== values.length;

                if (duplicate) {
                    showDuplicateMessage("Duplicate Butt No detected! Must be unique.");
                    sel.value = "";
                } else {
                    showDuplicateMessage("");
                }
            });
        });
    }

    // ----------------------------------------------
    // EVENT LISTENERS
    // ----------------------------------------------
    weaponNameEl.addEventListener("change", function() {
        const weaponId = this.value;
        weaponIdHidden.value = weaponId;

        if (weaponTypeEl.value === "Weapon") {
            fetchAvailableButts(weaponId);
        }
    });


    totalQuantityEl.addEventListener("input", buildButtSelects);

    weaponTypeEl.addEventListener("change", function() {
        if (this.value !== "Weapon") {
            availableButts = [];
            buttRows.innerHTML = "";
            buttTableWrapper.style.display = "none";
            outOfStockMsg.style.display = "none";
            showDuplicateMessage("");
        } else {
            const weaponId = weaponIdHidden.value || weaponNameEl.value;
            if (weaponId) fetchAvailableButts(weaponId);
        }
    });

    // Initialize
    buttTableWrapper.style.display = "none";
    duplicateError.style.display = "none";
    outOfStockMsg.style.display = "none";
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const receivedDiv   = document.getElementById("received_by_div");
    const receivedSel   = document.getElementById("received_by_select");
    const receivedName  = document.getElementById("received_by");
    const receivedId    = document.getElementById("received_by_id");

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
            option.value = user.id;                 // user ID
            option.text  = user.name;
            option.setAttribute("data-name", user.name);
            receivedSel.appendChild(option);
        });
    })
    .catch(error => {
        console.error("Error fetching users:", error);
    });

    // On change → set hidden fields
    receivedSel.addEventListener("change", function () {
        const selectedOption = receivedSel.options[receivedSel.selectedIndex];

        receivedId.value   = selectedOption.value || "";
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