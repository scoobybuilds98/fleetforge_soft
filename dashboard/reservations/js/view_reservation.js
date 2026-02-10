const reservationId = new URLSearchParams(window.location.search).get('id');

$(document).ready(function () {
  if (!reservationId) return;

  $.ajax({
    url: '/fleetforge/api/reservations/get_reservation_details_api.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ reservation_id: reservationId }),
    success: function (res) {
      if (res.success) renderReservationDetails(res.reservation, res.units);
      else $('#reservationDetailContainer').html('<p class="text-danger">Reservation not found.</p>');
    }
  });
});

function renderReservationDetails(res, units) {
  const infoHtml = `
    <div class="view-section mb-4">
      <h5>Reservation Info</h5>
      <div class="row">
        ${renderField('Status', `<span class="badge bg-${res.status}">${res.status}</span>`)}
        ${renderField('Customer', res.company_name)}
        ${renderField('Contact', res.contact_name)}
        ${renderField('Equipment Type', res.equipment_type_name)}
        ${renderField('Quantity', res.quantity)}
        ${renderField('Pickup Date', res.pickup_date)}
        ${renderField('Yard', res.yard_location)}
        ${renderField('Priority', res.priority)}
        ${renderField('Purpose', res.purpose)}
        <div class="col-md-12 mt-3">
          <div class="form-note"><strong>Notes:</strong> ${res.notes || '(none)'}</div>
          <div class="form-note mt-2"><strong>Internal Notes:</strong> ${res.internal_notes || '(none)'}</div>
        </div>
      </div>
    </div>
  `;

  let unitHtml = `<div class="view-section"><h5>Reserved Units (${units.length})</h5><div class="row">`;

  units.forEach(unit => {
    unitHtml += `
      ${renderField('Unit Number', `
        ${unit.unit_number_snapshot}
        ${unit.equipment_unit_id ? `<br><a href="/fleetforge/dashboard/equipment/pages/units/view_unit.php?id=${unit.equipment_unit_id}" target="_blank">View Unit</a>` : ''}
        ${unit.lease_id_linked ? `<br><a href="/fleetforge/dashboard/leases/pages/view_lease.php?id=${unit.lease_id_linked}" target="_blank">View Lease</a>` : ''}
      `)}
      ${renderField('Template', unit.template_name_snapshot)}
      ${renderField('Status at Reservation', unit.status_at_reservation)}
    `;
  });

  unitHtml += '</div></div>';

  $('#reservationDetailContainer').html(infoHtml + unitHtml);
}

function renderField(label, value) {
  return `
    <div class="col-md-4 field-box">
      <div class="field-label">${label}</div>
      <div class="field-value">${value || '-'}</div>
    </div>
  `;
}
