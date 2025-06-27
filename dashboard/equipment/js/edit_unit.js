async function loadTemplates(selectedId) {
  const res = await fetch('/fleetforge/api/equipment/templates/get_all_templates.php');
  const result = await res.json();

  if (!result.success) {
    alert("Failed to load templates");
    return;
  }

  const select = document.getElementById('template_id');
  select.innerHTML = '';

  result.data.forEach(t => {
    const opt = document.createElement('option');
    opt.value = t.id;
    opt.textContent = t.name;
    if (parseInt(t.id) === parseInt(selectedId)) opt.selected = true;
    select.appendChild(opt);
  });
}

async function loadUnitData() {
  const params = new URLSearchParams(window.location.search);
  const id = params.get('id');
  if (!id) return alert("Missing ID");

  const res = await fetch(`/fleetforge/api/equipment/units/get_unit_details.php?id=${id}`);
  const result = await res.json();
  if (!result.success) return alert("Failed to load unit");

  const u = result.data;

  await loadTemplates(u.template_id); // load templates and select the correct one

  document.getElementById('unit_id').value = u.id;
  document.getElementById('unit_number').value = u.unit_number || '';
  document.getElementById('vin').value = u.vin || '';
  document.getElementById('mileage').value = u.mileage || '';
  document.getElementById('gps_device_id').value = u.gps_device_id || '';
  document.getElementById('tracking_provider').value = u.tracking_provider || '';
  document.getElementById('ownership_type').value = u.ownership_type || '';
  document.getElementById('owner_company_id').value = u.owner_company_id || '';
  document.getElementById('yard_location').value = u.yard_location || '';
  document.getElementById('wheel_size').value = u.wheel_size || '';
  document.getElementById('tire_size').value = u.tire_size || '';
  document.getElementById('axle_count').value = u.axle_count || '';
  document.getElementById('license_plate').value = u.license_plate || '';
  document.getElementById('license_state').value = u.license_state || '';
  document.getElementById('cvi_expiry').value = u.cvi_expiry || '';
  document.getElementById('registration_expiry').value = u.registration_expiry || '';
  document.getElementById('mvi_expiry').value = u.mvi_expiry || '';
  document.getElementById('insurance_expiry').value = u.insurance_expiry || '';
  document.getElementById('mvi_interval_days').value = u.mvi_interval_days || '';
  document.getElementById('cvi_interval_days').value = u.cvi_interval_days || '';
  document.getElementById('registration_interval_days').value = u.registration_interval_days || '';
  document.getElementById('inspection_notes').value = u.inspection_notes || '';
  document.getElementById('notes').value = u.notes || '';

  // ✅ Set status dropdown
  if (u.status) {
    const statusSelect = document.getElementById('status');
    if (statusSelect) statusSelect.value = u.status;
  }

  if (u.tags) {
    const tags = JSON.parse(u.tags);
    const tagField = document.getElementById('tags');
    [...tagField.options].forEach(opt => {
      if (tags.includes(opt.value)) opt.selected = true;
    });
  }
}

document.getElementById('editUnitForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const formData = new FormData(this);
  const jsonData = {};

  formData.forEach((val, key) => {
    if (key === 'tags[]') {
      if (!jsonData['tags']) jsonData['tags'] = [];
      jsonData['tags'].push(val);
    } else {
      jsonData[key] = val;
    }
  });

  const updateRes = await fetch('/fleetforge/api/equipment/units/update_unit.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(jsonData)
  });

  const updateResult = await updateRes.json();
  if (!updateResult.success) return alert('Error: ' + updateResult.error);

  const unitId = document.getElementById('unit_id').value;
  const uploadPromises = [];

  ['cvi_document', 'registration_document'].forEach(docType => {
    const fileInput = document.getElementById(docType);
    if (fileInput && fileInput.files.length > 0) {
      const fileForm = new FormData();
      fileForm.append('unit_id', unitId);
      fileForm.append('document_type', docType);
      fileForm.append('file', fileInput.files[0]);

      uploadPromises.push(
        fetch('/fleetforge/api/equipment/units/upload_document.php', {
          method: 'POST',
          body: fileForm
        })
      );
    }
  });

  await Promise.all(uploadPromises);
  alert('Equipment unit updated!');
  window.location.href = '/fleetforge/dashboard/equipment/equipment.php';
});

loadUnitData();
