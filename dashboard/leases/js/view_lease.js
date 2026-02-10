document.addEventListener("DOMContentLoaded", function () {
const leaseId = new URLSearchParams(window.location.search).get("id");


    if (!leaseId) {
        document.getElementById("leaseDetails").innerHTML = "<div class='alert alert-danger'>No lease ID provided.</div>";
        return;
    }

    fetch(`/fleetforge/api/leases/get_lease_details_api.php?id=${leaseId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data) {
                renderLeaseDetails(data.data);
            } else {
                document.getElementById("leaseDetails").innerHTML = `<div class='alert alert-warning'>${data.message}</div>`;
            }
        })
        .catch(err => {
            console.error("Error:", err);
            document.getElementById("leaseDetails").innerHTML = "<div class='alert alert-danger'>Failed to load lease data.</div>";
        });
});

function renderLeaseDetails(lease) {
  const container = document.getElementById("leaseDetails");
  container.innerHTML = '';

  // Section: Header with Export Button
  container.innerHTML += `
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Lease Contract #${lease.contract_number}</h4>
      <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">Export to PDF</button>
    </div>
  `;

  // Section: Snapshot Info
container.innerHTML = `

  <div class="view-section">
    <h5>Customer & Equipment</h5>
    <div class="row">
      <div class="col-md-4"><strong>Customer:</strong> ${lease.customer_name_snapshot}</div>
      <div class="col-md-4"><strong>Company:</strong> ${lease.company_name_snapshot}</div>
      <div class="col-md-4"><strong>Unit:</strong> ${lease.unit_number_snapshot} (${lease.template_name_snapshot})</div>
    </div>
  </div>

  <div class="view-section">
    <h5>Lease Dates & Status</h5>
    <div class="row">
      <div class="col-md-4"><strong>Start Date:</strong> ${lease.start_date}</div>
      <div class="col-md-4"><strong>End Date:</strong> ${lease.end_date || '—'}</div>
      <div class="col-md-4"><strong>Status:</strong> <span class="badge bg-${statusColor(lease.status)}">${lease.status}</span></div>
    </div>
  </div>

  <div class="view-section">
    <h5>Rates & Charges</h5>
    <div class="row">
      <div class="col-md-3"><strong>Daily Rate:</strong> $${lease.daily_rate}</div>
      <div class="col-md-3"><strong>Weekly Rate:</strong> $${lease.weekly_rate}</div>
      <div class="col-md-3"><strong>Monthly Rate:</strong> $${lease.monthly_rate}</div>
      <div class="col-md-3"><strong>Mileage Rate:</strong> $${lease.estimated_mileage_rate}</div>
      <div class="col-md-3"><strong>Est. Mileage:</strong> ${lease.estimated_mileage} mi</div>
      <div class="col-md-3"><strong>Est. Charge:</strong> $${lease.estimated_mileage_charge}</div>
      <div class="col-md-3"><strong>Final Charge:</strong> $${lease.final_total_charge}</div>
      <div class="col-md-3"><strong>Rate Notes:</strong> ${lease.rate_notes || '—'}</div>
    </div>
  </div>

  <div class="view-section">
    <h5>Adjustments & Add-ons</h5>
    <div class="row">
      <div class="col-md-3"><strong>Early Credit:</strong> $${lease.early_return_credit}</div>
      <div class="col-md-3"><strong>Late Penalty:</strong> $${lease.late_return_penalty}</div>
      <div class="col-md-3"><strong>Manual Adjustments:</strong> $${lease.manual_adjustments}</div>
      <div class="col-md-3"><strong>Insurance:</strong> ${lease.insurance_opt_in ? `Yes ($${lease.insurance_cost})` : 'No'}</div>
      <div class="col-md-3"><strong>Warranty:</strong> ${lease.warranty_opt_in ? `Yes ($${lease.warranty_cost})` : 'No'}</div>
    </div>
  </div>

  <div class="view-section">
    <h5>Notes & Documents</h5>
    <div class="row">
      <div class="col-md-12"><strong>Notes:</strong><br>${lease.notes || '—'}</div>
      <div class="col-md-12"><strong>Files:</strong><br>
        ${renderFileLink(lease.contract_file, 'Contract')}
        ${renderFileLink(lease.inspection_in_file, 'Inspection In')}
        ${renderFileLink(lease.inspection_out_file, 'Inspection Out')}
      </div>
    </div>
  </div>

  <div class="view-section">
    <h5>Audit Info</h5>
    <div class="row">
      <div class="col-md-4"><strong>Created By:</strong> ${lease.created_by}</div>
      <div class="col-md-4"><strong>Updated By:</strong> ${lease.updated_by}</div>
      <div class="col-md-4"><strong>Created At:</strong> ${lease.created_at}</div>
      <div class="col-md-4"><strong>Updated At:</strong> ${lease.updated_at}</div>
    </div>
  </div>
`;


  // Section: Equipment Snapshot
  if (lease.equipment_snapshot_json) {
    const snapshot = JSON.parse(lease.equipment_snapshot_json);
    const fieldsToShow = {
      unit_number: 'Unit Number',
      vin: 'VIN',
      license_plate: 'License Plate',
      license_state: 'License State',
      yard_location: 'Yard Location',
      wheel_size: 'Wheel Size',
      tire_size: 'Tire Size',
      axle_count: 'Axle Count',
      gps_device_id: 'GPS Device ID',
      tracking_provider: 'Tracking Provider',
      ownership_type: 'Ownership Type',
      tags: 'Tags',
      status: 'Status',
      cvi_expiry: 'CVI Expiry',
      registration_expiry: 'Registration Expiry',
      mvi_expiry: 'MVI Expiry',
      insurance_expiry: 'Insurance Expiry',
      inspection_notes: 'Inspection Notes',
      notes: 'Notes',
      mileage: 'Mileage'
    };

    let rows = '';
    for (const [key, label] of Object.entries(fieldsToShow)) {
      let value = snapshot[key] ?? '—';
      if (key === 'tags' && value && typeof value === 'string') {
        try {
          const parsed = JSON.parse(value);
          value = Array.isArray(parsed) ? parsed.join(', ') : value;
        } catch {}
      }
      rows += `<div class="col-md-3 mb-2"><strong>${label}:</strong><br>${value}</div>`;
    }

    container.innerHTML += `
      <div class="mb-4">
        <h5 class="view-section-title">Equipment Snapshot (at Lease Time)</h5>
        <div class="row">${rows}</div>
      </div>
    `;
  }
}




function renderFileLink(filePath, label) {
    if (!filePath) return `<span>${label}: Not uploaded</span><br>`;
    return `<a href="/fleetforge/uploads/${filePath}" target="_blank">${label}</a><br>`;
}

function statusColor(status) {
    switch (status) {
        case "active": return "success";
        case "pending": return "warning";
        case "completed": return "secondary";
        case "cancelled": return "danger";
        default: return "light";
    }
}

function openDeleteLeaseModal(leaseId) {
  const input = document.getElementById("deleteLeaseId"); // match modal input ID
  if (!input) {
    console.error("❌ Could not find #deleteLeaseId in the DOM");
    return;
  }

  input.value = leaseId;

  document.getElementById("deleteConfirmationInput").value = "";
  document.getElementById("deleteError").classList.add("d-none");
  const modal = new bootstrap.Modal(document.getElementById("deleteLeaseModal"));
  modal.show();
}


function confirmLeaseDeletion() {
    const confirmation = document.getElementById("deleteConfirmationInput").value.trim();
    const leaseId = new URLSearchParams(window.location.search).get("id");

    if (confirmation !== "DELETE") {
        document.getElementById("deleteError").classList.remove("d-none");
        return;
    }

    fetch("/fleetforge/api/leases/delete_lease_api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ lease_id: leaseId, confirmation: "DELETE" })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("Lease deleted successfully.");
            window.location.href = "/fleetforge/dashboard/leases/leases.php";
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => {
        console.error("Deletion error:", err);
        alert("Server error while deleting lease.");
    });
}

function triggerPermanentDelete(button) {
  const leaseId = button.getAttribute('data-lease-id');
  const contractNumber = button.getAttribute('data-contract');
  confirmPermanentLeaseDelete(leaseId, contractNumber);
}

function confirmPermanentLeaseDelete(leaseId, contractNumber) {
  document.getElementById('permDeleteLeaseLabel').innerText = `#${contractNumber}`;
  document.getElementById('permDeleteLeaseId').value = leaseId;
  document.getElementById('permDeleteLeaseKeyword').value = '';
  new bootstrap.Modal(document.getElementById('deletePermanentModal')).show();
}

function submitPermanentLeaseDelete() {
  const leaseId = document.getElementById('permDeleteLeaseId').value;
  const keyword = document.getElementById('permDeleteLeaseKeyword').value.trim().toLowerCase();

  if (keyword !== 'delete') {
    alert("You must type 'delete' to proceed.");
    return;
  }

  fetch('/fleetforge/api/leases/delete_lease_permanently.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      lease_id: leaseId,
      confirmation: keyword
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      alert("Lease permanently deleted.");
      window.location.href = "/fleetforge/dashboard/leases/leases.php";
    } else {
      alert(data.message || "Deletion failed.");
    }
  })
  .catch(err => {
    console.error("Delete error:", err);
    alert("Request failed.");
  });
}
