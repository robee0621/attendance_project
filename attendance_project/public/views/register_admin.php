<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h2>Register (Admin)</h2>
  <form method="post" action="?action=register_admin">
    <div class="mb-3"><label>Full name</label><input name="full_name" class="form-control" required></div>
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-success">Register Admin</button>
  </form>
</div>
