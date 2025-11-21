<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Mon Blog</title>
</head>

<body>
<div id="global">

<header id="id1">
    <a href="index.php"><h1 id="titreBlog">Mon Blog</h1></a>
    <p>Bienvenue sur ce blog simple sans architecture MVC.</p>
</header>

<div id="contenu">
<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=mon_blog;charset=utf8", "root", "");
    $posts = $db->query("SELECT * FROM T_BILLET ORDER BY BIL_ID DESC");
} catch(Exception $e) {
    die("Erreur : " . $e->getMessage());
}

foreach($posts as $post): ?>
    <article>
        <header>
            <h1 class="titreBillet"><?= htmlspecialchars($post["BIL_TITRE"]) ?></h1>
            <time><?= $post["BIL_DATE"] ?></time>
        </header>
        <p><?= nl2br(htmlspecialchars($post["BIL_CONTENU"])) ?></p>
    </article>
    <hr>
<?php endforeach; ?>
</div>

<footer id="piedBlog">
    <marquee>Version simple sans MVC</marquee>
</footer>

</div>
</body>
</html>