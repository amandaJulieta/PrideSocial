<!DOCTYPE html>
<html>
<head>

<title>Red Social LGBT</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6f8;
}

.logo{
font-weight:bold;
font-size:28px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-10">

<div class="row">

<!-- TEXTO -->

<div class="col-md-6 d-flex flex-column justify-content-center">

<h1 class="logo">🌈 Comunidad LGBT</h1>

<p class="text-muted">
Conectá con personas, hacé amistades, encontrá citas y participá en la comunidad.
</p>

</div>

<!-- FORMULARIOS -->

<div class="col-md-6">

<?php
if(isset($mensaje)){
echo "<div class='alert alert-info'>$mensaje</div>";
}
?>

<div class="card mb-4">
<div class="card-body">

<h5 class="card-title">Registrarse</h5>

<form method="POST">

<div class="mb-3">
<input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
</div>

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Contraseña" required>
</div>

<div class="mb-3">
<select name="identidad" class="form-select" required>

<option value="">Identidad de género</option>
<option value="hombre">Hombre</option>
<option value="mujer">Mujer</option>
<option value="mujer_trans">Mujer Trans</option>
<option value="hombre_trans">Hombre Trans</option>
<option value="travesti">Travesti</option>
<option value="no_binario">No binario</option>
<option value="genderfluid">Genderfluid</option>
<option value="otro">Otro</option>

</select>
</div>

<div class="mb-3">
<select name="genero" class="form-select" required>
    <option value="">Género</option>
    <option value="mujer">Mujer</option>
    <option value="hombre">Hombre</option>
    <option value="none">Prefiero no decirlo</option>
</select>
</div>

<button class="btn btn-primary w-100" name="register">
Crear cuenta
</button>

</form>

</div>
</div>

<div class="card">
<div class="card-body">

<h5 class="card-title">Iniciar sesión</h5>

<form method="POST">

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Contraseña" required>
</div>

<button class="btn btn-success w-100" name="login">
Entrar
</button>

</form>

</div>
</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>