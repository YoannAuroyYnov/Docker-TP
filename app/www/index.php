<?php
// Informations de connexion à la base de données
$host = 'db'; // Nom du conteneur MySQL dans le réseau Docker
$user = 'appuser';
$password = 'apppassword';
$db = 'appdb';
// Connexion à Redis
$redis = new Redis();
try {
$redis->connect('cache', 6379);
echo "<p>Connexion à Redis établie avec succès.</p>";
} catch (Exception $e) {
echo "<p>Erreur de connexion à Redis: " . $e->getMessage() . "</p>";
}
// Récupération du compteur de visites depuis Redis
$visits = 1;
if ($redis->exists('visits')) {
$visits = $redis->get('visits') + 1;
$redis->set('visits', $visits);
} else {
$redis->set('visits', 1);
}
echo "<h1>Application multi-conteneurs avec Docker</h1>";
echo "<p>Vous êtes le visiteur numéro: " . $visits . "</p>";
// Connexion à la base de données MySQL
try {
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
die("<p>La connexion à MySQL a échoué: " . $conn->connect_error . "</p>");
}
echo "<p>Connexion à MySQL établie avec succès.</p>";
// Création d'une table si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS messages (
id INT AUTO_INCREMENT PRIMARY KEY,
message TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
echo "<p>Table 'messages' prête.</p>";
} else {
echo "<p>Erreur lors de la création de la table: " . $conn->error . "
</p>";
}
// Insertion d'un message à chaque visite
$message = "Visite numéro " . $visits . " à " . date('Y-m-d H:i:s');
$sql = "INSERT INTO messages (message) VALUES ('" . $message . "')";
if ($conn->query($sql) === TRUE) {
echo "<p>Nouveau message enregistré.</p>";
} else {
echo "<p>Erreur d'insertion: " . $conn->error . "</p>";
}
// Affichage des 10 derniers messages
$sql = "SELECT * FROM messages ORDER BY created_at DESC LIMIT 10";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
echo "<h2>Derniers messages:</h2>";
echo "<ul>";
while($row = $result->fetch_assoc()) {
echo "<li>" . htmlspecialchars($row["message"]) . " (" .
$row["created_at"] . ")</li>";
}
} else {
echo "</ul>";
echo "<p>Aucun message trouvé.</p>";
}
$conn->close();
} catch (Exception $e) {
echo "<p>Erreur MySQL: " . $e->getMessage() . "</p>";
}
?>