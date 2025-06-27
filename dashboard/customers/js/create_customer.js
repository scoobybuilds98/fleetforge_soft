document.getElementById('addCustomerForm').addEventListener('submit', async function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const payload = {};
      formData.forEach((value, key) => payload[key] = value);

      try {
        const res = await fetch('/fleetforge/api/customers/create.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success) {
          alert('Customer created successfully!');
          window.location.href = '/fleetforge/dashboard/customers/customers.php?success=1';
        } else {
          alert('Error: ' + (data.error || 'Unknown error'));
        }
      } catch (err) {
        console.error(err);
        alert('Something went wrong. Please try again.');
      }
    });