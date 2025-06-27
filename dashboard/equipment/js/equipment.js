document.addEventListener('DOMContentLoaded', () => {
    loadTemplates();
    loadUnits();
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
                <div class="btn-group">
                  <a href="pages/templates/view_template.php?id=${t.id}" class="btn btn-view">View</a>
                  <a href="pages/templates/edit_template.php?id=${t.id}" class="btn btn-edit">Edit</a>
                  <button class="btn btn-delete" onclick="deleteTemplate(${t.id})">Delete</button>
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

      // Initialize filters/sorting
      initStandardDataTable("#templatesTable", 0); // default sort by Name
    });
}


// Load Equipment Units
// function loadUnits() {
//     fetch('/fleetforge/api/equipment/units/get_all_units.php')
//         .then(res => res.json())
//         .then(json => {
//             let html = `
//                 <table class="table table-striped table-bordered">
//                     <thead>
//                         <tr>
//                             <th>Unit #</th>
//                             <th>Template</th>
//                             <th>VIN</th>
//                             <th>Status</th>
//                             <th>Yard</th>
//                             <th>Ownership</th>
//                             <th>Mileage</th>
//                             <th>Actions</th>
//                         </tr>
//                     </thead>
//                     <tbody>
//             `;
//                 if (json.success && json.units && json.units.length > 0) {
//                 json.units.forEach(u => {
//                     html += `
//                         <tr>
//                             <td>${u.unit_number}</td>
//                             <td>${u.template_name ?? ''}</td>
//                             <td>${u.vin ?? ''}</td>
//                             <td>${
//                                 u.tags && JSON.parse(u.tags).length
//                                     ? (() => {
//                                         const tag = JSON.parse(u.tags)[0];
//                                         let color = 'secondary';

//                                         if (tag === 'Ready for Lease') color = 'success';
//                                         else if (tag === 'Maintenance') color = 'warning';
//                                         else if (tag === 'Damaged' || tag === 'Total Loss') color = 'danger';
//                                         else if (tag === 'In Service') color = 'primary';
//                                         else if (tag === 'Out of Service') color = 'dark';

//                                         return `<span class="badge badge-${color}">${tag}</span>`;
//                                     })()
//                                     : '<span class="text-muted">—</span>'
//                             }</td>
//                             <td>${u.yard_location ?? ''}</td>
//                             <td>${u.ownership_type}</td>
//                             <td>${u.mileage ?? 0}</td>
//                             <td>
//                                 <div class="btn-group">
//                                 <a href="pages/units/view_unit.php?id=${u.id}" class="btn btn-view">View</a>
//                                 <a href="pages/units/edit_unit.php?id=${u.id}" class="btn btn-edit">Edit</a>
//                                 <button class="btn btn-delete" onclick="deleteUnit(${u.id})">Delete</button>
//                                 </div>
//                             </td>
//                         </tr>
//                     `;
//                 });
//             } else {
//                 html += `<tr><td colspan="8" class="text-center">No equipment units found.</td></tr>`;
//             }

//             html += `</tbody></table>`;
//             document.getElementById('unitTableContainer').innerHTML = html;
//         });
// }

function loadUnits() {
  fetch('/fleetforge/api/equipment/units/get_all_units.php')
    .then(res => res.json())
    .then(json => {
      let html = `
        <table class="table table-striped table-bordered align-middle" id="equipmentUnitsTable">
          <thead class="table-light">
            <tr>
              <th>Unit #</th>
              <th>Template</th>
              <th>VIN</th>
              <th>Status</th>
              <th>Yard</th>
              <th>Ownership</th>
              <th>Mileage</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tfoot>
            <tr class="filter-row">
              <th><input type="text" class="form-control form-control-sm" placeholder="Unit #"></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="Template"></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="VIN"></th>
              <th></th>
              <th><input type="text" class="form-control form-control-sm" placeholder="Yard"></th>
              <th>
                <select class="form-select form-select-sm">
                  <option value="">All</option>
                  <option value="owned">Owned</option>
                  <option value="rented">Rented</option>
                </select>
              </th>
              <th></th>
              <th></th>
            </tr>
          </tfoot>
          <tbody>
      `;

      if (json.success && json.units && json.units.length > 0) {
        json.units.forEach(u => {
          const tagBadge = (() => {
            try {
              const tag = JSON.parse(u.tags)[0];
              let color = 'secondary';

              if (tag === 'Ready for Lease') color = 'success';
              else if (tag === 'Maintenance') color = 'warning';
              else if (tag === 'Damaged' || tag === 'Total Loss') color = 'danger';
              else if (tag === 'In Service') color = 'primary';
              else if (tag === 'Out of Service') color = 'dark';

              return `<span class="badge bg-${color}">${tag}</span>`;
            } catch {
              return '<span class="text-muted">—</span>';
            }
          })();

          html += `
            <tr>
              <td>${u.unit_number}</td>
              <td>${u.template_name ?? ''}</td>
              <td>${u.vin ?? ''}</td>
              <td>${tagBadge}</td>
              <td>${u.yard_location ?? ''}</td>
              <td>${u.ownership_type ?? ''}</td>
              <td>${u.mileage ?? 0}</td>
              <td>
                <div class="btn-group">
                  <a href="pages/units/view_unit.php?id=${u.id}" class="btn btn-view">View</a>
                  <a href="pages/units/edit_unit.php?id=${u.id}" class="btn btn-edit">Edit</a>
                  <button class="btn btn-delete" onclick="deleteUnit(${u.id})">Delete</button>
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

      initStandardDataTable('#equipmentUnitsTable', 0); // sort by Unit #
    });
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
    if (!confirm("Are you sure you want to delete this equipment unit?")) return;
    fetch(`/fleetforge/api/equipment/units/delete_unit.php?id=${id}`)
        .then(res => res.json())
        .then(json => {
            if (json.success) loadUnits();
            else alert(json.error || "Failed to delete equipment unit.");
        });
}
