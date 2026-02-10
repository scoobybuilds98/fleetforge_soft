document.addEventListener("DOMContentLoaded", async function () {
  const leaseId = new URLSearchParams(window.location.search).get("id");

  if (!leaseId) {
    alert("Lease ID not found in URL.");
    return;
  }

  await loadCustomers();
  loadLeaseData(leaseId);

  const form = document.getElementById("editLeaseForm");
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    updateLease();
  });
});

async function loadCustomers() {
  const res = await fetch("/fleetforge/api/customers/get_all_customers.php");
  const json = await res.json();
  const select = document.getElementById("customer_id");
  select.innerHTML = "";

  if (json.success && Array.isArray(json.customers)) {
    json.customers.forEach(c => {
      const opt = document.createElement("option");
      opt.value = c.id;
      opt.textContent = c.company_name + " – " + c.contact_name;
      select.appendChild(opt);
    });
  }
}



function loadLeaseData(id) {
  fetch(`/fleetforge/api/leases/get_lease_details_api.php?id=${id}`)
    .then(res => res.json())
    .then(async data => {
      if (data.success) {
        await loadEquipmentDropdown(
          data.data.equipment_unit_id,
          `${data.data.equipment_unit} – ${data.data.template_name}`
        );
        populateForm(data.data);
      } else {
        alert(data.message);
      }
    })
    .catch(err => {
      console.error("Error loading lease:", err);
      alert("Failed to load lease data.");
    });
}


async function loadEquipmentDropdown(selectedId = null, selectedText = null) {
  const res = await fetch("/fleetforge/api/equipment/units/get_all_units.php");
  const json = await res.json();
  const select = document.getElementById("equipment_unit_id");
  select.innerHTML = "";

  if (json.success && Array.isArray(json.units)) {
    let found = false;

    json.units.forEach(unit => {
      const option = document.createElement("option");
      option.value = unit.id;
      option.textContent = `${unit.unit_number} – ${unit.template_name || 'Unknown Type'}`;
      if (unit.id == selectedId) found = true;
      select.appendChild(option);
    });

    if (!found && selectedId && selectedText) {
      const fallbackOption = document.createElement("option");
      fallbackOption.value = selectedId;
      fallbackOption.textContent = selectedText;
      select.appendChild(fallbackOption);
    }

    if (selectedId) {
      select.value = selectedId;
    }
  }
  console.log("Equipment list loaded:", json.units);

}



function populateForm(lease) {
  document.getElementById("lease_id").value = lease.id;
  document.getElementById("contract_number").value = lease.contract_number;

  // Customer (hidden)
  document.getElementById("customer_id").innerHTML = `<option value="${lease.customer_id}">${lease.customer_name}</option>`;
  document.getElementById("customer_id_hidden").value = lease.customer_id;


  // Dates & Rates
  document.getElementById("start_date").value = lease.start_date;
  document.getElementById("end_date").value = lease.end_date;
  document.getElementById("daily_rate").value = lease.daily_rate;
  document.getElementById("weekly_rate").value = lease.weekly_rate;
  document.getElementById("monthly_rate").value = lease.monthly_rate;
  document.getElementById("rate_notes").value = lease.rate_notes || "";

  // Mileage & Charges
  document.getElementById("estimated_mileage").value = lease.estimated_mileage;
  document.getElementById("estimated_mileage_rate").value = lease.estimated_mileage_rate;
  document.getElementById("early_return_credit").value = lease.early_return_credit;
  document.getElementById("late_return_penalty").value = lease.late_return_penalty;
  document.getElementById("manual_adjustments").value = lease.manual_adjustments;

  // Insurance/Warranty
  document.getElementById("insurance_opt_in").value = lease.insurance_opt_in;
  document.getElementById("insurance_cost").value = lease.insurance_cost;
  document.getElementById("warranty_opt_in").value = lease.warranty_opt_in;
  document.getElementById("warranty_cost").value = lease.warranty_cost;

  // Status/Notes
  document.getElementById("status").value = lease.status;
  document.getElementById("notes").value = lease.notes || "";
}


function updateLease() {
  const formData = new FormData(document.getElementById("editLeaseForm"));
  const data = {};

formData.forEach((value, key) => {

  const val = typeof value === 'string' ? value.trim() : value;

if (val === "") {
  data[key] = null;
} else if (!isNaN(val) && key !== "contract_number" && key !== "notes") {
  data[key] = Number(val);
} else {
  data[key] = val;
}

});


  fetch("/fleetforge/api/leases/update_lease_api.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data)
  })
    .then(res => res.json())
    .then(response => {
      if (response.success) {
        alert("Lease updated successfully.");
        window.location.href = "/fleetforge/dashboard/leases/leases.php";
      } else {
        alert("Failed to update lease: " + response.message);
      }
    })
    .catch(err => {
      console.error("Update error:", err);
      alert("An error occurred while updating the lease.");
    });
}
