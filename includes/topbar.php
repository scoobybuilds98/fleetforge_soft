<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom topbar">
  <div class="container-fluid d-flex justify-content-between align-items-center px-4" style="height: 72px;">

    <!-- Left: Logo -->
    <div class="d-flex align-items-center">
      <img src="/fleetforge/assets/logo/logo.png" alt="Logo" class="logo">
    </div>

    <!-- Center: Title -->
    <div class="flex-grow-1 text-center">
      <span class="navbar-brand mb-0 h1">Mainland Truck & Trailer Sales Admin</span>
    </div>

    <!-- Right: Welcome -->
    <div class="d-flex align-items-center gap-3">
      <div class="text-end">
        <div class="fw-bold small text-muted">Welcome,</div>
        <strong><?= $_SESSION['user']['email'] ?? 'Avi' ?></strong>
      </div>
    </div>

  </div>
</nav>
