<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="../dashboard/index.php">PHP CRM</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="../dashboard/index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="../customers/list.php">Customers</a></li>
      </ul>
      <span class="navbar-text text-light me-3">
        <?= $_SESSION['user']['name'] ?>
      </span>
      <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
