document.getElementById('editCustomerForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const form = e.target;
  const formData = new FormData(form);
  const payload = {};

  
  formData.forEach((val, key) => {
  if (key === 'tags[]') {
    if (!payload.tags) payload.tags = [];
    payload.tags.push(val);
  } else {
    payload[key] = val;
  }
});


  const res = await fetch('/fleetforge/api/customers/update.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });

  const result = await res.json();
  if (result.success) {
    alert("Customer updated successfully!");
    window.location.href = "../customers.php";
  } else {
    alert("Error: " + result.error);
  }
});