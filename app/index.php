<?php
$servername = getenv('MYSQL_HOST');
$username = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');
$dbname = getenv('MYSQL_DATABASE');

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->query("SELECT * FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h1>Lista de Usuarios</h1>";
    echo "<ul>";
    foreach ($users as $user) {
        echo "<li>" . htmlspecialchars($user['nombre']) . " - " . htmlspecialchars($user['email']) . "</li>";
    }
    echo "</ul>";

    echo '<form action="users.php" method="POST">
        <h3>Agregar nuevo usuario</h3>
        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <input type="email" name="email" placeholder="Correo" required><br>
        <button type="submit">Agregar</button>
    </form>';

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

