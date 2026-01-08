<?php
include "header.php";

// --- Fetch weapon types and names from API ---
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/getAll',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
));
$response = curl_exec($curl);
curl_close($curl);

$weapon_data = json_decode($response, true);
$weapon_types = [];
$weapons = [];

if (isset($weapon_data['data'])) {
    foreach ($weapon_data['data'] as $item) {
        $type = $item['weaponType'] ?? '';
        if (!in_array($type, $weapon_types) && $type !== '') {
            $weapon_types[] = $type;
        }
        $weapons[$type][] = [
            "id" => $item['id'],
            "name" => $item['weaponName']
        ];
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Add Inventory Outward</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inventory Management</li>
                                <li class="breadcrumb-item"><a href="inventary_outward_mainwarehouse_report.php"> Outward </a></li>
                                <li class="breadcrumb-item active">Add Inventory Outward</li>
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

            <div class="card">
                <div class="card-body">
                    <form action="Controller/check_add_inventary_outward.php" method="POST" novalidate>

                        <div class="row">
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" required>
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
                                <select class="form-select" name="weapon_name" id="weapon_name">
                                    <option value="">-- Select Weapon --</option>
                                </select>
                                <input type="hidden" id="weapon_id" name="weapon_id">
                                <input type="hidden" id="hidden_weaponName" name="weapon_name">
                            </div>


                            <!-- Spare Part Dropdown (Name only visible) -->
                            <div class="col-md-6 mt-3" id="sparepart_dropdown_div" style="display:none;">
                                <label class="form-label">Spare Part Name</label>
                                <select class="form-select" name="sparepart_name" id="sparepart_name">
                                    <option value="">-- Select Spare Part --</option>
                                </select>

                                <!-- Hidden inputs for Spare Part ID and Name -->
                                <input type="hidden" name="sparePartId" id="sparePartId" value="">
                                <input type="hidden" name="sparePartName" id="sparePartName" value="">
                            </div>





                            <div class="col-md-6 mt-3">
                                <label class="form-label">Manufacturer Name</label>
                                <input type="text" class="form-control" name="manufacturer_name" required>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Manufacturer No</label>
                                <input type="text" class="form-control" name="manufacturer_no" required>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Reference No</label>
                                <input type="text" class="form-control" name="reference_no" required>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Kit Committee No</label>
                                <input type="text" class="form-control" name="kit_commitee_no" required>
                            </div>

                            <!-- <div class="col-md-6 mt-3">
                                <label class="form-label">Total Quantity</label>
                                <input type="number" class="form-control" id="total_quantity" name="total_quantity" required>
                            </div> -->

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Returned Quantity</label>

                                <div style="position: relative;">
                                    <input type="number"
                                        class="form-control"
                                        id="returned_quantity"
                                        name="returned_quantity"
                                        min="0">

                                    <span id="qtyCounter"
                                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                                               font-size:13px; font-weight:600;">
                                        Out Of <span id="available_weapon_display">0</span>
                                    </span>
                                </div>
                            </div>


                            <!-- <div class="col-md-6 mt-3">
                                <label class="form-label">Balance Quantity</label>
                                <input type="number" class="form-control" id="balance_quantity" name="balance_quantity" readonly required>
                            </div> -->

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" class="form-control" name="expiryDate" required>
                            </div>

                            <!-- Received By Dropdown -->
                            <div class="col-md-6 mt-3" id="received_by_div" style="display:none;">
                                <label class="form-label">Distributed By</label>

                                <select class="form-select" id="received_by_select">
                                    <option value="">-- Select User --</option>
                                </select>

                                <!-- Hidden fields (for form submit) -->
                                <input type="hidden" name="receivedBy" id="receivedBy">
                                <input type="hidden" name="received_by_id" id="received_by_id">
                            </div>


                            <div class="col-md-12 mt-3">
                                <label class="form-label">Remark</label>
                                <textarea class="form-control" name="remark" rows="3" required></textarea>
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

                            <!-- <div class="text-center mt-4">
                                <button type="submit" name="action" value="save_new" class="btn btn-success">Save & Add New</button>
                                <button type="submit" name="action" value="submit" class="btn btn-primary">Submit</button>
                            </div> -->

                            <div class="row mt-4">
                                <div class="col-md-12 d-flex justify-content-center">
                                    <button type="button" onclick="window.history.back()" class="btn btn-secondary me-2">Back</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>

                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    // DOM references
    const weaponTypeEl = document.getElementById('weapon_type');
    const weaponNameEl = document.getElementById('weapon_name');
    const weaponIdHidden = document.getElementById('weapon_id');
    const returnedQtyEl = document.getElementById('returned_quantity');
    const buttRows = document.getElementById('butt_rows');
    const buttTableWrapper = document.getElementById('butt_table_wrapper');
    const duplicateError = document.getElementById('duplicate_error');
    const outOfStockMsg = document.getElementById('out_of_stock_msg');
    const buttMissingMsg = document.getElementById('butt_missing_msg');
    const availableSpan = document.getElementById('available_weapon_display');

    const sparePartDiv = document.getElementById("sparepart_dropdown_div");
    const weaponDiv = document.getElementById("weapon_dropdown_div");
    const sparepart_name = document.getElementById("sparepart_name");

    let availableButts = [];

    // -----------------------------------------------------------
    // Duplicate message
    // -----------------------------------------------------------
    function showDuplicateMessage(text) {
        duplicateError.style.display = text ? 'block' : 'none';
        duplicateError.innerText = text || '';
    }

    // -----------------------------------------------------------
    // Update dropdowns
    // -----------------------------------------------------------
    function updateDropdowns() {
        const type = weaponTypeEl.value;

        weaponDiv.style.display = "none";
        sparePartDiv.style.display = "none";
        buttTableWrapper.style.display = "none";

        weaponNameEl.replaceChildren(new Option("-- Select Weapon --", ""));
        sparepart_name.replaceChildren(new Option("-- Select Spare Part --", ""));

        availableSpan.innerText = "0";
        returnedQtyEl.value = "";
        returnedQtyEl.disabled = true;

        if (type !== "Weapon") {
            weaponIdHidden.value = "";
            document.getElementById("hidden_weaponName").value = "";
        }

        if (type !== "SparePart") {
            document.getElementById("sparePartId").value = "";
            document.getElementById("sparePartName").value = "";
        }

        // ---------------- WEAPON ----------------
        if (type === "Weapon") {
            weaponDiv.style.display = "block";

            fetch("http://localhost:8080/api/workshop/getAll", {
                    method: "POST"
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.data) return;
                    data.data.forEach(item => {
                        weaponNameEl.appendChild(
                            new Option(item.weaponName, item.id)
                        );
                    });
                });
        }

        // ---------------- SPARE PART ----------------
        else if (type === "SparePart") {
            sparePartDiv.style.display = "block";

            fetch("http://localhost:8080/api/workshop/sparepart/getAll", {
                    method: "POST"
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.data) return;
                    data.data.forEach(item => {
                        sparepart_name.appendChild(
                            new Option(item.sparePartName, item.id)
                        );
                    });
                });
        }
    }

    // -----------------------------------------------------------
    // Weapon selected
    // -----------------------------------------------------------
    weaponNameEl.addEventListener("change", function() {
        const weaponId = this.value;
        const weaponName = this.options[this.selectedIndex].textContent;
        if (!weaponId) return;

        weaponIdHidden.value = weaponId;
        document.getElementById("hidden_weaponName").value = weaponName;

        fetchAvailableButts(weaponId);
        fetchAvailableQtyByWeapon(weaponId);
    });

    // -----------------------------------------------------------
    // Spare part selected
    // -----------------------------------------------------------
    sparepart_name.addEventListener("change", function() {
        const selected = this.options[this.selectedIndex];
        const sparePartId = selected.value;

        document.getElementById("sparePartId").value = sparePartId || "";
        document.getElementById("sparePartName").value = selected.textContent || "";

        if (sparePartId) {
            fetchAvailableQtyBySparePart(sparePartId);
        }
    });

    // -----------------------------------------------------------
    // API 1️⃣ Fetch available BUTTS
    // -----------------------------------------------------------
    async function fetchAvailableButts(weaponId) {
        if (!weaponId) return;

        const res = await fetch(
            "http://localhost:8080/api/inventary/butts/get-buttNos-by-weaponId", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    weaponId: String(weaponId)
                })
            }
        );

        const json = await res.json();
        if (json.code === 200 && Array.isArray(json.data)) {
            availableButts = json.data.map(b => b.buttNo);
            buildButtSelects();
        } else {
            availableButts = [];
            buttTableWrapper.style.display = "none";
            outOfStockMsg.style.display = "block";
        }
    }

    // -----------------------------------------------------------
    // API 2️⃣ Fetch available QTY by WEAPON
    // -----------------------------------------------------------

    let availableQty = 0;

    async function fetchAvailableQtyByWeapon(weaponId) {
        const res = await fetch(
            "http://localhost:8080/workshop/warehouse/getAvailableQTYByWeaponId", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    weaponId: String(weaponId)
                })
            }
        );

        const json = await res.json();

        availableQty = (json.code === 200 && json.data) ? parseInt(json.data) : 0;

        availableSpan.innerText = availableQty;
        returnedQtyEl.disabled = availableQty <= 0;

        validateReturnedQty(); // 🔑 validate immediately
    }

    // -----------------------------------------------------------
    // API 3️⃣ Fetch available QTY by SPARE PART
    // -----------------------------------------------------------
    async function fetchAvailableQtyBySparePart(sparePartId) {
        const res = await fetch(
            "http://localhost:8080/workshop/warehouse/getAvailableQuantityBySparePartId", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    sparePartId: String(sparePartId)
                })
            }
        );

        const json = await res.json();

        availableQty = (json.code === 200 && json.data) ? parseInt(json.data) : 0;

        availableSpan.innerText = availableQty;
        returnedQtyEl.disabled = availableQty <= 0;

        validateReturnedQty(); // 🔑 validate immediately
    }

    function validateReturnedQty() {
        const enteredQty = parseInt(returnedQtyEl.value) || 0;

        if (enteredQty > availableQty) {
            returnedQtyEl.style.border = "2px solid red";
            returnedQtyEl.style.color = "red";
        } else {
            returnedQtyEl.style.border = "";
            returnedQtyEl.style.color = "";
        }
    }


    // -----------------------------------------------------------
    // Build butt selects
    // -----------------------------------------------------------
    function buildButtSelects() {
        const qty = parseInt(returnedQtyEl.value) || 0;
        buttRows.innerHTML = "";
        showDuplicateMessage("");

        if (weaponTypeEl.value !== "Weapon" || qty <= 0 || availableButts.length === 0) {
            buttTableWrapper.style.display = "none";
            return;
        }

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
                select.appendChild(new Option(butt, butt));
            });
        }

        attachDuplicateCheck();
    }

    // -----------------------------------------------------------
    // Duplicate check
    // -----------------------------------------------------------
    function attachDuplicateCheck() {
        document.querySelectorAll(".butt-select").forEach(sel => {
            sel.addEventListener("change", () => {
                const values = [...document.querySelectorAll(".butt-select")]
                    .map(s => s.value).filter(Boolean);
                if (new Set(values).size !== values.length) {
                    showDuplicateMessage("Duplicate Butt No detected! Must be unique.");
                    sel.value = "";
                } else {
                    showDuplicateMessage("");
                }
            });
        });
    }

    returnedQtyEl.addEventListener("input", () => {
        validateReturnedQty();
        buildButtSelects(); // 🔑 THIS WAS MISSING
    });
</script>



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







<!--  Auto-hide the alert after 3 seconds (3000ms) -->
<script>
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>



<?php include "footer.php"; ?>