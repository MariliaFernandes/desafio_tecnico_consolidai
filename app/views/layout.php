<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Desafio PHP</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="desafio_tecnico_consolidai/public/index.php?r=clientes.list">Desafio PHP</a>
    <div class="navbar-nav">
      <a class="nav-link" href="desafio_tecnico_consolidai/public/index.php?r=clientes.list">Clientes</a>
      <a class="nav-link" href="desafio_tecnico_consolidai/public/index.php?r=pedidos.list">Pedidos</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
<?php if(isset($content)) echo $content; ?>
</div>
</body>
</html>
