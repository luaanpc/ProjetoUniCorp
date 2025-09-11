<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f5f7fa, #c3cfe2);
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px;
      border-right: 1px solid #e1e1e1;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
      background: #fff;
    }
    .sidebar .nav-link {
      font-weight: 500;
      color: #333;
      margin-bottom: 10px;
      border-radius: 6px;
      padding: 8px 12px;
    }
    .sidebar .nav-link.active,
    .sidebar .nav-link:hover {
      background: #e9f1ff;
      color: #0056b3;
    }
    main {
      margin-left: 240px;
      padding: 30px;
    }
    .card {
      border-radius: 12px;
      transition: all 0.2s ease;
    }
    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="#">Painel Admin</a>
    <div>
      <span class="text-white me-3">Olá, Admin</span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<nav class="sidebar d-flex flex-column pt-5 mt-4">
  <h5 class="mb-3 text-secondary">Menu</h5>
  <ul class="nav flex-column">
    <li>
      <a class="nav-link active" href="index.html">🏠 Início</a>
    </li>
    <li>
      <a class="nav-link" href="usuarios.php">👤 Usuários</a>
    </li>
    <li>
      <a class="nav-link" href="relatorios.php">📊 Relatórios</a>
    </li>
  </ul>
</nav>

<!-- Conteúdo -->
<main>
  <div class="pt-5 mt-3">
    <h1 class="h2 fw-semibold text-dark mb-4">Dashboard</h1>
    
    <div class="row">
      <!-- Card Usuários -->
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Usuários</h5>
            <p class="card-text text-secondary">Gerencie os usuários do sistema.</p>
            <a href="usuarios.php" class="btn btn-outline-primary">Acessar</a>
          </div>
        </div>
      </div>

      <!-- Card Relatórios -->
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Relatórios</h5>
            <p class="card-text text-secondary">Visualize relatórios do sistema.</p>
            <a href="relatorios.php" class="btn btn-outline-primary">Acessar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
