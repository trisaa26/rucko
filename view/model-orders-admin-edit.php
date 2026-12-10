<article>
    <h2>Izmena statusa porudžbine #<?= htmlspecialchars($article['orders_id']) ?></h2>

    <?php
    // 🔹 Dekodiraj JSON sa stavkama narudžbine
    $stavke = [];
    if (!empty($article['orders_order'])) {
        $stavke = json_decode($article['orders_order'], true);
        if (!is_array($stavke)) $stavke = [];
    }
    ?>

    <!-- Prikaz detalja narudžbine -->
    <div class="order-details">
        <h3>Detalji porudžbine:</h3>

        <?php if (!empty($stavke)): ?>
            <ul>
                <?php foreach ($stavke as $s): ?>
                    <li><?= htmlspecialchars($s['hrana']) ?> — <?= (int)$s['kolicina'] ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p><em>Nema stavki u porudžbini.</em></p>
        <?php endif; ?>

        <p><strong>Adresa:</strong> <?= htmlspecialchars($article['orders_address']) ?></p>
    </div>

    <hr>

    <?php if (!empty($_output['errors'])): ?>
        <div class="errors-holder">
            <errors>
                <h2>Greška</h2>
                <?= implode('<br>', $_output['errors']) ?>
            </errors>
        </div>
    <?php endif; ?>

    <!-- Forma za izmenu statusa -->
    <form method="POST" class="orders">
        <div class="order-container">
            <label for="orders_status"><strong>Status isporuke:</strong></label>
            <select name="orders_status" id="orders_status">
                <option value="0" <?= ($article['orders_status'] == 0 ? 'selected' : '') ?>>Nije isporučeno</option>
                <option value="1" <?= ($article['orders_status'] == 1 ? 'selected' : '') ?>>Isporučeno</option>
            </select>
        </div>

        <button type="submit" class="zavrsi-btn">Sačuvaj promene</button>
    </form>
</article>
