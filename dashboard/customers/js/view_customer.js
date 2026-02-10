const customerId = new URLSearchParams(window.location.search).get("id");
loadRateHistory(customerId);

async function loadCustomer() {
  if (!customerId) return;

  const res = await fetch(`/fleetforge/api/customers/get_customer_details.php?id=${customerId}`);
  const customer = await res.json();

  if (!customer || !customer.id) {
    document.getElementById("customerInfo").innerHTML = "<p class='text-danger'>Customer not found.</p>";
    return;
  }
const label = document.getElementById("customerLabel");
if (label) {
  label.textContent = `— ${customer.contact_name || 'N/A'} (${customer.company_name || 'No Company'})`;
}

let html = `
  <!-- Header Block -->

  <div class="row gy-4">
    <!-- Contact Info -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Contact Info</strong></div>
        <div class="card-body">
          <p><strong>Email:</strong> ${customer.email || '-'}</p>
          <p><strong>Phone:</strong> ${customer.phone || '-'}</p>
          <p><strong>Alt Phone:</strong> ${customer.alt_phone || '-'}</p>
          <p><strong>Status:</strong> ${customer.status}</p>
        </div>
      </div>
    </div>

    <!-- Address -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Address</strong></div>
        <div class="card-body">
          <strong>Address:</strong><p>${customer.address || '-'}<br>
          ${customer.city || ''}, ${customer.state || ''} ${customer.postal_code || ''}<br>
          ${customer.country || ''}</p>
          <p><strong>Website:</strong> ${customer.website || '-'}</p>
        </div>
      </div>
    </div>

    <!-- Compliance Numbers -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Regulatory Numbers</strong></div>
        <div class="card-body">
          <p><strong>Tax ID:</strong> ${customer.tax_id || '-'}</p>
          <p><strong>DOT:</strong> ${customer.dot_number || '-'}</p>
          <p><strong>MC:</strong> ${customer.mc_number || '-'}</p>
        </div>
      </div>
    </div>

    <!-- Billing Info -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Billing Info</strong></div>
        <div class="card-body">
          <p><strong>Billing Contact:</strong> ${customer.billing_contact_name || '-'}</p>
          <p><strong>Billing Email:</strong> ${customer.billing_email || '-'}</p>
          <p><strong>Billing Phone:</strong> ${customer.billing_phone || '-'}</p>
          <p><strong>Billing Address:</strong><br>${customer.billing_address || '-'}</p>
        </div>
      </div>
    </div>

    <!-- Finance Info -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Financial</strong></div>
        <div class="card-body">
          <p><strong>Credit Limit:</strong> ${customer.credit_limit || '-'}</p>
          <p><strong>Payment Terms:</strong> ${customer.payment_terms || '-'}</p>
        </div>
      </div>
    </div>

    <!-- Notes -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Notes</strong></div>
        <div class="card-body">
          <p>${customer.notes || '-'}</p>
        </div>
      </div>
    </div>

        <!-- Notes -->
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light"><strong>Creation</strong></div>
        <div class="card-body">
         <small>Created: ${customer.created_at || '-'}</small><br>
          <small>Updated: ${customer.updated_at || '-'}</small>
        </div>
      </div>
    </div>
  </div> 
`;


  document.getElementById("customerInfo").innerHTML = html;
}

loadCustomer();



async function loadCustomerLeases() {
  if (!customerId) return;

  const res = await fetch(`/fleetforge/api/leases/get_all_leases_api.php?id=${customerId}`);
  const json = await res.json();
  const tbody = document.getElementById("customerLeaseTable");
  tbody.innerHTML = "";

  if (!json.success || (!json.open && !json.closed && !json.deleted)) {
    tbody.innerHTML = `<tr><td colspan="7" class="text-muted text-center">No leases found for this customer.</td></tr>`;
    return;
  }

  const allLeases = [...(json.open || []), ...(json.closed || []), ...(json.deleted || [])];

  if (allLeases.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" class="text-muted text-center">No leases found for this customer.</td></tr>`;
    return;
  }

  allLeases.forEach(lease => {
    const badgeColor = statusColor(lease.status);

    const unitNumber = lease.unit_number_snapshot || lease.unit_number || '—';
    const templateName = lease.template_name_snapshot || lease.template_name || '—';

    tbody.innerHTML += `
      <tr>
        <td>${lease.contract_number || lease.id}</td>
        <td>${unitNumber} - ${templateName}</td>
        <td>${lease.start_date || '—'}</td>
        <td>${lease.end_date || '—'}</td>
        <td><span class="badge bg-${badgeColor}">${lease.status}</span></td>
        <td>$${Number(lease.total_estimated_charge || 0).toFixed(2)} / $${Number(lease.final_total_charge || 0).toFixed(2)}</td>
        <td>
          <a href="/fleetforge/dashboard/leases/pages/view_lease.php?id=${lease.id}" class="btn btn-view btn-sm">View</a>
        </td>
      </tr>
    `;
  });

  initStandardDataTable('#customerLeaseHistoryTable', 0);
}


async function loadCustomLeaseRates() {
  if (!customerId) return;

  const res = await fetch(`/fleetforge/api/customers/get_customer_lease_rates_api.php?id=${customerId}`);
  const json = await res.json();
  const tbody = document.getElementById("customPricingHistory");

  tbody.innerHTML = "";

  if (!json.success || !Array.isArray(json.data) || json.data.length === 0) {
    tbody.innerHTML = `<tr><td colspan="9" class="text-muted text-center">No custom lease rates found.</td></tr>`;
    return;
  }

  json.data.forEach(rate => {
    const unitNumber = rate.unit_number_snapshot || rate.unit_number || '—';
    const templateName = rate.template_name_snapshot || rate.template_name || '—';

    tbody.innerHTML += `
      <tr>
        <td>${rate.contract_number || '—'}</td>
        <td>${rate.unit_number_snapshot || rate.equipment_unit || '—'} - ${rate.template_name_snapshot || rate.template_name || '—'}</td>
        <td>${rate.start_date || '—'}</td>
        <td>${rate.end_date || '—'}</td>
        <td>$${Number(rate.daily_rate || 0).toFixed(2)}</td>
        <td>$${Number(rate.weekly_rate || 0).toFixed(2)}</td>
        <td>$${Number(rate.monthly_rate || 0).toFixed(2)}</td>
        <td>$${Number(rate.estimated_mileage_rate || 0).toFixed(2)}</td>
        <td>${rate.rate_notes || '—'}</td>
      </tr>
    `;
  });

  initStandardDataTable('#customRatesTable', 0); // Sort by Lease ID or Contract #
}

function toggleRateHistory() {
  const section = document.getElementById("rateHistorySection");
  const button = event.target;

  if (section.classList.contains("d-none")) {
    section.classList.remove("d-none");
    button.textContent = "Hide Custom Rate History";
  } else {
    section.classList.add("d-none");
    button.textContent = "Show Custom Rate History";
  }
}


function safe(val, fallback = '—') {
  return val ?? fallback;
}

function loadRateHistory(customerId) {
  fetch(`/fleetforge/api/customers/get_rate_history.php?customer_id=${customerId}`)
    .then(res => res.json())
    .then(data => {
       console.log("Rate History Response:", data); // <— Add this line
      const body = document.getElementById("rateHistoryBody");
      body.innerHTML = '';

      data.forEach(row => {
        const equipmentDisplay = `${safe(row.unit_number_snapshot || row.unit_number)} - ${safe(row.template_name_snapshot || row.template_name)}`;

        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${safe(row.created_at)}</td>
          <td>${row.unit_number || ''} - ${row.equipment_type || ''}</td>
          <td>${safe(row.contract_number)}</td>
          <td>$${Number(row.daily_rate || 0).toFixed(2)}</td>
          <td>$${Number(row.weekly_rate || 0).toFixed(2)}</td>
          <td>$${Number(row.monthly_rate || 0).toFixed(2)}</td>
          <td>${safe(row.change_type)}</td>
          <td>${safe(row.change_source)}</td>
          <td>${safe(row.created_by)}</td>
          <td>${safe(row.change_notes)}</td>
        `;
        body.appendChild(tr);
      });

      // Re-initialize DataTable
      if ($.fn.DataTable.isDataTable('#rateHistoryTable')) {
        $('#rateHistoryTable').DataTable().destroy();
      }

      $('#rateHistoryTable').DataTable({
        pageLength: 10,
        ordering: true,
        info: false,
        lengthChange: false,
        initComplete: function () {
          this.api().columns().every(function () {
            const column = this;
            $('input, select', column.footer()).on('keyup change', function () {
              const val = $.fn.dataTable.util.escapeRegex($(this).val());
              column.search(val).draw();
            });
          });
        }
      });
    });
}



async function loadCustomerTags() {
  const res = await fetch(`/fleetforge/api/customers/get_customer_tags.php?id=${customerId}`);
  const json = await res.json();
  const tagContainer = document.getElementById("customerTags");
  tagContainer.innerHTML = "";

  if (!json.success || !json.data.length) {
    tagContainer.innerHTML = "<span class='text-muted'>None</span>";
    return;
  }

  json.data.forEach(tagObj => {
    const tag = document.createElement('span');
    tag.className = 'badge badge-pill badge-primary mr-2 mb-2';
    tag.textContent = tagObj.tag;
    tagContainer.appendChild(tag);
  });
}

function statusColor(status) {
  switch ((status || '').toLowerCase()) {
    case 'active': return 'success';
    case 'pending': return 'warning';
    case 'completed': return 'secondary';
    case 'cancelled': return 'danger';
    case 'suspended': return 'dark';
    default: return 'light';
  }
}

loadCustomerLeases();
loadCustomerTags();
loadCustomLeaseRates();
