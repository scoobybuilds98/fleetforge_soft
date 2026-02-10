let allCustomers = [];
let originalReservation = {};

$(document).ready(function () {
  loadCustomers();
  bindCustomerEvents();
  bindUnitListEvents();
  loadReservationDetails();
});

function loadCustomers() {
  $.get('/fleetforge/api/customers/get_all_customers.php', function (res) {
    if (res.success && Array.isArray(res.customers)) {
      allCustomers = res.customers;

      const $contact = $('#contact_name');
      const $company = $('#company_name');
      $contact.empty().append('<option value="">Select Contact</option>');
      $company.empty().append('<option value="">Select Company</option>');

      res.customers.forEach(c => {
        $contact.append(`<option value="${c.id}">${c.contact_name}</option>`);
        $company.append(`<option value="${c.company_name}">${c.company_name}</option>`);
      });
    }
  });
}

function bindCustomerEvents() {
  $('#contact_name').on('change', function () {
    const selectedId = $(this).val();
    const match = allCustomers.find(c => c.id == selectedId);
    if (match) {
      $('#company_name').val(match.company_name);
      loadUnitsByCustomer(match.id);
    }
  });

  $('#company_name').on('change', function () {
    const selectedCompany = $(this).val();
    const match = allCustomers.find(c => c.company_name === selectedCompany);
    if (match) {
      $('#contact_name').val(match.id);
      loadUnitsByCustomer(match.id);
    }
  });

  $('#editReservationForm').on('submit', function (e) {
    e.preventDefault();

    const unitIds = $('#unit_dropdown').val() || [];
    const manualRaw = $('#manual_unit_input').val().trim();
    const manualUnits = manualRaw ? manualRaw.split('\n').map(x => x.trim()).filter(Boolean) : [];

    const quantity = parseInt($('#quantity').val());
    const totalUnits = unitIds.length + manualUnits.length;

    if (totalUnits !== quantity) {
      alert(`You selected ${totalUnits} units but quantity is ${quantity}.`);
      return;
    }

    const payload = {
      reservation_id: $('#reservation_id').val(),
      customer_id: $('#contact_name').val(),
      contact_name: $('#contact_name option:selected').text(),
      company_name: $('#company_name').val(),
      quantity,
      pickup_date: $('#pickup_date').val(),
      yard_location: $('#yard_location').val(),
      priority: $('#priority').val(),
      notes: $('#notes').val(),
      internal_notes: $('#internal_notes').val(),
      unit_ids: unitIds,
      manual_units: manualUnits,
      updated_by: 'admin'
    };

    $.ajax({
      url: '/fleetforge/api/reservations/edit_reservation_api.php',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload),
      success: function (res) {
        if (res.success) {
          alert('Reservation updated.');
          window.location.href = `/fleetforge/dashboard/reservations/pages/view_reservation.php?id=${payload.reservation_id}`;
        } else {
          alert(res.message);
        }
      },
      error: function (xhr) {
        alert('Error: ' + (xhr.responseJSON?.message || 'Unknown error.'));
      }
    });
  });
}

function loadReservationDetails() {
  const id = $('#reservation_id').val();
  $.get(`/fleetforge/api/reservations/get_reservation_details_api.php?id=${id}`, function (res) {
    if (res.success && res.data) {
      originalReservation = res.data;

      $('#contact_name').val(res.data.customer_id);
      $('#company_name').val(res.data.company_name);
      $('#quantity').val(res.data.quantity);
      $('#pickup_date').val(res.data.pickup_date);
      $('#yard_location').val(res.data.yard_location);
      $('#priority').val(res.data.priority);
      $('#notes').val(res.data.notes);
      $('#internal_notes').val(res.data.internal_notes);

      loadUnitsByCustomer(res.data.customer_id, res.data.units);
    }
  });
}

function loadUnitsByCustomer(customerId, selectedUnits = []) {
  $.ajax({
    url: '/fleetforge/api/reservations/get_units_by_customer.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ customer_id: customerId }),
    success: function (res) {
      const $dropdown = $('#unit_dropdown');
      $dropdown.empty();

      if (res.success && res.units.length > 0) {
        res.units.forEach(unit => {
          const option = $('<option>').val(unit.unit_number).text(unit.label);

          if (unit.disabled && !selectedUnits.some(u => u.unit_number === unit.unit_number)) {
            option.prop('disabled', true);
          }

          $dropdown.append(option);
        });

        const selectedFromSystem = selectedUnits
          .filter(u => u.unit_number && u.equipment_unit_id !== null)
          .map(u => u.unit_number);

        $dropdown.val(selectedFromSystem);
      }

      const manualUnits = selectedUnits
        .filter(u => u.equipment_unit_id === null)
        .map(u => u.unit_number);

      $('#manual_unit_input').val(manualUnits.join('\n'));

      updateSelectedUnitsList();
    }
  });
}

function updateSelectedUnitsList() {
  const dropdownUnits = $('#unit_dropdown').val() || [];
  const manualRaw = $('#manual_unit_input').val().trim();
  const manualUnits = manualRaw ? manualRaw.split('\n').map(x => x.trim()).filter(Boolean) : [];

  const allUnits = [...dropdownUnits, ...manualUnits];
  const $list = $('#selected_units_list');
  $list.empty();

  if (allUnits.length === 0) {
    $list.append('<li class="list-group-item">No units selected.</li>');
  } else {
    allUnits.forEach(unit => {
      $list.append(`<li class="list-group-item">${unit}</li>`);
    });
  }
}

function bindUnitListEvents() {
  $('#unit_dropdown').on('change', updateSelectedUnitsList);
  $('#manual_unit_input').on('input', updateSelectedUnitsList);
}
