document.addEventListener('DOMContentLoaded', () => {
  loadCustomers();
});

function loadCustomers() {
  fetch("/fleetforge/api/customers/get_all_customers.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.success && Array.isArray(data.customers)) {
        renderCustomersTable(data.customers);
      } else {
        const tbody = document.querySelector("#customersTable tbody");
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">No customers found.</td></tr>`;
      }
    })
    .catch((error) => {
      console.error("Error loading customers:", error);
      const tbody = document.querySelector("#customersTable tbody");
      tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">Error loading customer data.</td></tr>`;
    });
}

function renderCustomersTable(customers) {
  const table = $('#customersTable');

  // Step 1: Destroy DataTable if already initialized
  if ($.fn.DataTable.isDataTable(table)) {
    table.DataTable().clear().destroy();
  }

  // Step 2: Clear table body
  const tbody = document.querySelector("#customersTable tbody");
  tbody.innerHTML = "";

  // Step 3: Add new rows
  customers.forEach((cust) => {
    const row = document.createElement("tr");
    row.setAttribute("data-id", cust.id);

    if (cust.status === 'inactive') {
      row.classList.add("table-secondary", "text-muted");
    }

    row.innerHTML = `
      <td>${cust.contact_name}</td>
      <td>${cust.company_name}</td>
      <td>${cust.email}</td>
      <td>${cust.phone}</td>
      <td><span class="badge bg-${statusColor(cust.status)}">${cust.status}</span></td>
      <td>
        <div class="action-icons">
          <a href="/fleetforge/dashboard/customers/pages/view_customer.php?id=${cust.id}" class="icon-btn" title="View"> <img src="/fleetforge/assets/icons/view.png" alt="View"></a>
          <a href="/fleetforge/dashboard/customers/pages/edit_customer.php?id=${cust.id}" class="icon-btn" title="edit">  <img src="/fleetforge/assets/icons/edit.png" alt="Edit"></a>
          <button onclick="deleteCustomer(${cust.id})" class="icon-btn" title="Delete">  <img src="/fleetforge/assets/icons/delete.png" alt="Delete"></button>
        </div>
      </td>
    `;
    tbody.appendChild(row);
  });

  // Step 4: Wait a tick, then reinitialize DataTable
  setTimeout(() => {
    initStandardDataTable('#customersTable', 0);
  }, 100);
}



function statusColor(status) {
  switch (status.toLowerCase()) {
    case "active": return "success";     // green
    case "inactive": return "secondary"; // gray
    case "pending": return "warning";    // yellow
    case "suspended": return "danger";   // red
    default: return "light";             // neutral
  }
}





function deleteCustomer(id) {
  if (!confirm("Are you sure you want to delete this customer?")) return;

  fetch('/fleetforge/api/customers/delete.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id })
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert("Customer deleted.");
        loadCustomers();
      } else {
        alert("Delete failed: " + data.error);
      }
    })
    .catch(err => {
      console.error("Delete error:", err);
      alert("An error occurred.");
    });
}
