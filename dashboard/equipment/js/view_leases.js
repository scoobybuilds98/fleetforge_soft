document.addEventListener("DOMContentLoaded", async () => {
  const params = new URLSearchParams(window.location.search);
  const unitId = params.get("id");
  if (!unitId) return alert("Missing unit ID");

  const res = await fetch(`/fleetforge/api/equipment/units/get_lease_history.php?unit_id=${unitId}`);
  const json = await res.json();

  const tbody = document.getElementById("leaseHistoryTable");
  tbody.innerHTML = "";

  if (!json.success || !json.data.length) {
    tbody.innerHTML = `<tr><td colspan='8' class='text-center'>No leases found for this equipment.</td></tr>`;
    return;
  }

json.data.forEach(lease => {
  tbody.innerHTML += `
    <tr>
      <td>${lease.id}</td>
      <td>${lease.company_name || '—'}</td>
      <td>${lease.start_date}</td>
      <td>${lease.end_date}</td>
      <td>${lease.status}</td>
      <td>$${lease.daily_rate}/day<br>$${lease.weekly_rate}/wk<br>$${lease.monthly_rate}/mo</td>
      <td>${lease.estimated_mileage} / ${lease.actual_mileage}</td>
      <td>$${lease.total_estimated_charge} / $${lease.final_total_charge}</td>
      <td>
        <a href="/fleetforge/dashboard/leases/pages/view_lease.php?id=${lease.id}" class="btn btn-sm btn-outline-primary">
          View
        </a>
      </td>
    </tr>
  `;
});


});