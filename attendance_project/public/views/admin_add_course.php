<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h2>Add Course</h2>
  <form method="post" action="?action=admin_add_course">
    <div class="mb-3"><label>Code</label><input name="code" class="form-control" required></div>
    <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
    <button class="btn btn-success">Add</button>
  </form>
</div>
