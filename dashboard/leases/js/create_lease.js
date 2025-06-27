document.addEventListener("DOMContentLoaded", function () {
    loadCustomers();
    loadAvailableEquipment();

    document.getElementById("createLeaseForm").addEventListener("submit", function (e) {
        e.preventDefault();
        submitLeaseForm();
    });
});

function loadCustomers() {
    fetch("/fleetforge/api/customers/get_all_customers.php")
        .then(res => res.json())
        .then(json => {
            const select = document.getElementById("customer_id");
            select.innerHTML = `<option value="">-- Select Customer --</option>`;

            if (json.success && Array.isArray(json.customers)) {
                json.customers.forEach(c => {
                    const opt = document.createElement("option");
                    opt.value = c.id;
                    opt.textContent = `${c.contact_name} (${c.company_name || "No Contact"})`;
                    select.appendChild(opt);
                });
            } else {
                select.innerHTML = `<option value="">No customers found</option>`;
            }
        })
        .catch(err => {
            console.error("Error loading customers:", err);
        });
}


function loadAvailableEquipment() {
    fetch("/fleetforge/api/equipment/units/get_available_units.php")
        .then(res => res.json())
        .then(json => {
            const select = document.getElementById("equipment_unit_id");
            select.innerHTML = `<option value="">-- Select Equipment Unit --</option>`;

            if (!json.success || !Array.isArray(json.units)) return;

            json.units.forEach(u => {
                const opt = document.createElement("option");
                opt.value = u.id;
                opt.textContent = `UNIT (${u.unit_number}) - ${u.template_name || "Unknown"}`;
                select.appendChild(opt);
            });
        })
        .catch(err => {
            console.error("Error loading equipment:", err);
        });
}



function submitLeaseForm() {
    const form = document.getElementById("createLeaseForm");
    const formData = new FormData(form);

    fetch("/fleetforge/api/leases/create_lease_api.php", {
        method: "POST",
        body: formData
    })
        .then(res => res.json())
        .then(json => {
            if (json.success) {
                alert("Lease created successfully!");
                window.location.href = "/fleetforge/dashboard/leases/leases.php";
            } else {
                alert("Error: " + json.message);
            }
        })
        .catch(err => {
            console.error("Error submitting lease:", err);
            alert("Something went wrong.");
        });
}
