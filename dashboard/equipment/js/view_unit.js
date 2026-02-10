const id = new URLSearchParams(window.location.search).get("id");

// Fetch unit details
fetch(`/fleetforge/api/equipment/units/get_unit_details.php?id=${id}`)
  .then(res => res.json())
  .then(json => {
    const wrapper = document.getElementById("unitDetails");

    if (!json.success) {
      wrapper.innerHTML = `<p class="text-danger">Unit not found.</p>`;
      return;
    }

    const u = json.data;

    wrapper.innerHTML = `
      ${renderCard("General Info", [
        renderField("Unit Number", u.unit_number),
        renderField("VIN", u.vin),
        renderField("Status", renderBadge(u.status)),
        renderField("Tracking Provider", u.tracking_provider),
        renderField("GPS Device ID", u.gps_device_id),
        renderField("Mileage", `${u.mileage} mi`)
      ])}

      ${renderCard("Ownership & Location", [
        renderField("Ownership Type", u.ownership_type),
        renderField("Yard Location", u.yard_location),
        renderField("Owner Company ID", u.owner_company_id || '—')
      ])}

      ${renderCard("Equipment Specs", [
        renderField("Wheel Size", u.wheel_size),
        renderField("Tire Size", u.tire_size),
        renderField("Axle Count", u.axle_count)
      ])}

      ${renderCard("Compliance & Registration", [
        renderField("License Plate", u.license_plate),
        renderField("License State", u.license_state),
        renderField("CVI Expiry", u.cvi_expiry),
        renderField("MVI Expiry", u.mvi_expiry),
        renderField("Registration Expiry", u.registration_expiry),
        renderField("Insurance Expiry", u.insurance_expiry)
      ])}

      ${renderCard("Inspection & Notes", [
        renderField("Inspection Notes", u.inspection_notes),
        renderField("General Notes", u.notes),
        renderField("Tags", formatTags(u.tags))
      ])}

      ${renderCard("System Fields", [
        renderField("Created At", u.created_at),
        renderField("Updated At", u.updated_at),
        renderField("Lease Count", u.lease_count)
      ])}
    `;

    loadStatusHistory(id);
    loadLeaseHistory(id);
  });

// ====================== Utilities ======================

function renderCard(title, fieldsHtml) {
  return `
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-light"><strong>${title}</strong></div>
      <div class="card-body row gx-4 gy-3">
        ${fieldsHtml.join("")}
      </div>
    </div>
  `;
}

function renderField(label, value) {
  return `
    <div class="col-md-4 mb-4 d-flex">
      <div class="field-box flex-fill">
        <div class="field-label">${label}</div>
        <div class="field-value">${value ?? '<span class="text-muted">—</span>'}</div>
      </div>
    </div>
  `;
}

function renderBadge(status) {
  const map = {
    available: 'success',
    reserved: 'warning',
    on_lease: 'primary',
    maintenance: 'info',
    inactive: 'secondary'
  };
  const color = map[status] || 'light';
  return `<span class="badge bg-${color}">${status}</span>`;
}

function formatTags(json) {
  if (!json) return '<span class="text-muted">—</span>';
  try {
    const tags = JSON.parse(json);
    return tags.length ? tags.join(', ') : '<span class="text-muted">—</span>';
  } catch (e) {
    return `<span class="text-muted">Invalid</span>`;
  }
}

function statusColor(status) {
  const map = {
    available: 'success',
    reserved: 'warning',
    on_lease: 'primary',
    maintenance: 'info',
    inactive: 'secondary',
    pending: 'warning',
    active: 'success',
    completed: 'secondary',
    cancelled: 'danger',
    deleted: 'dark'
  };
  return map[status] || 'light';
}

// ====================== History Loaders ======================

function loadStatusHistory(unitId) {
  fetch(`/fleetforge/api/equipment/units/get_status_changes.php?unit_id=${unitId}`)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("statusChangeBody");
      tbody.innerHTML = "";

      if (!data.success || !data.data || data.data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-muted text-center">No status change history found.</td></tr>`;
        return;
      }

      data.data.forEach(row => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td><span class="badge bg-${statusColor(row.old_status)}">${row.old_status}</span></td>
          <td><span class="badge bg-${statusColor(row.new_status)}">${row.new_status}</span></td>
          <td>${row.changed_by}</td>
          <td>${row.reason || '-'}</td>
          <td>
            ${row.contract_number 
              ? `<a href="/fleetforge/dashboard/leases/pages/view_lease.php?id=${row.lease_id}">Lease: ${row.contract_number}</a>`
              : '<span class="text-muted">—</span>'}
          </td>
          <td>${new Date(row.changed_at).toLocaleString()}</td>
        `;
        tbody.appendChild(tr);
      });
    })
    .catch(err => {
      console.error("Failed to load status history", err);
    });
}

function loadLeaseHistory(unitId) {
  fetch(`/fleetforge/api/leases/get_leases_for_unit.php?unit_id=${unitId}`)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("leaseHistoryBody");
      tbody.innerHTML = "";

      if (!data.success || !data.data || data.data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="4" class="text-muted text-center">No lease history found for this unit.</td></tr>`;
        return;
      }

      data.data.forEach(row => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td><a href="/fleetforge/dashboard/leases/pages/view_lease.php?id=${row.lease_id}">${row.contract_number}</a></td>
          <td>${row.customer_name}</td>
          <td>${row.start_date} → ${row.end_date || '—'}</td>
          <td><span class="badge bg-${statusColor(row.status)}">${row.status}</span></td>
        `;
        tbody.appendChild(tr);
      });
    })
    .catch(err => {
      console.error("Failed to load lease history", err);
    });
}
