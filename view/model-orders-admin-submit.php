<article>

<?php
// Parsiraj postojeću porudžbinu ako postoji
$stavke_postojece = [];
if (!empty($article['orders_order'])) {
    $stavke_postojece = json_decode($article['orders_order'], true);
    if (!is_array($stavke_postojece)) $stavke_postojece = [];
}
?>

<form method="POST" id="narudzbinaForma" class="orders">

    <!-- Ovdje se pojavljuju dodate narudžbine -->
    <div id="narudzbe-holder">
      <h3>Vaše narudžbine:</h3>
      <div id="listaNarudzbi">
      <h2>Ukupno: <span id="ukupno">0 KM</span></h2>

        
      </div>
    </div>

    <!-- Jedan red za unos hrane i količine -->
    <div class="order-container">
        <select id="hrana">
    <?php foreach ($food_index as $fi): ?>
        <option 
            value="<?= htmlspecialchars($fi['food_title']) ?>"
            data-price="<?= $fi['food_price'] ?>"
        >
            <?= htmlspecialchars($fi['food_title']) ?> - <?= $fi['food_price'] ?> KM
        </option>
    <?php endforeach; ?>
</select>

        
        <input type="number" id="kolicina" placeholder="Količina" min="1" value="1">
        
        <button type="button" id="dodajBtn">Dodaj</button>
    </div>

    <!-- Unos adrese -->
    <div class="order-container">
        <input type="text" id="orders_address" name="orders_address" placeholder="Unesite adresu dostave" 
               value="<?= htmlspecialchars($article['orders_address'] ?? '') ?>" required>
    </div>

    <!-- Dugme za slanje u bazu -->
    <button class="zavrsi-btn">Završi narudžbu</button>
</form>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const lista = document.getElementById('listaNarudzbi');
    const forma = document.getElementById('narudzbinaForma');

    // ================= TOTAL CALC =================
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.narudzba-item').forEach(item => {
            const select = item.querySelector('.hrana-select');
            const qty = parseInt(item.querySelector('.kolicina-input').value);
            const price = parseFloat(select.selectedOptions[0].dataset.price);
            total += price * qty;
        });

        document.getElementById('ukupno').innerText = total.toFixed(2) + " KM";
    }

    // ================= SAVE STORAGE =================
    function saveNarudzbe() {
        const items = [];
        document.querySelectorAll('.narudzba-item').forEach(item => {
            items.push({
                hrana: item.querySelector('.hrana-select').value,
                kolicina: item.querySelector('.kolicina-input').value
            });
        });
        localStorage.setItem('narudzbe', JSON.stringify(items));
    }

    function saveAddress() {
        const addr = document.getElementById('orders_address').value;
        localStorage.setItem('orders_address', addr);
    }


    // ================= LOAD STORAGE =================
    function loadNarudzbe() {
        const saved = JSON.parse(localStorage.getItem('narudzbe') || "[]");
        saved.forEach(s => addStavka(s.hrana, s.kolicina));
    }

    function loadAddress() {
    const addr = localStorage.getItem('orders_address');
        if (addr) {
            document.getElementById('orders_address').value = addr;
        }
    }

    document.getElementById('orders_address').addEventListener('input', saveAddress);


    // ================= ADD ITEM =================
    function addStavka(hrana, kolicina) {
        let price = 0;
        document.querySelectorAll('#hrana option').forEach(opt => {
            if (opt.value === hrana) {
                price = parseFloat(opt.dataset.price);
            }
        });

        const item = document.createElement('div');
        item.className = 'narudzba-item order-container order-container-2';

        item.innerHTML = `
            <select class="hrana-select">
                <?php foreach ($food_index as $fi): ?>
                    <option value="<?= htmlspecialchars($fi['food_title']) ?>" data-price="<?= $fi['food_price'] ?>">
                        <?= htmlspecialchars($fi['food_title']) ?> - <?= $fi['food_price'] ?> KM
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="number" class="kolicina-input" min="1" value="${kolicina}">
            <span class="cijena">0 KM</span>

            <button type="button" class="removeBtn">Ukloni</button>

            <input type="hidden" name="hrana[]" value="${hrana}">
            <input type="hidden" name="kolicina[]" value="${kolicina}">
            <input type="hidden" name="cijena[]" value="${price}">
        `;

        item.querySelector('.hrana-select').value = hrana;

        function updatePrice() {
            const select = item.querySelector('.hrana-select');
            const qty = parseInt(item.querySelector('.kolicina-input').value);
            const p = parseFloat(select.selectedOptions[0].dataset.price);
            const total = p * qty;

            item.querySelector('.cijena').innerText = total.toFixed(2) + " KM";
            item.querySelector('input[name="cijena[]"]').value = p;

            calculateTotal();
            saveNarudzbe();
        }

        item.querySelector('.removeBtn').addEventListener('click', function() {
            item.remove();
            calculateTotal();
            saveNarudzbe();
        });

        item.querySelector('.hrana-select').addEventListener('change', updatePrice);
        item.querySelector('.kolicina-input').addEventListener('input', updatePrice);

        lista.appendChild(item);
        updatePrice();
    }

    // ================= PHP EXISTING ITEMS =================
    <?php foreach ($stavke_postojece as $stavka): ?>
        addStavka("<?= htmlspecialchars($stavka['hrana']) ?>", <?= (int)$stavka['kolicina'] ?>);
    <?php endforeach; ?>

    // ================= LOAD LOCAL STORAGE =================
    loadNarudzbe();
    loadAddress();

    // ================= ADD BUTTON =================
    document.getElementById('dodajBtn').addEventListener('click', function() {
        const hrana = document.getElementById('hrana').value;
        const kolicina = parseInt(document.getElementById('kolicina').value, 10);
        if (!kolicina || kolicina <= 0) return alert("Unesi količinu!");

        addStavka(hrana, kolicina);
        document.getElementById('kolicina').value = 1;
    });

    // ================= CLEAR STORAGE ON SUBMIT =================
    forma.addEventListener('submit', function() {
    localStorage.removeItem('narudzbe');
    localStorage.removeItem('orders_address');
});

});
</script>



