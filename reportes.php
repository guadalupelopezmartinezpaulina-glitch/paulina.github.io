<?php
include("conexion.php");

// Consulta real a tu tabla de envíos para procesar los datos
$resultado_envios = $conexion->query("SELECT id_envio, origen, destino, fecha_envio, numero_guia FROM envios ORDER BY id_envio DESC");

// ---------------------------------------------------------------------
// 1. LÓGICA PARA EXPORTAR A EXCEL REAL (.xls)
// ---------------------------------------------------------------------
if (isset($_GET['exportar']) && $_GET['exportar'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=Reporte_Envios_PackControl.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    echo "<table border='1'>";
    echo "<tr><th style='background-color: #6c5ce7; color: white;'>Folio</th><th>Origen</th><th>Destino</th><th>Fecha de Envio</th><th>Numero de Guia</th></tr>";
    while($fila = $resultado_envios->fetch_assoc()) {
        echo "<tr>";
        echo "<td>#00" . $fila['id_envio'] . "</td>";
        echo "<td>" . $fila['origen'] . "</td>";
        echo "<td>" . $fila['destino'] . "</td>";
        echo "<td>" . $fila['fecha_envio'] . "</td>";
        echo "<td>" . $fila['numero_guia'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    exit();
}

// ---------------------------------------------------------------------
// 2. LÓGICA PARA EXPORTAR A PDF (Usando la ventana de impresión optimizada)
// ---------------------------------------------------------------------
// Nota: La forma más limpia en desarrollo local para generar un PDF con tus estilos morados 
// sin romper el código es mandar la plantilla directo al motor de impresión de Windows/Chrome.

// 3. Lógica para el envío simulado de correo electrónico
$mensaje_correo = "";
if (isset($_POST['enviar_correo'])) {
    $destinatario = $_POST['correo_destino'];
    $mensaje_correo = "<div class='alerta-exito'>📧 Notificación enviada con éxito al correo: <strong>$destinatario</strong> (Modo Local Activo)</div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes y Correo - PackControl</title>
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
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px; }
        h1, h2 { color: var(--texto); margin-top: 0; }
        .tabla-reporte { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tabla-reporte th, .tabla-reporte td { padding: 14px; text-align: left; border-bottom: 1px solid #eee; }
        .tabla-reporte th { background: #f8f9fa; color: #636e72; font-weight: 600; }

        .btn {
            background: var(--morado); color: white; border: none; padding: 10px 20px; border-radius: 8px;
            cursor: pointer; font-weight: bold; font-family: 'Poppins'; margin-right: 10px;
            transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 0.9rem;
        }
        .btn:hover { background: var(--morado-oscuro); }
        .btn-excel { background: #217346; }
        .btn-excel:hover { background: #1a5c38; }
        .btn-pdf { background: #d63031; }
        .btn-pdf:hover { background: #b32424; }
        .form-correo { display: flex; gap: 10px; margin-top: 15px; }
        .input-correo { flex: 1; padding: 10px 15px; border: 2px solid #dfe6e9; border-radius: 8px; font-family: 'Poppins'; }
        .alerta-exito { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #28a745; }

        @media print {
            .sidebar, .acciones-modulo, .form-correo, h2, hr, p, h1 { display: none !important; }
            .main { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .card { box-shadow: none !important; padding: 0 !important; }
            .tabla-reporte th { background: #6c5ce7 !important; color: white !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-box"></i> PackControl</div>
        </div>
        <div class="menu">
            <a href="dashboard.php"><i class="fas fa-chart-pie"></i> Panel de Control</a>
            <a href="envios.php"><i class="fas fa-truck"></i> Envíos</a>
            <a href="reportes.php" class="active"><i class="fas fa-file-alt"></i> Reportes y Correo</a>
            <a href="index.php" style="color: #d63031; margin-top: 30px; display: block;"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="main">
        <h1>Módulo de Reportes e Integración Logística</h1>
        <p style="color: #636e72; margin-bottom: 30px;">Generación de medios de información impresos, digitales y notificaciones por correo electrónico.</p>

        <?php echo $mensaje_correo; ?>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h2>Historial Operativo de Paquetería</h2>
                    <p style="color: #7f8c8d; margin: 0;">Medio informativo oficial con registros activos en la base de datos local.</p>
                </div>
                <div class="acciones-modulo">
                    <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Imprimir Plantilla</button>
                    
                    <button class="btn btn-pdf" onclick="window.print()"><i class="fas fa-file-pdf"></i> Exportar PDF</button>
                    
                    <a href="reportes.php?exportar=excel" class="btn btn-excel"><i class="fas fa-file-excel"></i> Exportar Excel</a>
                </div>
            </div>

            <table class="tabla-reporte">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Fecha de Envío</th>
                        <th>Número de Guía</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Reiniciar el puntero de la consulta para mostrar la tabla en la página
                    $resultado_envios->data_seek(0);
                    if ($resultado_envios && $resultado_envios->num_rows > 0) {
                        while($fila = $resultado_envios->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>#00" . $fila['id_envio'] . "</strong></td>";
                            echo "<td>" . htmlspecialchars($fila['origen']) . "</td>";
                            echo "<td>" . htmlspecialchars($fila['destino']) . "</td>";
                            echo "<td>" . $fila['fecha_envio'] . "</td>";
                            echo "<td><code>" . htmlspecialchars($fila['numero_guia']) . "</code></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; color:#95a5a6;'>No existen registros de envíos actualmente en el sistema.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Módulo Digital: Notificación de Envíos por Correo</h2>
            <p style="color: #7f8c8d; margin: 0;">Permite enviar un extracto informativo del estatus documental a la cuenta del destinatario seleccionado.</p>
            
            <form action="reportes.php" method="POST" class="form-correo">
                <input type="email" name="correo_destino" class="input-correo" placeholder="ejemplo@correo.com o cuenta del cliente..." required>
                <button type="submit" name="enviar_correo" class="btn"><i class="fas fa-paper-plane"></i> Despachar Correo</button>
            </form>
        </div>
    </div>

</body>
</html>