<?php
$host = 'db';
$user = 'usuario';
$pass = 'practica2025';
$dbname = 'practica_php';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h1>Hola Mundo</h1>";
    echo "<p>Conexión exitosa a la base de datos.</p>";

    //VERSION DE MYSQL
    $stmt = $conn->query("SELECT VERSION()");
    $version = $stmt->fetchColumn();
    echo "<p>Version de MySQL: " . $version . "</p>";

    //CREACIONN DE TABALA DE EJEMPLO SI ES QUE NO EXISTE
    $conn->exec("CREATE TABLE IF NOT EXISTS municipios (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        municipio VARCHAR(30) NOT NULL
    )");

    //INSERTAR DATOS DE EJEMPLO
    $conn->exec("INSERT INTO municipios (municipio) VALUES ('La Vega'), ('Santiago'), ('Azua')");

    ///MOSTRAR DATOS DE LA TABLA
    $stmt = $conn->query("SELECT * FROM municipios");
    echo "<h2>Municipios de RD:</h2><ul>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<li>" . htmlspecialchars($row['municipio']) . "</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}