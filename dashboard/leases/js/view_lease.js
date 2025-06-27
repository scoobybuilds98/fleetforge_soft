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
    container.innerHTML = `
        <div class="row">
            <div class="col-md-6 mb-2"><strong>Customer:</strong> ${lease.customer_name}</div>
            <div class="col-md-6 mb-2"><strong>Equipment Unit:</strong> ${lease.equipment_unit}</div>
            <div class="col-md-6 mb-2"><strong>Start Date:</strong> ${lease.start_date}</div>
            <div class="col-md-6 mb-2"><strong>End Date:</strong> ${lease.end_date}</div>
            <div class="col-md-6 mb-2"><strong>Status:</strong> <span class="badge bg-${statusColor(lease.status)}">${lease.status}</span></div>
            <div class="col-md-6 mb-2"><strong>Created By:</strong> ${lease.created_by}</div>
            <div class="col-md-4 mb-2"><strong>Daily Rate:</strong> $${lease.daily_rate}</div>
            <div class="col-md-4 mb-2"><strong>Weekly Rate:</strong> $${lease.weekly_rate}</div>
            <div class="col-md-4 mb-2"><strong>Monthly Rate:</strong> $${lease.monthly_rate}</div>
            <div class="col-md-4 mb-2"><strong>Est. Mileage:</strong> ${lease.estimated_mileage} mi</div>
            <div class="col-md-4 mb-2"><strong>Mileage Rate:</strong> $${lease.estimated_mileage_rate}</div>
            <div class="col-md-4 mb-2"><strong>Est. Mileage Charge:</strong> $${lease.estimated_mileage_charge}</div>
            <div class="col-md-4 mb-2"><strong>Insurance:</strong> ${lease.insurance_opt_in ? 'Yes ($' + lease.insurance_cost + ')' : 'No'}</div>
            <div class="col-md-4 mb-2"><strong>Warranty:</strong> ${lease.warranty_opt_in ? 'Yes ($' + lease.warranty_cost + ')' : 'No'}</div>
            <div class="col-md-4 mb-2"><strong>Final Charge:</strong> $${lease.final_total_charge}</div>
            <div class="col-md-12 mb-2"><strong>Notes:</strong><br>${lease.notes || '—'}</div>
            <div class="col-md-12 mb-2"><strong>Files:</strong><br>
                ${renderFileLink(lease.contract_file, 'Contract')}
                ${renderFileLink(lease.inspection_in_file, 'Inspection In')}
                ${renderFileLink(lease.inspection_out_file, 'Inspection Out')}
            </div>
        </div>
    `;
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

function openDeleteLeaseModal() {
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
