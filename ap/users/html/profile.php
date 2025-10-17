<?php
include('../php/fetch_user.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($user['username']) ?>'s Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/profile.css">
</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      
      <!-- Sidebar -->
      <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm rounded-3">
          <a href="#" class="list-group-item list-group-item-action active">Edit profile</a>
          <a href="../html/dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
          <a href="../php/logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4">
          <h4 class="mb-4 fw-semibold">Edit Profile</h4>

          <form action="../php/update_profile.php" method="POST">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">First name</label>
                <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Last name</label>
                <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username']) ?>">
              <small class="text-muted">Only letters, numbers, and underscores allowed.</small>
            </div>

            <hr>

            <div class="text-end">
              <button type="submit" class="btn btn-dark px-4">Save changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
