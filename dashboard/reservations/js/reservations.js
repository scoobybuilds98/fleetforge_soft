let allCustomers = [];

$(document).ready(function () {
  loadCustomers();
  bindFormEvents();
  loadReservationsTables();
  bindUnitListEvents();
  updateSelectedUnitsList();
});

function loadCustomers() {
  $.get('/fleetforge/api/customers/get_all_customers.php', function (res) {
    if (res.success && Array.isArray(res.customers)) {
      allCustomers = res.customers;

      const $contactSelect = $('#contact_name');
      const $companySelect = $('#company_name');
      $contactSelect.empty().append('<option value="">Select Contact</option>');
      $companySelect.empty().append('<option value="">Select Company</option>');

      res.customers.forEach(c => {
        $contactSelect.append(`<option value="${c.id}">${c.contact_name}</option>`);
        $companySelect.append(`<option value="${c.company_name}">${c.company_name}</option>`);
      });
    }
  });
}

function bindFormEvents() {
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

  $('#reservationForm').on('submit', function (e) {
    e.preventDefault();

    const unitIds = $('#unit_dropdown').val() || [];
    const manualRaw = $('#manual_unit_input').val().trim();
    const manualUnits = manualRaw ? manualRaw.split('\n').map(x => x.trim()).filter(Boolean) : [];

    const quantity = parseInt($('#quantity').val());
    const totalUnits = unitIds.length + manualUnits.length;

    if (totalUnits !== quantity) {
      alert(`Selected ${totalUnits} units but quantity is ${quantity}. Adjust the input.`);
      return;
    }

    const payload = {
      mode: $('#contact_name').val() ? 'existing' : 'manual',
      customer_id: $('#contact_name').val(),
      contact_name: $('#contact_name option:selected').text(),
      company_name: $('#company_name').val(),
      quantity,
      pickup_date: $('#pickup_date').val(),
      yard_location: $('#yard_location').val(),
      purpose: $('#purpose').val(),
      priority: $('#priority').val(),
      notes: $('#notes').val(),
      internal_notes: $('#internal_notes').val(),
      unit_ids: unitIds,
      manual_units: manualUnits,
      created_by: 'admin'
    };

    $.ajax({
      url: '/fleetforge/api/reservations/create_reservation_api.php',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload),
      success: function (res) {
        if (res.success) {
          alert('Reservation created.');
          $('#reservationForm')[0].reset();
          $('#unit_dropdown').empty();
          $('#manual_unit_input').val('');
          $('#selected_units_list').empty();
          loadReservationsTables();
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

function loadUnitsByCustomer(customerId) {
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
          if (unit.disabled) option.prop('disabled', true);
          $dropdown.append(option);
        });
      } else {
        $dropdown.append(`<option disabled>No leased units found</option>`);
      }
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

function loadReservationsTables() {
  // Equipment In
  $.get('/fleetforge/api/reservations/get_all_reservations_api.php?filter=in', function (res) {
    const $tbody = $('#reservationsInTable tbody');
    $tbody.empty();
    if (res.success) {
      res.data.forEach(r => {
        $tbody.append(`
          <tr>
            <td><span class="badge bg-${r.status}">${r.status}</span></td>
            <td>${r.company_name}</td>
            <td>${r.quantity}</td>
            <td>${r.pickup_date}</td>
            <td>${r.yard_location}</td>
            <td>${r.notes || ''}</td>
            <td>
              <div class="btn-group">
                <button class="btn btn-view" onclick="viewReservation(${r.id})">View</button>
                <button class="btn btn-edit" onclick="editReservation(${r.id})">Edit</button>
                <button class="btn btn-delete" onclick="deleteReservation(${r.id})">Delete</button>
                <button class="btn btn-primary" onclick="markOut(${r.id})">Out</button>
              </div>
            </td>
          </tr>
        `);
      });
      initStandardDataTable('#reservationsInTable');
    }
  });

  // Equipment Out
  $.get('/fleetforge/api/reservations/get_all_reservations_api.php?filter=out', function (res) {
    const $tbody = $('#reservationsOutTable tbody');
    $tbody.empty();
    if (res.success) {
      res.data.forEach(r => {
        $tbody.append(`
          <tr>
            <td><span class="badge bg-${r.status}">${r.status}</span></td>
            <td>${r.company_name}</td>
            <td>${r.quantity}</td>
            <td>${r.pickup_date}</td>
            <td>${r.yard_location}</td>
            <td>${r.notes || ''}</td>
            <td>
              <div class="btn-group">
                <button class="btn btn-view" onclick="viewReservation(${r.id})">View</button>
                <button class="btn btn-edit" onclick="reverseReservation(${r.id})">Undo Out</button>
              </div>
            </td>
          </tr>
        `);
      });
      initStandardDataTable('#reservationsOutTable');
    }
  });
}

function deleteReservation(id) {
  if (!confirm('Are you sure you want to delete this reservation?')) return;
  $.ajax({
    url: '/fleetforge/api/reservations/delete_reservation_api.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ reservation_id: id }),
    success: function (res) {
      if (res.success) {
        alert('Deleted.');
        loadReservationsTables();
      } else {
        alert(res.message);
      }
    }
  });
}

function reverseReservation(id) {
  if (!confirm('Undo reservation and return chassis to confirmed?')) return;
  $.ajax({
    url: '/fleetforge/api/reservations/reverse_reservation_api.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ reservation_id: id, updated_by: 'admin' }),
    success: function (res) {
      alert(res.message || 'Reservation reversed.');
      loadReservationsTables();
    }
  });
}

function markOut(id) {
  if (!confirm('Mark this reservation as completed and chassis out?')) return;
  $.ajax({
    url: '/fleetforge/api/reservations/mark_chassis_out.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ reservation_id: id, updated_by: 'admin' }),
    success: function (res) {
      alert(res.message || 'Marked out.');
      loadReservationsTables();
    }
  });
}

function viewReservation(id) {
  window.location.href = `/fleetforge/dashboard/reservations/pages/view_reservation.php?id=${id}`;
}

function editReservation(id) {
  window.location.href = `/fleetforge/dashboard/reservations/pages/edit_reservation.php?id=${id}`;
}
