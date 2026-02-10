document.getElementById('createTemplateForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const form = e.target;
  const formData = new FormData(form);
  const jsonData = {};
  formData.forEach((val, key) => jsonData[key] = val);

  console.log("Submitting:", JSON.stringify(jsonData, null, 2)); // DEBUG

  const res = await fetch('/fleetforge/api/equipment/templates/create_template.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(jsonData)
  });

  const result = await res.json();
  if (result.success) {
    alert("Template created successfully!");
    window.location.href = "/fleetforge/dashboard/equipment/equipment.php";
  } else {
    alert("Error: " + result.error);
  }
});