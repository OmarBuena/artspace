<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Artspace</title>
  <link rel="icon" type="image/png" href="../images/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/register.css">
</head>
<body>
  <div class="container-fluid vh-100">
    <div class="row h-100 g-0">
      <!-- Left Side (Now Exactly 50%) -->
      <div class="col-md-6 d-none d-md-block left-side">
        <div class="overlay"></div>
        <div class="left-content text-white">
          <h1>Creation starts here</h1>
          <p class="lead">Access millions of free, high-resolution photos you can’t find anywhere else.</p>
        </div>
      </div>

      <!-- Right Side (Also 50%) -->
      <div class="col-md-6 right-side d-flex align-items-center justify-content-center p-4">
        <div class="auth-form">
          <!-- Register Form -->
          <div id="registerForm" class="form-panel slide-in-right active">
            <h2 class="fw-bold mb-3">ArtSpace</h2>
            <p class="text-muted">Already have an account? <a href="#" class="toggle-link" id="toLogin">Login</a></p>

            <form action="../php/signup.php" method="POST">
            <div class="row g-2 mb-3">
              <div class="col form-floating">
                <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First name" required>
                <label for="firstName">First Name</label>
              </div>
              <div class="col form-floating">
                <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last name" required>
                <label for="lastName">Last Name</label>
              </div>
            </div>

            <div class="form-floating mb-3">
              <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
              <label for="email">Email</label>
            </div>

            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
              <label for="username">Username</label>
            </div>

            <div class="form-floating mb-3">
              <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
              <label for="password">Password (min. 8 char)</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Join</button>
            <p class="small text-muted mt-3">By joining, you agree to the <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.</p>
          </form>
          </div>

          <!-- Login Form -->
          <div id="loginForm" class="form-panel d-none">
            <h2 class="fw-bold mb-3">Login</h2>
            <p class="text-muted">Don’t have an account? <a href="#" class="toggle-link" id="toRegister">Join</a></p>

          <form action="../php/login.php" method="POST">
            <div class="form-floating mb-3">
              <input type="email" class="form-control" id="loginEmail" name="loginEmail" placeholder="Email" required>
              <label for="loginEmail">Email</label>
            </div>

            <div class="form-floating mb-3">
              <input type="password" class="form-control" id="loginPassword" name="loginPassword" placeholder="Password" required>
              <label for="loginPassword">Password</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>

          </div>
        </div>
      </div>
    </div>
  </div>

<script>
  const toLogin = document.getElementById('toLogin');
  const toRegister = document.getElementById('toRegister');
  const registerForm = document.getElementById('registerForm');
  const loginForm = document.getElementById('loginForm');

  function showLogin() {
    registerForm.classList.remove('slide-in-right', 'slide-out-left', 'active');
    loginForm.classList.remove('slide-in-right', 'slide-out-left', 'active');
    registerForm.classList.add('slide-out-left');

    setTimeout(() => {
      registerForm.classList.add('d-none');
      loginForm.classList.remove('d-none');
      loginForm.classList.add('slide-in-right', 'active');
    }, 500);
  }

  function showRegister() {
    registerForm.classList.remove('slide-in-right', 'slide-out-left', 'active');
    loginForm.classList.remove('slide-in-right', 'slide-out-left', 'active');
    loginForm.classList.add('slide-out-right');

    setTimeout(() => {
      loginForm.classList.add('d-none');
      registerForm.classList.remove('d-none');
      registerForm.classList.add('slide-in-left', 'active');
    }, 500);
  }

  toLogin.addEventListener('click', (e) => {
    e.preventDefault();
    showLogin();
  });

  toRegister.addEventListener('click', (e) => {
    e.preventDefault();
    showRegister();
  });
</script>
</body>
</html>
