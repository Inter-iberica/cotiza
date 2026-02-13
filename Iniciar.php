<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Login animado monster</title>
</head>

<body>
    <div class="login">
        <img src="img/idle/1.png" id="monster" alt="">
        <form class="formulario" action="login.php" method="POST">
    <label>Usuario</label>
    <input type="text" name="username" id="input-usuario" placeholder="email@gmail.com" autocomplete="off" required>
    <label>Contraseña</label>
    <input type="password" name="password" id="input-clave" placeholder="*******" required>
    <button type="submit">Login</button>
</form>

    </div>
    <script src="javascript.js"></script>
</body>

</html>