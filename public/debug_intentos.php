<?php
// C:\xampp\htdocs\dai\public\debug_final.php

// Conexión directa a MySQL
$conn = new mysqli('localhost', 'root', '', 'sistema_registro');

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h2>🔍 DEBUG FINAL - Intentos de Login</h2>";

// 1. Ver registros
echo "<h3>1. Registros en login_intentos:</h3>";
$result = $conn->query("SELECT * FROM login_intentos ORDER BY fecha DESC");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>IP</th><th>Username</th><th>Fecha</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['ip']}</td><td>{$row['username']}</td><td>{$row['fecha']}</td></tr>";
}
echo "</table>";

// 2. Probar inserción
echo "<h3>2. Insertar intento de prueba:</h3>";
$ip = '::1';
$username = 'admin';
$conn->query("INSERT INTO login_intentos (ip, username) VALUES ('$ip', '$username')");
echo "✅ Inserción realizada<br>";

// 3. Contar intentos
echo "<h3>3. Conteo con UNIX_TIMESTAMP:</h3>";
$minutos = 10;
$sql = "SELECT COUNT(*) as total FROM login_intentos 
        WHERE ip = '$ip' AND username = '$username' 
        AND UNIX_TIMESTAMP(fecha) > UNIX_TIMESTAMP(NOW()) - $minutos * 60";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
echo "Intentos en los últimos $minutos minutos: <strong>{$row['total']}</strong><br>";

// 4. Limpiar
echo "<h3>4. Limpiar intentos:</h3>";
$conn->query("DELETE FROM login_intentos WHERE ip = '$ip' AND username = '$username'");
echo "✅ Limpiados<br>";

echo "<br><a href='/dai/public/auth/login'>🔐 Ir al Login</a>";

$conn->close();
?>