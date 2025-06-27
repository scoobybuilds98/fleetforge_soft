const id = new URLSearchParams(window.location.search).get("id");
document.getElementById("leaseHistoryBtn").href = `view_leases.php?id=${id}`;


fetch(`/fleetforge/api/equipment/units/get_unit_details.php?id=${id}`)
  .then(res => res.json())
  .then(json => {
    const wrapper = document.getElementById("unitDetails");

    if (!json.success) {
      wrapper.innerHTML = `<p class="text-danger">Unit not found.</p>`;
      return;
    }

    const data = json.data;
    let html = '<table class="table table-bordered">';
    for (const key in data) {
      const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
      html += `<tr><th>${label}</th><td>${data[key] ?? ''}</td></tr>`;
    }
    html += '</table>';

    wrapper.innerHTML = html;
  });