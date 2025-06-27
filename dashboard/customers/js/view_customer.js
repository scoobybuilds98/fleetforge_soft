const customerId = new URLSearchParams(window.location.search).get("id");

async function loadCustomer() {
  if (!customerId) return;

  const res = await fetch(`/fleetforge/api/customers/get_customer_details.php?id=${customerId}`);
  const customer = await res.json();

  if (!customer || !customer.id) {
    document.getElementById("customerInfo").innerHTML = "<p class='text-danger'>Customer not found.</p>";
    return;
  }

let html = `
  <h4 class="mb-3">${customer.contact_name || '-'} <small class="text-muted">(${customer.company_name || '-'})</small></h4>

  <div class="row mb-3">
    <div class="col-md-6"><strong>Email:</strong> ${customer.email || '-'}</div>
    <div class="col-md-6"><strong>Status:</strong> ${customer.status}</div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6"><strong>Phone:</strong> ${customer.phone || '-'}</div>
    <div class="col-md-6"><strong>Alt Phone:</strong> ${customer.alt_phone || '-'}</div>
  </div>

  <hr>

  <div class="mb-3">
    <strong>Address:</strong><br>
    ${customer.address || '-'}, ${customer.city || ''}, ${customer.state || ''}, ${customer.postal_code || ''}, ${customer.country || ''}
  </div>

  <div class="mb-3"><strong>Website:</strong> ${customer.website || '-'}</div>

  <div class="mb-3">
    <strong>Tax ID:</strong> ${customer.tax_id || '-'}<br>
    <strong>DOT:</strong> ${customer.dot_number || '-'}<br>
    <strong>MC:</strong> ${customer.mc_number || '-'}
  </div>

  <hr>

  <div class="row mb-3">
    <div class="col-md-6"><strong>Billing Contact:</strong> ${customer.billing_contact_name || '-'}</div>
    <div class="col-md-6"><strong>Billing Email:</strong> ${customer.billing_email || '-'}</div>
  </div>
  <div class="mb-3"><strong>Billing Phone:</strong> ${customer.billing_phone || '-'}</div>
  <div class="mb-3"><strong>Billing Address:</strong><br>${customer.billing_address || '-'}</div>

  <hr>

  <div class="row mb-3">
    <div class="col-md-6"><strong>Credit Limit:</strong> ${customer.credit_limit || '-'}</div>
    <div class="col-md-6"><strong>Payment Terms:</strong> ${customer.payment_terms || '-'}</div>
  </div>

  <div class="mb-3"><strong>Notes:</strong><br>${customer.notes || '-'}</div>

  <div class="text-muted">
    <small>Created: ${customer.created_at || '-'}</small><br>
    <small>Updated: ${customer.updated_at || '-'}</small>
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
