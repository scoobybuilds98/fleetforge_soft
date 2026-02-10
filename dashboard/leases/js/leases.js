document.addEventListener("DOMContentLoaded", function () {
    loadOpenLeases();
    loadClosedLeases();
     loadDeletedLeases(); // NEW
});

function loadOpenLeases() {
    fetch('/fleetforge/api/leases/get_open_leases_api.php')
        .then(res => res.json())
        .then(json => {
            console.log("Open leases:", json);
            if (json.success) populateLeaseTable(json.data, "openLeasesTable");
        })
        .catch(err => console.error("Error loading open leases:", err));
}


function loadClosedLeases() {
    fetch('/fleetforge/api/leases/get_closed_leases_api.php')
        .then(res => res.json())
        .then(json => {
            console.log("Closed leases:", json);
            if (json.success) populateLeaseTable(json.data, "closedLeasesTable");
        })
        .catch(err => console.error("Error loading closed leases:", err));
}

function loadDeletedLeases() {
    fetch('/fleetforge/api/leases/get_deleted_leases_api.php')
        .then(res => res.json())
        .then(json => {
            console.log("Deleted leases:", json);
            if (json.success) populateLeaseTable(json.data, "deletedLeasesTable");
        })
        .catch(err => console.error("Error loading deleted leases:", err));
}





function populateLeaseTable(leases, tableId) {
  const tbody = document.querySelector(`#${tableId} tbody`);
  tbody.innerHTML = "";

  if (!leases || leases.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="text-muted text-center">No leases found.</td></tr>`;
    return;
  }

  leases.forEach(lease => {
    const row = document.createElement("tr");

    // Set up action buttons based on lease status
    let actionButtons = '';

    if (lease.status === "active" || lease.status === "pending") {
      actionButtons = `
        <button  class="icon-btn" onclick="changeLeaseStatus(${lease.id}, 'completed')" title="Close"> <img src="/fleetforge/assets/icons/close.png" alt="Close"></button>
      `;
    } else if (lease.status === "completed" || lease.status === "cancelled") {
      actionButtons = `
        <button onclick="changeLeaseStatus(${lease.id}, 'active')"  class="icon-btn" title="Restore"><img src="/fleetforge/assets/icons/restore.png" alt="Restore"></button>
      `;
    }

    row.innerHTML = `
      <td>${lease.contract_number || lease.id}</td>
      <td>${lease.customer_contact_name ?? 'Unknown'} – (${lease.customer_company_name ?? 'N/A'})</td>
      <td>${lease.unit_number ?? '—'} – ${lease.template_name ?? '—'}</td>
      <td>${lease.start_date}</td>
      <td><span class="badge bg-${statusColor(lease.status)}">${lease.status}</span></td>
      <td>
        <div class="action-icons">
          <a href="pages/view_lease.php?id=${lease.id}" class="icon-btn" title="View">  <img src="/fleetforge/assets/icons/view.png" alt="View"></a>
          ${lease.status !== 'deleted' ? `<a href="pages/edit_lease.php?id=${lease.id}" class="icon-btn" title="Edit"> <img src="/fleetforge/assets/icons/edit.png" alt="Edit"></a>` : ''}
          ${lease.status !== 'deleted' ? actionButtons : ''}
        </div>
      </td>
    `;

    tbody.appendChild(row);
  });

  // Reinit filters and sorting
  document.querySelectorAll(`#${tableId} .filter-row input.date-filter`).forEach(input => {
    flatpickr(input, { dateFormat: "Y-m-d", allowInput: true });
  });

  initStandardDataTable(`#${tableId}`, 3, 'desc'); // Sort by start_date
}



function statusColor(status) {
    switch (status) {
        case "active": return "success";
        case "completed": return "secondary";
        case "cancelled": return "danger";
        case "pending": return "warning";
        default: return "light";
    }
}

function deleteLease(id) {
    if (!confirm("Are you sure you want to delete this lease?")) return;

    fetch(`/fleetforge/api/leases/delete_lease_api.php?id=${id}`, {
        method: 'DELETE'
    })
        .then(res => res.json())
        .then(json => {
            if (json.success) {
                alert("Lease deleted.");
                location.reload();
            } else {
                alert("Error deleting lease.");
            }
        })
        .catch(err => {
            console.error("Delete error:", err);
            alert("An error occurred.");
        });
}


function changeLeaseStatus(id, newStatus) {
    const label = newStatus === 'completed' ? 'close' : 're-activate';
    if (!confirm(`Do you really want to ${label} this lease?`)) return;

    fetch("/fleetforge/api/leases/update_lease_status_api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id, status: newStatus, updated_by: 'admin' })
    })
        .then(res => res.json())
        .then(json => {
            if (json.success) {
                alert(`Lease successfully ${label}d.`);
                location.reload();
            } else {
                alert("Error updating lease status: " + json.message);
            }
        })
        .catch(err => {
            console.error("Error updating lease status:", err);
            alert("An error occurred.");
        });
}


