document.addEventListener('DOMContentLoaded', () => {
    loadTemplates();
    loadUnits(); // load initial units

    document.getElementById('toggleInactiveUnits').addEventListener('change', function () {
        const showInactive = this.checked;
        loadUnits(showInactive);
    });
});


// Load Equipment Templates
function loadTemplates() {
  fetch('/fleetforge/api/equipment/templates/get_all_templates.php')
    .then(res => res.json())
    .then(json => {
      let html = `
        <div class="table-wrapper">
          <table class="table table-striped table-bordered align-middle" id="templatesTable">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Axles</th>
                <th>Wheel / Tire</th>
                <th>Ownership</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tfoot>
              <tr class="filter-row">
                <th><input type="text" class="form-control form-control-sm" placeholder="Name"></th>
                <th><input type="text" class="form-control form-control-sm" placeholder="Brand"></th>
                <th><input type="text" class="form-control form-control-sm" placeholder="Model"></th>
                <th><input type="text" class="form-control form-control-sm" placeholder="Axles"></th>
                <th><input type="text" class="form-control form-control-sm" placeholder="Wheel / Tire"></th>
                <th>
                  <select class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="Owned">Owned</option>
                    <option value="Leased">Leased</option>
                  </select>
                </th>
                <th></th>
              </tr>
            </tfoot>
            <tbody>
      `;

      if (json.success && json.data.length > 0) {
        json.data.forEach(t => {
          html += `
            <tr>
              <td>${t.name}</td>
              <td>${t.brand}</td>
              <td>${t.model}</td>
              <td>${t.default_axle_count ?? ''}</td>
              <td>${t.default_wheel_size ?? ''} / ${t.default_tire_size ?? ''}</td>
              <td>${t.default_ownership_type}</td>
              <td>
                <div class="action-icons">
                  <a href="pages/templates/view_template.php?id=${t.id}"  class="icon-btn" title="View"><img src="/fleetforge/assets/icons/view.png" alt="View"></a>
                  <a href="pages/templates/edit_template.php?id=${t.id}"  class="icon-btn" title="Edit"><img src="/fleetforge/assets/icons/edit.png" alt="Edit"></a>
                  <button onclick="deleteTemplate(${t.id})" class="icon-btn" title="Delete"><img src="/fleetforge/assets/icons/delete.png" alt="Delete"></button>
                </div>
              </td>
            </tr>
          `;
        });
      } else {
        html += `<tr><td colspan="7" class="text-center text-muted">No templates found.</td></tr>`;
      }

      html += `</tbody></table></div>`;
      document.getElementById('templateTableContainer').innerHTML = html;

      console.log("Total units rendered:", document.querySelectorAll("#equipmentUnitsTable tbody tr").length);

      // Initialize filters/sorting
      initStandardDataTable("#templatesTable", 0); // default sort by Name
    });
}


// Load Equipment Units

function loadUnits(includeInactive = false) {
  const url = includeInactive 
    ? '/fleetforge/api/equipment/units/get_all_units.php?include_inactive=true'
    : '/fleetforge/api/equipment/units/get_all_units.php';

  fetch(url)
    .then(res => res.json())
    .then(json => {
      let html = `
        <table class="table table-striped table-bordered align-middle" id="equipmentUnitsTable">
          <thead class="table-light">
            <tr>
              <th>Unit #</th>
              <th>Equipment Type</th>
              <th>VIN</th>
              <th>Status</th>
              <th>Yard</th>
              <th>Active Lease</th>
              <th>Mileage</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tfoot>
            <tr class="filter-row">
              <th><input type="text" class="form-control form-control-sm" placeholder="Unit #"></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="Equipment Type"></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="VIN"></th>
              <th>
                <select class="form-select form-select-sm">
                  <option value="">All</option>
                  <option value="available">Available</option>
                  <option value="reserved">Reserved</option>
                  <option value="on_lease">On Lease</option>
                  <option value="maintenance">Maintenance</option>
                  <option value="inactive">Inactive</option>
                </select>
              </th>
              <th><input type="text" class="form-control form-control-sm" placeholder="Yard"></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="Lease #"></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="Mileage"></th>
              <th></th>
            </tr>
          </tfoot>
          <tbody>
      `;

      if (json.success && json.units && json.units.length > 0) {
        json.units.forEach(u => {
          const statusBadge = `<span class="badge bg-${statusColor(u.status)}">${u.status}</span>`;
          const activeLease = (u.lease_contract_number && u.lease_id)
            ? `<a href="/fleetforge/dashboard/leases/pages/view_lease.php?id=${u.lease_id}">${u.lease_contract_number}</a>`
            : '<span class="text-muted">—</span>';

          html += `
            <tr>
              <td>${u.unit_number}</td>
              <td>${u.template_name ?? ''}</td>
              <td>${u.vin ?? ''}</td>
              <td>${statusBadge}</td>
              <td>${u.yard_location ?? '—'}</td>
              <td>${activeLease}</td>
              <td>${u.mileage ?? 0}</td>
              <td>
                <div class="action-icons">
                  <a href="pages/units/view_unit.php?id=${u.id}"  class="icon-btn" title="View">   <img src="/fleetforge/assets/icons/view.png" alt="View"></a>
                  <a href="pages/units/edit_unit.php?id=${u.id}"  class="icon-btn" title="Edit"><img src="/fleetforge/assets/icons/edit.png" alt="Edit"></a>
                  <button onclick="deleteUnit(${u.id})"  class="icon-btn" title="Delete"><img src="/fleetforge/assets/icons/delete.png" alt="Delete"></button>
                </div>
              </td>
            </tr>
          `;
        });
      } else {
        html += `<tr><td colspan="8" class="text-center text-muted">No equipment units found.</td></tr>`;
      }

      html += `</tbody></table>`;
      document.getElementById('unitTableContainer').innerHTML = html;
    console.log("Total units received:", json.units?.length ?? 0);
      console.log("Response from get_all_units:", json);
  


      if (json.units.length > 0) {
  initStandardDataTable('#equipmentUnitsTable', 0);
}

    });
}


// Utility for consistent status badge color
function statusColor(status) {
  switch (status) {
    case "available": return "success";
    case "reserved": return "warning";
    case "on_lease": return "primary";
    case "maintenance": return "info";
    case "inactive": return "secondary";
    default: return "light";
  }
}

// Delete Template
function deleteTemplate(id) {
    if (!confirm("Are you sure you want to delete this template?")) return;
    fetch(`/fleetforge/api/equipment/templates/delete_template.php?id=${id}`)
        .then(res => res.json())
        .then(json => {
            if (json.success) loadTemplates();
            else alert(json.error || "Failed to delete template.");
        });
}

// Delete Unit
function deleteUnit(id) {
  if (!confirm("Are you sure you want to delete this unit?")) return;

  fetch(`/fleetforge/api/equipment/units/delete_unit.php?id=${id}`)
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert("Unit marked as inactive.");
        location.reload();
      } else {
        alert("Error: " + data.error);
      }
    })
    .catch(err => {
      console.error("Delete error:", err);
      alert("An error occurred.");
    });
}

