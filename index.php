<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - PackControl</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --morado: #6c5ce7; --gris-fondo: #f0f2f5; }
        body { margin: 0; font-family: 'Poppins', sans-serif; background: var(--gris-fondo); height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-card { background: white; padding: 40px; border-radius: 20px; width: 350px; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border-top: 8px solid var(--morado); }
        .logo-box { background: var(--morado); width: 70px; height: 70px; margin: 0 auto 20px; border-radius: 15px; display: flex; justify-content: center; align-items: center; }
        .logo-box i { color: white; font-size: 2rem; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 2px solid #dfe6e9; border-radius: 10px; box-sizing: border-box; font-family: 'Poppins'; }
        .btn-login { width: 100%; padding: 15px; background: var(--morado); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s; width: 100%; }
        .btn-login:hover { background: #4a3eb3; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-box"><i class="fas fa-box"></i></div>
        <h2>PACKCONTROL</h2>
        <form action="dashboard.php" method="POST">
            <input type="text" placeholder="Usuario" required>
            <input type="password" placeholder="Contraseña" required>
            <button type="submit" class="btn-login">ENTRAR</button>
        </form>
    </div>
</body>
</html>