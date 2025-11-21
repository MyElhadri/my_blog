<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>MVC V2</title>
</head>

<body>
<div id="global">

<header id="id1">
    <h1 id="titreBlog">Mon Blog - MVC V2</h1>
    <p>Version MVC 2 : Model séparé.</p>
</header>

<div id="contenu">
<?php foreach($posts as $post): ?>
    <article>
        <header>
            <h1 class="titreBillet"><?= $post["BIL_TITRE"] ?></h1>
            <time><?= $post["BIL_DATE"] ?></time>
        </header>
        <p><?= $post["BIL_CONTENU"] ?></p>
    </article>
    <hr>
<?php endforeach; ?>
</div>

<footer id="piedBlog">
    <marquee>MVC_V2</marquee>
</footer>

</div>
</body>
</html>