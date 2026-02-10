const urlParams = new URLSearchParams(window.location.search);
const templateId = urlParams.get('id');
if (!templateId) {
  alert("Template ID not provided");
  window.location.href = "/fleetforge/dashboard/equipment/equipment.php";
}

fetch(`/fleetforge/api/equipment/templates/get_template_details.php?id=${templateId}`)
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      const data = result.data;
      document.getElementById('id').value = data.id;
      document.getElementById('name').value = data.name;
      document.getElementById('category').value = data.category;
      document.getElementById('description').value = data.description;
      document.getElementById('brand').value = data.brand;
      document.getElementById('model').value = data.model;
      document.getElementById('default_length_ft').value = data.default_length_ft;
      document.getElementById('default_height_ft').value = data.default_height_ft;
      document.getElementById('default_wheel_size').value = data.default_wheel_size;
      document.getElementById('default_tire_size').value = data.default_tire_size;
      document.getElementById('default_axle_count').value = data.default_axle_count;
      document.getElementById('default_ownership_type').value = data.default_ownership_type;
      document.getElementById('default_yard_location').value = data.default_yard_location;
      document.getElementById('default_notes').value = data.default_notes;
      document.getElementById('default_mvi_interval_days').value = data.default_mvi_interval_days;
      document.getElementById('default_cvi_interval_days').value = data.default_cvi_interval_days;
      document.getElementById('default_registration_interval_days').value = data.default_registration_interval_days;
    } else {
      alert("Failed to load template: " + result.error);
    }
  });

document.getElementById('editTemplateForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const jsonData = {};
  formData.forEach((val, key) => jsonData[key] = val);

  const res = await fetch('/fleetforge/api/equipment/templates/update_template.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(jsonData)
  });

  const result = await res.json();
  if (result.success) {
    alert("Template updated successfully!");
    window.location.href = "/fleetforge/dashboard/equipment/equipment.php";
  } else {
    alert("Update failed: " + result.error);
  }
});