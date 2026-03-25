<?php 
session_start();
include("conexion.php");

if(isset($_POST['correo'])){

$correo=$_POST['correo'];
$password=$_POST['password'];


$sql="SELECT * FROM usuarios WHERE correo='$correo'";
$resultado=mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado)>0){

    $usuario = mysqli_fetch_assoc($resultado);


    if(password_verify($password, $usuario['password'])){

        $_SESSION['usuario']=$correo;
        header("Location:dashboard.php");

    }else{
        $error="Datos Incorrectos";
    }

}else{
    $error="Datos Incorrectos";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3>Iniciar de Sesión</h3>

<?php if(isset($error)){ echo "<div class='alert alert-danger'>$error</div>";}?>

<form method="POST">

<input type="email" name="correo" class="form-control mb-3" placeholder="Correo" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

<button class="btn btn-success w-100">Ingresar</button>

<br><br>

<a href="recuperar_password.php">¿Olvidaste tu contraseña?</a>

</form>

</div>
</div>
</div>
</div>
</div>

</body>
</html>