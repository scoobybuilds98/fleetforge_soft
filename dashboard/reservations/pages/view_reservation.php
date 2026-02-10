<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/header.php'); ?>
<link rel="stylesheet" href="/fleetforge/assets/style.css">
<body>
<div class="d-flex" id="wrapper">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/sidebar.php'); ?>
<div id="page-content-wrapper" class="w-100">
<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/topbar.php'); ?>

<div class="container-fluid p-4">
  <h2 class="mb-4">View Reservation</h2>
  <div id="reservationDetails" class="mb-4"></div>

  <h5 class="mt-4">Reserved Equipment Units</h5>
  <div class="table-responsive">
    <table class="table table-bordered" id="unitsTable">
      <thead>
        <tr>
          <th>Unit Number</th>
          <th>Type</th>
          <th>Status at Reservation</th>
          <th>Lease</th>
          <th>Entry Type</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <a href="/fleetforge/dashboard/reservations/reservations.php" class="btn btn-secondary mt-3">Back</a>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/footer.php'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const urlParams = new URLSearchParams(window.location.search);
  const id = urlParams.get('id');
  if (!id) {
    alert('Missing reservation ID.');
    return;
  }

  fetch('/fleetforge/api/reservations/get_reservation_details_api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ reservation_id: id })
  })
  .then(res => res.json())
  .then(res => {
    if (!res.success) return alert(res.message);

    const r = res.reservation;
    const u = res.units || [];

    // Display reservation metadata
    let html = `
      <p><strong>Status:</strong> ${r.status}</p>
      <p><strong>Contact:</strong> ${r.contact_name || '—'}</p>
      <p><strong>Company:</strong> ${r.company_name || '—'}</p>
      <p><strong>Pickup Date:</strong> ${r.pickup_date}</p>
      <p><strong>Yard Location:</strong> ${r.yard_location}</p>
      <p><strong>Quantity:</strong> ${r.quantity}</p>
      <p><strong>Priority:</strong> ${r.priority}</p>
      <p><strong>Created By:</strong> ${r.created_by}</p>
      <p><strong>Customer Notes:</strong><br>${r.notes || '—'}</p>
      <p><strong>Internal Notes:</strong><br>${r.internal_notes || '—'}</p>
    `;
    document.getElementById('reservationDetails').innerHTML = html;

    // Display units
    const tbody = document.querySelector('#unitsTable tbody');
    tbody.innerHTML = '';

    if (u.length === 0) {
      tbody.innerHTML = `<tr><td colspan="5">No units linked to this reservation.</td></tr>`;
    } else {
      u.forEach(unit => {
        const lease = unit.contract_number
          ? `<a href="/fleetforge/dashboard/leases/view_lease.php?id=${unit.lease_id_linked}">Lease #${unit.contract_number}</a>`
          : '—';

        const unitLink = unit.unit_id
          ? `<a href="/fleetforge/dashboard/equipment/pages/units/view_unit.php?id=${unit.unit_id}">${unit.unit_number}</a>`
          : unit.unit_number;

        tbody.innerHTML += `
          <tr>
            <td>${unitLink}</td>
            <td>${unit.template_name || '—'}</td>
            <td>${unit.status_at_reservation || '—'}</td>
            <td>${lease}</td>
            <td>${unit.entry_type}</td>
          </tr>
        `;
      });
    }
  })
  .catch(err => {
    console.error('Error loading reservation:', err);
    alert('Failed to load reservation.');
  });
});
</script>
</body>
</html>
