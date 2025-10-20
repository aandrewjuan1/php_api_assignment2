<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_login_or_redirect();
$user = current_user();
?>
<?php include __DIR__ . '/partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Hello there, <?php echo htmlspecialchars($user['username']); ?>!</h3>
  <form id="logoutForm">
    <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
  </form>

</div>

<div class="card">
  <div class="card-body">
    <p>Welcome to the app. Use the navigation bar to browse.</p>
    <?php if (!empty($user['is_admin'])): ?>
      <a class="btn btn-primary" href="all_users.php">Manage Users</a>
    <?php endif; ?>
  </div>

</div>

<script>
document.getElementById('logoutForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData();
  fd.append('action', 'logout');
  try {
    const res = await fetch('api.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.ok) {
      window.location.href = 'login.php';
    }
  } catch (err) {
    Swal.fire({ icon: 'error', title: 'Network error', text: String(err) });
  }
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
