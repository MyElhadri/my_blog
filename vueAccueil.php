<?php foreach($posts as $post): ?>
<article>
    <header>
        <h1 class="titreBillet"><?= $post["BIL_TITRE"] ?></h1>
        <time><?= $post["BIL_DATE"] ?></time>
    </header>
    <p><?= $post["BIL_CONTENU"] ?></p>
</article>
<hr>
<?php endforeach; ?>