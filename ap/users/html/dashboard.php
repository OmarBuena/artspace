<?php
session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['username'])) {
  header("Location: ../php/login.php");
  exit();
}

$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ArtSpace</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="icon" type="image/png" href="../images/logo.png">
</head>
<body>
  <header class="navbar navbar-expand-lg bg-dark text-white py-3 px-4">
    <div class="container-fluid d-flex align-items-center justify-content-between">
      <h1 class="fw-semibold mb-0 me-4">ArtSpace</h1>
      <form class="d-flex flex-grow-1 mx-3 search-bar" role="search">
        <input class="form-control me-2 flex-grow-1" type="search" placeholder="Search artworks, artists..." aria-label="Search">
        <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
      </form>
      <nav class="d-flex align-items-center ms-3">
        <a href="dashboard.php" class="text-white text-decoration-none me-3">Home</a>
        <a href="#" class="text-white text-decoration-none me-3">My Gallery</a>
        <a href="#" class="text-white text-decoration-none me-3">Upload Art</a>
        <a href="profile.php" class="text-white text-decoration-none me-3">Profile</a>
        <form action="../php/logout.php" method="POST" class="m-0">
          <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
      </nav>
    </div>
  </header>

  <div class="container py-5">
    <div class="welcome fs-4 fw-semibold mb-4">
      Welcome back, <span id="userEmail"><?php echo $username; ?></span> 🎨
    </div>

    <div class="art-grid">
      <div class="card art-card border-0 shadow-sm">
        <img src="https://images.unsplash.com/photo-1511765224389-37f0e77cf0eb?auto=format&fit=crop&w=800&q=80" alt="Art 1">
        <div class="card-body">
          <h5 class="card-title">Urban Expression</h5>
          <p class="card-text">Modern digital art inspired by city chaos.</p>
          <p class="card-text"><small>by Olivia Cruz</small></p>
        </div>
      </div>

      <div class="card art-card border-0 shadow-sm">
        <img src="https://plus.unsplash.com/premium_photo-1760519885697-b69b5021f5ae?auto=format&fit=crop&q=80&w=1632" alt="Art 2">
        <div class="card-body">
          <h5 class="card-title">Abstract</h5>
          <p class="card-text">Shadow</p>
          <p class="card-text"><small>by Lorrine Salinas</small></p>
        </div>
      </div>

      <div class="card art-card border-0 shadow-sm">
        <img src="https://plus.unsplash.com/premium_photo-1661698580548-dc72a829c63e?auto=format&fit=crop&q=80&w=1470" alt="Art 4">
        <div class="card-body">
          <h5 class="card-title">Sunset Mirage</h5>
          <p class="card-text">Dreamlike colors inspired by dusk.</p>
          <p class="card-text"><small>by Marco Deen</small></p>
        </div>
      </div>

      <div class="card art-card border-0 shadow-sm">
        <img src="https://images.unsplash.com/photo-1760053186649-af6a55ec969d?auto=format&fit=crop&q=80&w=736" alt="Art 5">
        <div class="card-body">
          <h5 class="card-title">Serenity</h5>
          <p class="card-text">Peaceful minimalist concept art.</p>
          <p class="card-text"><small>by Mei Takahashi</small></p>
        </div>
      </div>

      <div class="card art-card border-0 shadow-sm">
        <img src="https://images.unsplash.com/photo-1733433304793-7cd5d0da47ac?auto=format&fit=crop&q=80&w=687" alt="Art 6">
        <div class="card-body">
          <h5 class="card-title">Drift</h5>
          <p class="card-text">A study on fluid motion and light.</p>
          <p class="card-text"><small>by Jonas Velez</small></p>
        </div>
      </div>

      <div class="card art-card border-0 shadow-sm">
        <img src="https://plus.unsplash.com/premium_photo-1760464278703-3672cf49e616?auto=format&fit=crop&q=80&w=1470" alt="Art 7">
        <div class="card-body">
          <h5 class="card-title">Nature</h5>
          <p class="card-text">A study on Nature</p>
          <p class="card-text"><small>by Jonas Velez</small></p>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
      <div class="mb-3">
        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
        <a href="#" class="text-white me-3"><i class="bi bi-twitter-x"></i></a>
        <a href="#" class="text-white"><i class="bi bi-envelope-fill"></i></a>
      </div>
      <p class="mb-0">© 2025 ArtSpace. All Rights Reserved.</p>
    </div>
  </footer>

  <div class="modal fade" id="artModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-body p-0 d-flex flex-wrap">
          <div class="flex-fill text-center bg-light p-3 d-flex flex-column justify-content-center align-items-center" style="max-width: 60%;">
            <img id="modalArtImage" src="" alt="Artwork" class="img-fluid rounded mb-3" style="max-height: 75vh; object-fit: contain;">
            <h5 id="modalArtTitle" class="fw-semibold mb-1"></h5>
            <p id="modalArtDesc" class="text-muted mb-1"></p>
            <p id="modalArtAuthor" class="text-secondary mb-3"></p>
            <div class="d-flex justify-content-center align-items-center gap-4 border-top pt-3 w-100">
              <button class="btn icon-btn like-btn"><i class="bi bi-heart"></i></button>
              <button class="btn icon-btn"><i class="bi bi-chat"></i></button>
              <button class="btn icon-btn save-btn"><i class="bi bi-bookmark"></i></button>
            </div>
          </div>

          <div class="border-start p-4" style="width: 40%; max-height: 80vh; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">Comments</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div id="commentSection">
              <div class="comment mb-3"><strong>@artlover22</strong> ❤️ Love this piece!</div>
              <div class="comment mb-3"><strong>@studio_jane</strong> The colors are stunning.</div>
              <div class="comment mb-3"><strong>@mikevisuals</strong> Feels like a dream. Wow.</div>
            </div>

            <hr>

            <div class="d-flex">
              <input type="text" class="form-control me-2" placeholder="Add a comment...">
              <button class="btn btn-warning">Post</button>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll('.art-card').forEach(card => {
      card.addEventListener('click', () => {
        const img = card.querySelector('img').src;
        const title = card.querySelector('.card-title').textContent;
        const desc = card.querySelector('.card-text').textContent;
        const author = card.querySelector('small').textContent;

        document.getElementById('modalArtImage').src = img;
        document.getElementById('modalArtTitle').textContent = title;
        document.getElementById('modalArtDesc').textContent = desc;
        document.getElementById('modalArtAuthor').textContent = author;

        new bootstrap.Modal(document.getElementById('artModal')).show();
      });
    });

    document.addEventListener('click', e => {
      if (e.target.closest('.like-btn')) {
        const icon = e.target.closest('.like-btn').querySelector('i');
        icon.classList.toggle('bi-heart');
        icon.classList.toggle('bi-heart-fill');
        icon.classList.toggle('text-danger');
      }
      if (e.target.closest('.save-btn')) {
        const icon = e.target.closest('.save-btn').querySelector('i');
        icon.classList.toggle('bi-bookmark');
        icon.classList.toggle('bi-bookmark-fill');
        icon.classList.toggle('text-warning');
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
