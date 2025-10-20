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
  <div class="col-md-7 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Register</h5>
        <form id="registerForm">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" name="username" id="username" required>
              <div class="form-text" id="usernameHelp"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label">First name</label>
              <input type="text" class="form-control" name="firstname" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Last name</label>
              <input type="text" class="form-control" name="lastname" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm password</label>
              <input type="password" class="form-control" name="confirm" id="confirm" required>
            </div>
          </div>
          <div class="mt-3">
            <button type="submit" class="btn btn-success w-100">Create account</button>
          </div>
        </form>
        <div class="mt-3 text-center">
          <a href="login.php">Back to Login</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const usernameEl = document.getElementById('username');
const usernameHelp = document.getElementById('usernameHelp');
let validateTimer;
usernameEl.addEventListener('input', () => {
  clearTimeout(validateTimer);
  const val = usernameEl.value.trim();
  if (!val) { usernameHelp.textContent=''; return; }
  validateTimer = setTimeout(async () => {
    const url = 'api.php?action=validate_username&username=' + encodeURIComponent(val);
    const res = await fetch(url);
    const data = await res.json();
    if (data.ok && data.exists) {
      usernameHelp.textContent = 'Username is already taken';
      usernameHelp.className = 'form-text text-danger';
    } else {
      usernameHelp.textContent = 'Username is available';
      usernameHelp.className = 'form-text text-success';
    }
  }, 300);
});

document.getElementById('registerForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const fd = new FormData(form);
  const username = (fd.get('username')||'').toString().trim();
  const firstname = (fd.get('firstname')||'').toString().trim();
  const lastname = (fd.get('lastname')||'').toString().trim();
  const password = (fd.get('password')||'').toString();
  const confirm = (fd.get('confirm')||'').toString();

  if (!username || !firstname || !lastname || !password || !confirm) {
    Swal.fire({ icon: 'warning', title: 'Validation', text: 'All fields are required.'});
    return;
  }
  if (password.length < 8) {
    Swal.fire({ icon: 'warning', title: 'Validation', text: 'Password must be at least 8 characters.'});
    return;
  }
  if (password !== confirm) {
    Swal.fire({ icon: 'warning', title: 'Validation', text: 'Passwords do not match.'});
    return;
  }

  fd.append('action', 'register');
  try {
    const res = await fetch('api.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (!data.ok) {
      Swal.fire({ icon: 'error', title: 'Registration failed', text: data.error || 'Please try again' });
      return;
    }
    Swal.fire({ icon: 'success', title: 'Registered', text: 'You can now login.'}).then(() => {
      window.location.href = 'login.php';
    });
  } catch (err) {
    Swal.fire({ icon: 'error', title: 'Network error', text: String(err) });
  }
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
