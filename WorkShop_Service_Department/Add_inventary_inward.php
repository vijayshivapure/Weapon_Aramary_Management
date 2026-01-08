<?php
include "header.php";
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Add Inventory Inward</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Inventory Management</li>
                                <li class="breadcrumb-item"><a href="inventary_inward_mainwarehouse_report.php">Inward</a></li>
                                <li class="breadcrumb-item active">Add Inventory Inward</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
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
                    <form id="inwardForm" method="POST" action="Controller/check_add_inventary_inward.php">
                        <div class="row">

                            <!-- Date -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>

                            <!-- Weapon Type -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Weapon Type</label>
                                <select class="form-select" name="weapon_type" id="weapon_type" onchange="updateDropdowns()" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="Weapon">Weapon</option>
                                    <option value="SparePart">SparePart</option>
                                </select>
                            </div>

                            <!-- Weapon Dropdown -->
                            <div class="col-md-6 mt-3" id="weapon_dropdown_div" style="display:none;">
                                <label class="form-label">Weapon Name</label>
                                <select class="form-select" name="weapon_name" id="weapon_name">
                                    <option value="">-- Select Weapon --</option>
                                </select>
                                <input type="hidden" id="weapon_id" name="weapon_id">
                                <input type="hidden" id="hidden_weaponName" name="weaponName">
                            </div>


                            <!-- SparePart Dropdown -->
                            <div class="col-md-6 mt-3" id="sparepart_dropdown_div" style="display:none;">
                                <label class="form-label">Spare Part Name</label>
                                <select class="form-select" id="sparepart_name">
                                    <option value="">-- Select Spare Part --</option>
                                </select>
                                <!-- Hidden fields to send both ID and Name -->
                                <input type="hidden" id="sparePartId" name="sparePartId">
                                <input type="hidden" id="sparePartName" name="sparePartName">
                            </div>



                            <!-- Manufacturer -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Manufacturer Name</label>
                                <input type="text" class="form-control" name="manufacturerNames" placeholder="Manufacturer Name" required>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Manufacturer No</label>
                                <input type="text" class="form-control" name="manufacturer_no" placeholder="Manufacturer No" required>
                            </div>

                            <!-- Reference / Kit Committee -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Reference No</label>
                                <input type="text" class="form-control" name="reference_no" placeholder="Reference No" required>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Kit Committee No</label>
                                <input type="text" class="form-control" name="kit_commitee_no" placeholder="Kit Committee No" required>
                            </div>

                            <!-- Quantities -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Total Quantity</label>
                                <input type="number" class="form-control" id="total_quantity" name="total_quantity" placeholder="Total Quantity" required>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Received Quantity</label>
                                <input type="number" class="form-control" id="received_quantity" name="received_quantity" placeholder="Received Quantity" required>
                            </div>
                            <!-- <div class="col-md-6 mt-3">
                                <label class="form-label">Balance Quantity</label>
                                <input type="number" class="form-control" id="balance_quantity" name="balance_quantity" placeholder="Balance Quantity" readonly required>
                            </div> -->

                            <!-- Expiry -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" class="form-control" name="expiry_date" required>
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
                                <label class="form-label">Remark</label>
                                <textarea class="form-control" name="remark" rows="3" placeholder="Remark" required></textarea>
                            </div>

                            <!-- Butt Numbers (only for Weapon) -->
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
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="text-center mt-4">
                                <button type="button" onclick="window.history.back()" class="btn btn-secondary me-2">Back</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    function updateDropdowns() {

        const type = document.getElementById("weapon_type").value;
        const weaponDiv = document.getElementById("weapon_dropdown_div");
        const spareDiv = document.getElementById("sparepart_dropdown_div");
        const buttWrapper = document.getElementById("butt_table_wrapper");

        weaponDiv.style.display = "none";
        spareDiv.style.display = "none";
        buttWrapper.style.display = "none";

        if (type === "Weapon") {
            weaponDiv.style.display = "block";
            buttWrapper.style.display = "block";

            fetch('http://localhost:8080/api/workshop/getAll', {
                    method: 'POST'
                })
                .then(res => res.json())
                .then(data => {
                    const dropdown = document.getElementById("weapon_name");
                    dropdown.innerHTML = '<option value="">-- Select Weapon --</option>';

                    data.data.forEach(item => {
                        const opt = document.createElement("option");
                        opt.value = item.id;
                        opt.textContent = item.weaponName;
                        dropdown.appendChild(opt);
                    });
                });
        }

        if (type === "SparePart") {
            spareDiv.style.display = "block";

            fetch('http://localhost:8080/api/workshop/sparepart/getAll', {
                    method: 'POST'
                })
                .then(res => res.json())
                .then(data => {
                    const dropdown = document.getElementById("sparepart_name");
                    dropdown.innerHTML = '<option value="">-- Select Spare Part --</option>';

                    data.data.forEach(item => {
                        const opt = document.createElement("option");
                        opt.value = item.id;
                        opt.textContent = item.sparePartName;
                        dropdown.appendChild(opt);
                    });
                });
        }
    }


    // -------- SET HIDDEN VALUES --------
    document.getElementById('weapon_name').addEventListener('change', function() {
        const weaponId = this.value;
        const weaponName = this.options[this.selectedIndex].textContent;

        document.getElementById('weapon_id').value = weaponId;
        document.getElementById('hidden_weaponName').value = weaponName;
    });


    document.getElementById("sparepart_name").addEventListener("change", function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById("sparePartId").value = selected.value || "";
        document.getElementById("sparePartName").value = selected.textContent || "";
    });
</script>


<script>
    // Balance Quantity
    document.addEventListener("DOMContentLoaded", () => {
        const totalQty = document.getElementById("total_quantity");
        const receivedQty = document.getElementById("received_quantity");
        const balanceQty = document.getElementById("balance_quantity");

        function updateBalance() {
            const total = parseInt(totalQty.value) || 0;
            const received = parseInt(receivedQty.value) || 0;
            balanceQty.value = total - received;
        }
        totalQty.addEventListener("input", updateBalance);
        receivedQty.addEventListener("input", updateBalance);
    });

    // Butt number rows & duplicate check
    const receivedQtyInput = document.getElementById('received_quantity');
    const buttRows = document.getElementById('butt_rows');
    const duplicateError = document.getElementById('duplicate_error');
    const form = document.getElementById('inwardForm');

    function checkDuplicates() {
        const values = [...document.querySelectorAll('.butt_no_input')]
            .map(i => i.value.trim())
            .filter(v => v !== "");
        const hasDup = values.some((v, i) => values.indexOf(v) !== i);
        duplicateError.style.display = hasDup ? 'block' : 'none';
        return hasDup;
    }

    receivedQtyInput.addEventListener('input', () => {
        const qty = parseInt(receivedQtyInput.value) || 0;
        buttRows.innerHTML = "";
        for (let i = 0; i < qty; i++) {
            const row = document.createElement('tr');
            row.innerHTML = `<td><input type="text" class="form-control butt_no_input" name="butt_no[]" placeholder="Enter Butt No"></td>`;
            buttRows.appendChild(row);
        }
        const isWeapon = document.getElementById("weapon_type").value === "Weapon";
        document.querySelectorAll('.butt_no_input').forEach(input => {
            input.required = isWeapon;
            input.addEventListener('input', checkDuplicates);
        });
    });

    // Final form validation
    form.addEventListener("submit", function(e) {
        const type = document.getElementById("weapon_type").value;
        const sparePartId = document.getElementById("sparePartId").value;
        const sparePartName = document.getElementById("sparePartName").value;

        if (type.toLowerCase() === "sparepart" && !sparePartId && !sparePartName) {
            e.preventDefault();
            alert("SparePart ID or Name is required.");
            return false;
        }

        if (checkDuplicates()) {
            e.preventDefault();
            duplicateError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            return false;
        }
    });
</script>



<script>
    document.getElementById('weapon_name').addEventListener('change', function() {
        const weaponId = this.value;
        const weaponName = this.options[this.selectedIndex].textContent;

        document.getElementById('weapon_id').value = weaponId;
        document.getElementById('hidden_weaponName').value = weaponName;

        if (!weaponId) return;

        // API Call to get butt numbers
        fetch("http://localhost:8080/api/inventary/butts/get-buttNos-by-weaponId", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    weaponId: weaponId
                })
            })
            .then(res => res.json())
            .then(response => {
                const data = response.data || [];
                const existingButtNos = data.map(item => item.buttNo);

                window.availableButtNos = existingButtNos;

                // Optional functions — make sure they exist
                if (typeof showAvailableButtStock === "function") showAvailableButtStock(existingButtNos.length);
                if (typeof validateButtNos === "function") validateButtNos();
            })
            .catch(err => console.error("Error fetching butt numbers:", err));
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
    // Auto close alert
    setTimeout(function() {
        var alert = document.getElementById('sessionAlert');
        if (alert) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }
    }, 3000);
</script>


<?php include "footer.php"; ?>