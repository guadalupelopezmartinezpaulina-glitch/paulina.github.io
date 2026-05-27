<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("conexion.php");

// Lógica para eliminar registro
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conexion->query("DELETE FROM envios WHERE id_envio = $id");
    header("Location: envios.php");
    exit();
}

// Lógica para guardar registro
if (isset($_POST['guardar'])) {
    $o = $_POST['origen']; 
    $d = $_POST['destino']; 
    $f = $_POST['fecha']; 
    $g = $_POST['guia'];
    $conexion->query("INSERT INTO envios (origen, destino, fecha_envio, numero_guia) VALUES ('$o', '$d', '$f', '$g')");
}

// Obtener la última ruta para el mapa
$consulta_ruta = $conexion->query("SELECT origen, destino FROM envios ORDER BY id_envio DESC LIMIT 1");
$datos_ruta = $consulta_ruta->fetch_assoc();

$origen_js = $datos_ruta['origen'] ?? "Tuxtla Gutierrez";
$destino_js = $datos_ruta['destino'] ?? "San Cristobal de las Casas";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Envíos - PackControl</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://rawcdn.githack.com/ewoken/Leaflet.MovingMarker/master/MovingMarker.js"></script>

    <style>
        :root { 
            --morado: #6c5ce7; 
            --morado-oscuro: #4a3eb3;
            --gris-fondo: #f0f2f5;
            --texto: #2d3436;
        }
        
        body { margin: 0; font-family: 'Poppins', sans-serif; background: var(--gris-fondo); color: var(--texto); display: flex; }
        
        .sidebar { width: 250px; background: white; height: 100vh; box-shadow: 2px 0 15px rgba(0,0,0,0.05); position: fixed; z-index: 1000; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #eee; }
        .logo { background: var(--morado); color: white; padding: 10px 15px; border-radius: 10px; font-weight: bold; display: inline-block; }
        
        .menu { padding: 20px 10px; }
        .menu a { display: block; padding: 12px 15px; color: #636e72; text-decoration: none; border-radius: 10px; margin-bottom: 5px; font-weight: 600; transition: 0.3s; }
        .menu a:hover, .menu a.active { background: #f1f0ff; color: var(--morado); }
        
        .main { margin-left: 250px; padding: 40px; width: calc(100% - 250px); display: flex; gap: 30px; }
        
        .panel-izquierdo { flex: 1.2; display: flex; flex-direction: column; gap: 30px; }
        .panel-derecho { flex: 1; }
        
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f2f6; }
        h2 { margin-top: 0; margin-bottom: 20px; font-size: 1.4rem; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group.full { grid-column: span 2; }
        
        label { font-weight: 600; font-size: 0.9rem; color: #636e72; }
        input { padding: 12px; border: 2px solid #dfe6e9; border-radius: 10px; font-family: 'Poppins'; font-size: 0.95rem; box-sizing: border-box; width: 100%; transition: 0.3s; }
        input:focus { border-color: var(--morado); outline: none; }
        
        .btn-guardar { background: var(--morado); color: white; border: none; padding: 15px; border-radius: 10px; font-weight: bold; font-family: 'Poppins'; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-guardar:hover { background: var(--morado-oscuro); }
        
        #map { height: 400px; width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f2f6; }
        
        .tabla-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 15px; border-bottom: 1px solid #f1f2f6; }
        th { color: #b2bec3; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
        td { font-size: 0.95rem; }
        
        .btn-eliminar { color: #d63031; text-decoration: none; font-weight: bold; background: #fff0f0; padding: 5px 10px; border-radius: 6px; transition: 0.3s; }
        .btn-eliminar:hover { background: #d63031; color: white; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-box"></i> PackControl</div>
        </div>
        <div class="menu">
            <a href="dashboard.php"><i class="fas fa-chart-pie"></i> Panel de Control</a>
            <a href="envios.php" class="active"><i class="fas fa-truck"></i> Envíos</a>
            <a href="reportes.php"><i class="fas fa-file-alt"></i> Reportes y Correo</a>
            <a href="index.php" style="color: #d63031; margin-top: 30px; display: block;"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="main">
        <div class="panel-izquierdo">
            <div class="card">
                <h2>Registrar Nuevo Envío</h2>
                <form action="envios.php" method="POST" class="form-grid">
                    <div class="form-group">
                        <label>Origen</label>
                        <input type="text" name="origen" placeholder="Ej. Tuxtla Gutierrez" required>
                    </div>
                    <div class="form-group">
                        <label>Destino</label>
                        <input type="text" name="destino" placeholder="Ej. Comitan" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Envío</label>
                        <input type="date" name="fecha" required>
                    </div>
                    <div class="form-group">
                        <label>Número de Guía</label>
                        <input type="text" name="guia" placeholder="Ej. TRK-98342" required>
                    </div>
                    <button type="submit" name="guardar" class="btn-guardar full">Guardar Envío e Iniciar Ruta</button>
                </form>
            </div>

            <div class="card">
                <h2>Registros de Envíos Activos</h2>
                <div class="tabla-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Origen</th>
                                <th>Destino</th>
                                <th>Fecha</th>
                                <th>N° Guía</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = $conexion->query("SELECT * FROM envios ORDER BY id_envio DESC");
                            while($f = $res->fetch_assoc()){
                                echo "<tr>";
                                echo "<td>".$f['origen']."</td>";
                                echo "<td>".$f['destino']."</td>";
                                echo "<td>".$f['fecha_envio']."</td>";
                                echo "<td><code>".$f['numero_guia']."</code></td>";
                                echo "<td><a class='btn-eliminar' href='envios.php?eliminar=".$f['id_envio']."'>Eliminar</a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="panel-derecho">
            <div style="position: sticky; top: 40px;">
                <h2 style="margin-bottom: 20px;">Monitoreo de Ruta Activa</h2>
                <div id="map"></div>
            </div>
        </div>
    </div>

    <script>
        // Inicializar mapa dinámico centrado en Chiapas
        var map = L.map('map').setView([16.7528, -93.1152], 8);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        var origen = "<?php echo $origen_js; ?>";
        var destino = "<?php echo $destino_js; ?>";

        async function cargarRuta(c1, c2) {
            try {
                const res1 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${c1}`);
                const res2 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${c2}`);
                const d1 = await res1.json();
                const d2 = await res2.json();

                if (d1[0] && d2[0]) {
                    var p1 = [d1[0].lat, d1[0].lon];
                    var p2 = [d2[0].lat, d2[0].lon];
                    var ruta = [p1, p2];

                    L.polyline(ruta, {color: '#6c5ce7', weight: 4}).addTo(map);

                    var carIcon = L.icon({
                        iconUrl: 'https://cdn-icons-png.flaticon.com/512/754/754848.png',
                        iconSize: [35, 35], iconAnchor: [17, 17]
                    });

                    var marker = L.movingMarker(ruta, [6000], {autostart: true, loop: true, icon: carIcon});
                    marker.addTo(map);
                    
                    L.marker(p1).addTo(map).bindPopup("Origen: " + c1).openPopup();
                    L.marker(p2).addTo(map).bindPopup("Destino: " + c2);
                    
                    map.fitBounds(ruta);
                }
            } catch (error) {
                console.error("Error al renderizar la ruta logística: ", error);
            }
        }

        cargarRuta(origen, destino);
    </script>
</body>
</html>