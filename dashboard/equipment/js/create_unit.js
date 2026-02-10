async function loadTemplates() {
  const res = await fetch('/fleetforge/api/equipment/templates/get_all_templates.php');
  const result = await res.json();
  if (result.success) {
    const dropdown = document.getElementById('template_id');
    result.data.forEach(t => {
      const opt = document.createElement('option');
      opt.value = t.id;
      opt.textContent = `${t.name} (${t.category})`;
      dropdown.appendChild(opt);
    });
  }
}

document.getElementById('template_id').addEventListener('change', async function () {
  const templateId = this.value;
  if (!templateId) return;

  const res = await fetch(`/fleetforge/api/equipment/templates/get_template_details.php?id=${templateId}`);
  const result = await res.json();
  if (result.success) {
    const t = result.data;
    document.querySelector('[name="wheel_size"]').value = t.default_wheel_size || '';
    document.querySelector('[name="tire_size"]').value = t.default_tire_size || '';
    document.querySelector('[name="axle_count"]').value = t.default_axle_count || '';
    document.querySelector('[name="ownership_type"]').value = t.default_ownership_type || '';
    document.querySelector('[name="yard_location"]').value = t.default_yard_location || '';
    document.querySelector('[name="notes"]').value = t.default_notes || '';
    document.querySelector('[name="length_ft"]').value = t.default_length_ft || '';
    document.querySelector('[name="height_ft"]').value = t.default_height_ft || '';
    document.querySelector('[name="mvi_interval_days"]').value = t.default_mvi_interval_days || '';
    document.querySelector('[name="cvi_interval_days"]').value = t.default_cvi_interval_days || '';
    document.querySelector('[name="registration_interval_days"]').value = t.default_registration_interval_days || '';
  }
});

document.getElementById('createUnitForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const jsonData = {};
  formData.forEach((val, key) => {
    jsonData[key] = key === 'tags' ? val.split(',').map(x => x.trim()) : val;
  });

  const res = await fetch('/fleetforge/api/equipment/units/create_unit.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(jsonData)
  });

  const result = await res.json();
  if (result.success) {
    alert('Equipment unit created successfully!');
    window.location.href = '/fleetforge/dashboard/equipment/equipment.php';
  } else {
    alert('Error: ' + result.error);
  }
});

loadTemplates();