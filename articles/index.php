<?php
    $host = 'localhost';
    $dbname = 'mglsi';
    $username = 'root';
    // $password = 'root';
    $port = 8889;
    $socket = '/Applications/MAMP/tmp/mysql/mysql.sock';

    $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_NUMBER_INT);
    if (isset($get)) {
        extract($get);
    
    var_dump($categorie);

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;port=$port;unix_socket=$socket", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Connection DB echouée: " . $e->getMessage());
    }

    if (isset($categorie)) {
        $categorie_id = $categorie;
        $stmt = $pdo->prepare("SELECT * FROM Article WHERE categorie = ?");
        $stmt->execute([$categorie_id]);
    } else {
        $stmt = $pdo->query("SELECT * FROM Article");
    }
    $articles = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT * FROM Categorie");
    $categories = $stmt->fetchAll();

    // get all categories
    $stmt = $pdo->query("SELECT * FROM Categorie");
    $categories = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des articles</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <header>
        <h1>Gestion des articles</h1>
        <nav>
            <ul>
                <?php foreach ($categories as $categorie): ?>
                    <li><a href="?categorie=<?= $categorie['id'] ?>"><?= $categorie['libelle'] ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>
    <div class="articles">
        <?php foreach ($articles as $article): ?>
                <div class="article">
                    <h2><?= $article['titre'] ?></h2>
                    <p><?= $article['contenu'] ?></p>
                </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
