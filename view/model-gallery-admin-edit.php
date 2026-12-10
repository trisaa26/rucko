<article>
    <form method="post" enctype="multipart/form-data">
        <label>Naslov</label>
        <input type="text" name="food_title" value="<?= $article['food_title'] ?? '' ?>">
        <label>Cijena</label>
        <input type="number" step="0.01" name="food_price" value="<?= $article['food_price'] ?? '' ?>">
        <label>Slika hrane</label>
        <input name="food_image" type="file">
        <button>Posalji</button>
    </form>
    
    
</article>
