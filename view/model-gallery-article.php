<?php $article = $_output['article']; ?>

<article class="single-article">
    <h2>Cijena: <?= htmlspecialchars($article['food_price']) ?> KM</h2>

    <div class="article-image">
        <img src="<?= $article['food_image_filename'] ?>" class="img-fluid" alt="<?= htmlspecialchars($article['food_title']) ?>">
    </div>
</article>
