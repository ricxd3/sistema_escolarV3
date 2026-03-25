<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Sistema Escolar</title>

<!-- Bootstrap para diseño -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
<div class="card-body text-center">

<img src="logo/logo.png" alt="Logo" class="mb-3 rounded-square shadow" style="width:240px;">

<h1 class="mb-4">Sistema Escolar</h1>
<p class="text-muted">Panel de Acceso</p>

<!-- Botones principales -->
<div class="mt-3">
    <a href="login.php" class="btn btn-primary me-2">Iniciar Sesión</a>
    <a href="registro_usuario.php" class="btn btn-success">Registrar Usuario</a>
</div>

</div>
</div>
</div>

</body>
</html>
