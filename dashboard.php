<?php
include("conexion.php");

// 1. Consulta para TOTAL de envíos
$res_total = $conexion->query("SELECT COUNT(*) as total FROM envios");
$f_total = $res_total->fetch_assoc();
$total_envios = $f_total['total'] ?? 0;

// 2. Consulta para REGISTRADOS HOY
$fecha_hoy = date('Y-m-d');
$res_hoy = $conexion->query("SELECT COUNT(*) as hoy FROM envios WHERE fecha_envio = '$fecha_hoy'");
$f_hoy = $res_hoy->fetch_assoc();
$envios_hoy = $f_hoy['hoy'] ?? 0;

// 3. Validación de CONEXIÓN
$estado_sistema = ($conexion) ? "Activo" : "Error";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PackControl</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --morado: #6c5ce7; 
            --morado-oscuro: #4a3eb3;
            --gris-fondo: #f0f2f5;
            --texto: #2d3436;
        }
        
        body { margin: 0; font-family: 'Poppins', sans-serif; background: var(--gris-fondo); color: var(--texto); display: flex; }
        
        .sidebar { width: 250px; background: white; height: 100vh; box-shadow: 2px 0 15px rgba(0,0,0,0.05); position: fixed; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #eee; }
        .logo { background: var(--morado); color: white; padding: 10px 15px; border-radius: 10px; font-weight: bold; display: inline-block; }
        
        .menu { padding: 20px 10px; }
        .menu a { display: block; padding: 12px 15px; color: #636e72; text-decoration: none; border-radius: 10px; margin-bottom: 5px; font-weight: 600; transition: 0.3s; }
        .menu a:hover, .menu a.active { background: #f1f0ff; color: var(--morado); }
        
        .main { margin-left: 250px; padding: 40px; width: calc(100% - 250px); }
        
        .stats-container { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 20px; flex: 1; box-shadow: 0 10px 30px rgba(0,0,0,0.02); display: flex; flex-direction: column; align-items: center; text-align: center; border: 1px solid #f1f2f6; }
        .stat-card i { color: var(--morado); margin-bottom: 15px; }
        .stat-card h2 { margin: 0; font-size: 2rem; color: var(--texto); }
        .stat-card p { margin: 5px 0 0; color: #b2bec3; font-size: 0.9rem; }
        
        .status-active { color: #2ed573 !important; }
        
        .banner-container { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f2f6; margin-bottom: 30px; }
        .banner-img { width: 100%; height: 350px; object-fit: cover; }
        .banner-text { padding: 30px; }
        .banner-text h3 { margin: 0 0 10px; font-size: 1.4rem; }
        .banner-text p { margin: 0; color: #636e72; line-height: 1.6; }

        /* TUS ESTILOS DE REDES SOCIALES RECUPERADOS */
        .social-networks { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f2f6; text-align: center; }
        .social-networks h3 { margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; color: var(--texto); }
        .social-icons { display: flex; justify-content: center; gap: 20px; }
        .social-icons a { display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border-radius: 50%; color: white; text-decoration: none; font-size: 1.3rem; transition: 0.3s; }
        .instagram { background: #e1306c; }
        .instagram:hover { background: #c13584; transform: translateY(-3px); }
        .facebook { background: #1877f2; }
        .facebook:hover { background: #145dbf; transform: translateY(-3px); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-box"></i> PackControl</div>
        </div>
        <div class="menu">
            <a href="dashboard.php" class="active"><i class="fas fa-chart-pie"></i> Panel de Control</a>
            <a href="envios.php"><i class="fas fa-truck"></i> Envíos</a>
            <a href="reportes.php"><i class="fas fa-file-alt"></i> Reportes y Correo</a>
            <a href="index.php" style="color: #d63031; margin-top: 30px; display: block;"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="main">
        <h1 style="color: #2d3436; margin-bottom: 10px;">Panel de Control</h1>
        <p style="color: #636e72; margin-top: 0; margin-bottom: 30px;">Bienvenido al sistema logístico corporativo PackControl.</p>
        
        <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-boxes fa-2x"></i>
                <h2><?php echo $total_envios; ?></h2>
                <p>Total Envíos</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check fa-2x"></i>
                <h2><?php echo $envios_hoy; ?></h2>
                <p>Registrados Hoy</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-wifi fa-2x"></i>
                <h2 class="<?php echo ($estado_sistema == 'Activo') ? 'status-active' : ''; ?>">
                    <?php echo $estado_sistema; ?>
                </h2>
                <p>Conexión BD</p>
            </div>
        </div>

        <div class="banner-container">
            <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" class="banner-img" alt="Logística">
            <div class="banner-text">
                <h3>Control de Operaciones de Distribución</h3>
                <p>PackControl optimiza el rastreo e inserción de paquetes en tiempo real de forma segura. Accede a los módulos de control utilizando el menú de navegación izquierdo.</p>
            </div>
        </div>

        <div class="social-networks">
            <h3>Síguenos en nuestras redes sociales</h3>
            <div class="social-icons">
                <a href="https://instagram.com" target="_blank" class="instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://facebook.com" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
    </div>

</body>
</html>