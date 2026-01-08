<?php
include "header.php";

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
            "id" => $item['id'],
            "weaponId" => $item['weaponId'],
            "name" => $item['weaponName'],
            "type" => $item['weaponType']
        ];
    }
}
?>



<style>
    .input-wrapper {
        position: relative;
    }

    .input-inline-span {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 13px;
        font-weight: 600;
        pointer-events: none;
        color: #6c757d;
    }
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Butt Outward Report</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Butt Inventory</li>
                                <li class="breadcrumb-item"> <a href="butt_allocation_outward_report.php">Butt Outward</a></li>
                                <li class="breadcrumb-item active">Butt Inventory</li>

                            </ol>
                        </div>
                    </div>
                </div>
            </div>



            <div class="card">
                <div class="card-body">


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

                    <!-- Outward Form -->
                    <form action="Controller/check_add_butt_outward.php" method="POST" novalidate>

                        <div class="row">

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" id="date" name="date" required>
                            </div>


                            <!-- Weapon Dropdown -->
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

                                <input type="hidden" id="weaponId" name="weaponId">
                                <input type="hidden" id="weaponName" name="weaponName">
                            </div>

                            <!-- Return Quantity -->
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Return Quantity</label>
                                <div class="input-wrapper" style="position: relative;">
                                    <input type="number" class="form-control" id="returnQTY" name="returnQTY" min="1" required>
                                    <span id="qtyCounter" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); font-size:13px; font-weight:600;">
                                        Out Of <span id="available_weapon_display">0</span>
                                    </span>
                                </div>
                            </div>



                            <div class="col-md-6 mt-3">
                                <label class="form-label">Butt Request No</label>
                                <input type="number" class="form-control" id="buttrequestno" name="buttrequestno" min="1" required>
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


                            <div class="col-md-12 mt-3">
                                <label class="form-label">Remark</label>
                                <textarea class="form-control" name="remark" id="remark" required=""></textarea>
                            </div>


                            <!-- ====== Replace the butt details area and single select with this block ====== -->
                            <!-- Butt Details -->
                            <div class="col-md-12 mt-3">
                                <label class="form-label">Butt Numbers</label>
                                <div id="buttNumbersContainer"><!-- dynamic dropdowns will be appended here --></div>

                                <!-- fallback message -->
                                <div id="noButtsMsg" class="text-muted mt-2" style="display:none;">
                                    No available butts for selected weapon.
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="button" onclick="window.history.back()" class="btn btn-secondary me-2">Back</button>
                                <button type="submit" class="btn btn-primary">Submit Outward</button>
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







<script>
    // DOM elements
    const weaponSelect = document.getElementById('weapon_name_select');
    const weaponIdHidden = document.getElementById('weaponId');
    const weaponNameHidden = document.getElementById('weaponName');
    const returnQtyInput = document.getElementById('returnQTY');
    const buttContainer = document.getElementById('buttNumbersContainer');
    const noButtsMsg = document.getElementById('noButtsMsg');

    // State
    let availableButts = []; // array of buttNo strings

    // Initially disable returnQTY until weapon selected
    returnQtyInput.disabled = true;

    // When weapon changes: set hidden fields, fetch butts (POST JSON), enable qty
    weaponSelect.addEventListener('change', async function() {
        const selected = this.options[this.selectedIndex];
        const weaponId = selected.value;
        const weaponName = selected.dataset.name || '';

        // set hidden fields
        weaponIdHidden.value = weaponId || '';
        weaponNameHidden.value = weaponName || '';

        // reset UI & state
        availableButts = [];
        buttContainer.innerHTML = '';
        noButtsMsg.style.display = 'none';
        returnQtyInput.value = '';
        returnQtyInput.disabled = true;

        if (!weaponId) {
            return; // nothing selected
        }

        // call API (POST JSON body)
        try {
            const resp = await fetch('http://localhost:8080/api/butt-item/available', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    weaponId: String(weaponId)
                })
            });

            const json = await resp.json();

            if (!resp.ok) {
                console.error('Network error fetching butts', resp.status, json);
                noButtsMsg.textContent = 'Error fetching available butts.';
                noButtsMsg.style.display = 'block';
                return;
            }

            // Your API returns { code:200, data: [...] }
            if (json && Array.isArray(json.data) && json.data.length > 0) {
                availableButts = json.data.map(item => item.buttNo);
                noButtsMsg.style.display = 'none';
                // enable return qty input
                returnQtyInput.disabled = false;
                // if user already set qty, regenerate
                if (parseInt(returnQtyInput.value)) {
                    generateButtDropdowns();
                }
            } else {
                // no available butts
                noButtsMsg.textContent = 'No available butts for selected weapon.';
                noButtsMsg.style.display = 'block';
            }
        } catch (err) {
            console.error('API error:', err);
            noButtsMsg.textContent = 'Error contacting API. Check backend.';
            noButtsMsg.style.display = 'block';
        }
    });

    // regenerate dropdowns on return quantity change
    returnQtyInput.addEventListener('input', generateButtDropdowns);

    function generateButtDropdowns() {
        const qty = parseInt(returnQtyInput.value) || 0;
        buttContainer.innerHTML = '';

        // if no available butts, show message and return
        if (availableButts.length === 0) {
            if (qty > 0) {
                noButtsMsg.textContent = 'No available butts to fill the requested quantity.';
                noButtsMsg.style.display = 'block';
            }
            return;
        } else {
            noButtsMsg.style.display = 'none';
        }

        // // if requested quantity more than available, show a warning but still build selects
        // if (qty > availableButts.length) {
        //     const warn = document.createElement('div');
        //     warn.className = 'text-warning mb-2';
        //     warn.innerText = `Requested quantity (${qty}) is greater than available butts (${availableButts.length}).`;
        //     buttContainer.appendChild(warn);
        // }

        for (let i = 1; i <= qty; i++) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mb-2';

            // build options
            let optionsHtml = `<option value="">-- Select Butt No ${i} --</option>`;
            availableButts.forEach(b => {
                optionsHtml += `<option value="${b}">${b}</option>`;
            });

            wrapper.innerHTML = `
                <select class="form-select butt-dropdown" name="buttDetails[]" required>
                    ${optionsHtml}
                </select>
                <div class="duplicate-warning text-danger mt-1" style="display:none;">
                    Duplicate Butt Number is not allowed!
                </div>
            `;

            buttContainer.appendChild(wrapper);
        }

        attachDuplicateCheck();
    }

    function attachDuplicateCheck() {
        const dropdowns = Array.from(document.querySelectorAll('.butt-dropdown'));

        dropdowns.forEach(dd => {
            dd.addEventListener('change', function() {
                // collect selected values
                const values = dropdowns.map(d => d.value).filter(v => v);
                const duplicates = values.filter((v, idx, arr) => arr.indexOf(v) !== idx);

                // hide all warnings
                document.querySelectorAll('.duplicate-warning').forEach(w => w.style.display = 'none');

                if (duplicates.length > 0) {
                    // show warning for the changed/duplicate select and clear it
                    const warningDiv = this.nextElementSibling;
                    if (warningDiv) warningDiv.style.display = 'block';
                    this.value = '';
                }
            });
        });
    }

    // set hidden fields when user changes weapon (also already set earlier) - keep for safety
    document.getElementById("weapon_name_select").addEventListener("change", function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById("weaponId").value = selected.value || '';
        document.getElementById("weaponName").value = selected.dataset.name || '';
    });
</script>



<!-- Return Quantity Out Of Div Script -->
<script>
    (function() {
        // DOM references
        const weaponSelect = document.getElementById('weapon_name_select');
        const weaponIdHidden = document.getElementById('weaponId');
        const weaponNameHidden = document.getElementById('weaponName');
        const returnQtyInput = document.getElementById('returnQTY');
        const availableSpan = document.getElementById('available_weapon_display');
        const noButtsMsg = document.getElementById('noButtsMsg'); // optional message area if present

        if (!weaponSelect || !availableSpan || !returnQtyInput) {
            console.error('Required elements missing: #weapon_name_select, #available_weapon_display, #returnQTY');
            return;
        }

        // initially disable qty until backend validates
        returnQtyInput.disabled = true;
        availableSpan.innerText = '0';

        // Helper: update UI after API response
        function applyAvailableQty(n) {
            const qty = parseInt(n) || 0;
            availableSpan.innerText = qty;
            // enable only if > 0
            returnQtyInput.disabled = qty <= 0;
            if (qty <= 0 && typeof noButtsMsg !== 'undefined' && noButtsMsg) {
                noButtsMsg.textContent = 'No stock available for selected weapon.';
                noButtsMsg.style.display = 'block';
            } else if (noButtsMsg) {
                noButtsMsg.style.display = 'none';
            }
        }

        // Fetch with fetch API (preferred). If fetch fails and jQuery exists, fallback to $.ajax
        async function postWeaponId(weaponId) {
            const url = 'http://localhost:8080/api/butt-main-warehouse/getAvailableQuantityByWeaponId';
            const body = {
                weaponId: String(weaponId)
            };

            console.log('Sending to API:', url, body);

            // Try fetch
            try {
                const resp = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(body)
                });

                // debug status
                console.log('HTTP status:', resp.status, resp.ok);

                const json = await resp.json().catch(() => null);
                console.log('API returned (fetch):', json);

                // If fetch succeeded and JSON present, handle
                if (resp.ok && json) {
                    // some backends send code as string or number; handle both
                    if ((json.code === 200 || json.code === '200') && json.data) {
                        applyAvailableQty(json.data.availableQTY);
                        return json;
                    } else {
                        // backend returned an error payload
                        applyAvailableQty(0);
                        console.warn('API returned non-200 code:', json);
                        return json;
                    }
                } else {
                    // HTTP not ok or no json
                    applyAvailableQty(0);
                    console.error('Fetch response not ok or no JSON', resp.status, json);
                    return null;
                }

            } catch (fetchErr) {
                console.warn('Fetch failed, will try jQuery $.ajax if available. Error:', fetchErr);
                // fallback to jQuery if present
                if (window.jQuery) {
                    return new Promise(function(resolve, reject) {
                        $.ajax({
                            url: url,
                            type: 'POST',
                            contentType: 'application/json',
                            data: JSON.stringify(body),
                            dataType: 'json',
                            success: function(response) {
                                console.log('API returned (jQuery):', response);
                                if ((response.code === 200 || response.code === '200') && response.data) {
                                    applyAvailableQty(response.data.availableQTY);
                                    resolve(response);
                                } else {
                                    applyAvailableQty(0);
                                    resolve(response);
                                }
                            },
                            error: function(xhr, status, err) {
                                console.error('jQuery AJAX error:', status, err, xhr.responseText);
                                applyAvailableQty(0);
                                reject({
                                    status,
                                    err,
                                    body: xhr.responseText
                                });
                            }
                        });
                    });
                } else {
                    // no fallback available
                    applyAvailableQty(0);
                    console.error('No jQuery fallback available and fetch failed.');
                    return null;
                }
            }
        }

        // When user selects a weapon
        weaponSelect.addEventListener('change', async function() {
            const selected = this.options[this.selectedIndex];
            const weaponId = selected ? selected.value : '';
            const weaponName = selected ? (selected.dataset.name || '') : '';

            // set hidden fields exactly as you requested
            weaponIdHidden.value = weaponId || '';
            weaponNameHidden.value = weaponName || '';

            // reset UI
            returnQtyInput.value = '';
            availableSpan.innerText = '0';
            returnQtyInput.disabled = true;
            if (noButtsMsg) noButtsMsg.style.display = 'none';

            if (!weaponId) {
                console.warn('No weapon selected.');
                return;
            }

            // call backend with weaponId (exact shape)
            const res = await postWeaponId(weaponId);
            // res logged inside function — if further handling required you can add here
        });

        // live validation for returnQTY
        returnQtyInput.addEventListener('input', function() {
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