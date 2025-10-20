<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_admin_or_redirect();
$user = current_user();
?>
<?php include __DIR__ . '/partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">All Users</h3>
  <div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
  </div>
</div>

<div class="row g-3 align-items-center mb-3">
  <div class="col-auto">
    <label for="searchInput" class="col-form-label">Search</label>
  </div>
  <div class="col-auto flex-grow-1">
    <input type="text" id="searchInput" class="form-control" placeholder="Username, Firstname or Lastname">
  </div>
</div>

<div class="table-responsive">
  <table class="table table-striped" id="usersTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Firstname</th>
        <th>Lastname</th>
        <th>Is Admin</th>
        <th>Date Added</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addUserForm">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
          </div>
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Firstname</label>
              <input type="text" class="form-control" name="firstname" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Lastname</label>
              <input type="text" class="form-control" name="lastname" required>
            </div>
          </div>
          <div class="row g-2 mt-1">
            <div class="col-md-6">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm Password</label>
              <input type="password" class="form-control" name="confirm" required>
            </div>
          </div>
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" value="1" id="isAdmin" name="is_admin">
            <label class="form-check-label" for="isAdmin">Is Admin</label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="submitAddUser" class="btn btn-primary">Add User</button>
      </div>
    </div>
  </div>
</div>

<script>
async function loadUsers(query='') {
  const url = 'api.php?action=users_list' + (query ? '&q=' + encodeURIComponent(query) : '');
  const res = await fetch(url);
  const data = await res.json();
  if (!data.ok) {
    Swal.fire({ icon: 'error', title: 'Error', text: data.error || 'Failed to load users' });
    return;
  }
  const tbody = document.querySelector('#usersTable tbody');
  tbody.innerHTML = '';
  for (const u of data.users) {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${u.id}</td>
      <td>${u.username}</td>
      <td>${u.firstname}</td>
      <td>${u.lastname}</td>
      <td>${u.is_admin ? 'Yes' : 'No'}</td>
      <td>${u.date_added}</td>
    `;
    tbody.appendChild(tr);
  }
}

document.getElementById('searchInput').addEventListener('input', (e) => {
  const q = e.target.value.trim();
  loadUsers(q);
});

document.getElementById('submitAddUser').addEventListener('click', async () => {
  const form = document.getElementById('addUserForm');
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
  fd.append('action', 'add_user');
  try {
    const res = await fetch('api.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (!data.ok) {
      Swal.fire({ icon: 'error', title: 'Add failed', text: data.error || 'Please try again' });
      return;
    }
    Swal.fire({ icon: 'success', title: 'User added' });
    form.reset();
    const modalEl = document.getElementById('addUserModal');
    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    modal.hide();
    loadUsers();
  } catch (err) {
    Swal.fire({ icon: 'error', title: 'Network error', text: String(err) });
  }
});

document.addEventListener('DOMContentLoaded', () => loadUsers());
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
