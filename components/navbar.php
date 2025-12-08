<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand"><h1>Welcome, <?= $_SESSION['first_name']?>!</h1></a>
    <div class="d-flex">
      <a href="functions/auth.php?action=logout" class="btn btn-outline-dark">Logout</a>
    </div>
  </div>
</nav>