<?php
function getConnexion() {
    $host = 'localhost';
    $dbname = 'mglsi';
    $username = 'root';
    $password = 'root';
    $port = 8889;
    $socket = '/Applications/MAMP/tmp/mysql/mysql.sock';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;port=$port;unix_socket=$socket", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Connection DB echouée: " . $e->getMessage());
    }
}

function getArticlesByCategory($categorie_id = null) {
    $pdo = getConnexion();
    
    if ($categorie_id != null) {
        $stmt = $pdo->prepare("SELECT * FROM Article WHERE categorie = ?");
        $stmt->execute([$categorie_id]);
    } else {
        $stmt = $pdo->query("SELECT * FROM Article");
    }
    return $stmt->fetchAll();
}

function getCategories() {
    $pdo = getConnexion();
    $stmt = $pdo->query("SELECT * FROM Categorie");
    return $stmt->fetchAll();
}

// function getAllArticles() {
//     $pdo = getConnexion();
//     $stmt = $pdo->query("SELECT * FROM Article");
//     return $stmt->fetchAll();
// }
?>