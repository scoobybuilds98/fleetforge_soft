const id = new URLSearchParams(window.location.search).get("id");

fetch(`/fleetforge/api/equipment/templates/get_template_details.php?id=${id}`)
  .then(res => res.json())
  .then(json => {
    if (!json.success) {
      document.getElementById('templateDetails').innerHTML = `<p class="text-danger">Template not found.</p>`;
      return;
    }

    const data = json.data;
    let html = '<table class="table table-bordered">';
    for (const key in data) {
      const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
      html += `<tr><th>${label}</th><td>${data[key] ?? ''}</td></tr>`;
    }
    html += '</table>';

    document.getElementById('templateDetails').innerHTML = html;
  });