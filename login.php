<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$user = current_user();
if ($user) {
    header('Location: index.php');
    exit;
}
?>
<?php include __DIR__ . '/partials/header.php'; ?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Login</h5>
        <form id="loginForm">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <div class="mt-3 text-center">
          <a href="register.php">Create an account</a>
        </div>
      </div>
    </div>
  </div>
  </div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const fd = new FormData(form);
  fd.append('action', 'login');
  try {
    const res = await fetch('api.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (!data.ok) {
      Swal.fire({ icon: 'error', title: 'Login failed', text: data.error || 'Invalid credentials' });
      return;
    }
    window.location.href = 'index.php';
  } catch (err) {
    Swal.fire({ icon: 'error', title: 'Network error', text: String(err) });
  }
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
