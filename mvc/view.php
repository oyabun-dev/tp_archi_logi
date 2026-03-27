<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actu Polytech</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <h1>Actu Polytech (MVC)</h1>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <?php foreach ($categories as $categorie): ?>
                    <li><a href="index.php?categorie=<?= $categorie['id'] ?>"><?= $categorie['libelle'] ?></a></li>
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
