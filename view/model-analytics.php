<article class="analytics">
<div class="container">


<h3>Ukupan prihod: <?= number_format($_output['total_revenue'], 2) ?> KM</h3>

<div class="analytics-filter">
    Od:
    <input type="date" id="dateFrom" value="2025-01-01">

    Do:
    <input type="date" id="dateTo" value="2025-12-31">

    Grupisanje:
    <select id="groupBy">
        <option value="month">Mjesečno</option>
        <option value="quarter">Kvartalno</option>
        <option value="year">Godišnje</option>
    </select>

    <button onclick="updateCharts()">Prikaži</button>
</div>

<!-- ================= FILTER ================= -->
<div class="row">
<div class="col-lg-8 col-sm-12">

<!-- ================= BAR CHART ================= -->
<h2>Prihod</h2>
<canvas id="revenueChart"></canvas>
</div>

<div class="col-lg-4 col-sm-12">
    <h2>Najprodavanija hrana</h2>
    <canvas id="foodChart"></canvas>
</div>
</div>
<!-- ================= FOOD TABLE FULL WIDTH ================= -->
<div style="margin-top: 20px;">

    <button type="button" id="toggleFoodTableBtn" onclick="toggleFoodTable()">
        Prikaži tabelu svih proizvoda
    </button>

    <div class="foodTableHolder">
    <div id="foodTableWrapper" style="display: none;">
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Hrana</th>
                    <th>Prodano komada</th>
                </tr>
            </thead>
            <tbody id="foodTableBody"></tbody>
        </table>
    </div>
    </div>

</div>
</div>

</article>




<!-- ================= CHART JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const monthlyRevenue = <?= json_encode($_output['monthly_revenue']) ?>;
const topFood = <?= json_encode($_output['top_food']) ?>;

let revenueChart = null;
let foodChart = null;


/* ================= FILTER BY DATE ================= */
function filterByDate(data) {

    const from = document.getElementById('dateFrom').value;
    const to   = document.getElementById('dateTo').value;

    if (!from && !to) return data;

    const filtered = {};

    for (const key in data) {

        const date = key + "-01";

        if (from && date < from) continue;
        if (to && date > to) continue;

        filtered[key] = data[key];
    }

    return filtered;
}


/* ================= GROUP DATA ================= */
function groupData(data, mode) {

    const grouped = {};

    for (const key in data) {

        const [year, month] = key.split('-');

        let newKey = key;

        if (mode === 'year') {
            newKey = year;
        }

        if (mode === 'quarter') {
            const q = Math.ceil(month / 3);
            newKey = year + '-Q' + q;
        }

        if (!grouped[newKey])
            grouped[newKey] = 0;

        grouped[newKey] += parseFloat(data[key]);
    }

    return grouped;
}


/* ================= BAR CHART ================= */
function renderRevenueChart(data) {

    const labels = Object.keys(data);
    const values = Object.values(data);

    if (revenueChart)
        revenueChart.destroy();

    const ctx = document.getElementById('revenueChart');

    revenueChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Prihod (KM)',
                data: values,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}


/* ================= PIE CHART ================= */
/* ================= PIE CHART ================= */
function renderFoodChart() {

    if (foodChart)
        foodChart.destroy();

    const ctx = document.getElementById('foodChart');

    // uzmi samo top 5
    const top5Entries = Object.entries(topFood).slice(0, 5);

    const labels = top5Entries.map(item => item[0]);
    const values = top5Entries.map(item => item[1]);

    foodChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: values
            }]
        },
        options: {
            responsive: true
        }
    });
}


/* ================= UPDATE ================= */
function updateCharts() {

    let data = filterByDate(monthlyRevenue);

    const mode = document.getElementById('groupBy').value;

    data = groupData(data, mode);

    renderRevenueChart(data);
}


/* ================= INIT ================= */
document.addEventListener('DOMContentLoaded', function () {
    updateCharts();
    renderFoodChart();
});

/* ================= FOOD TABLE ================= */
function renderFoodTable() {

    const tbody = document.getElementById('foodTableBody');
    tbody.innerHTML = '';

    for (const food in topFood) {
        const tr = document.createElement('tr');

        const tdFood = document.createElement('td');
        tdFood.textContent = food;

        const tdQty = document.createElement('td');
        tdQty.textContent = topFood[food];

        tr.appendChild(tdFood);
        tr.appendChild(tdQty);

        tbody.appendChild(tr);
    }
}


/* ================= TOGGLE FOOD TABLE ================= */
function toggleFoodTable() {

    const wrapper = document.getElementById('foodTableWrapper');
    const button = document.getElementById('toggleFoodTableBtn');

    if (wrapper.style.display === 'none' || wrapper.style.display === '') {
        renderFoodTable();
        wrapper.style.display = 'flex';
        button.textContent = 'Sakrij tabelu';
    } else {
        wrapper.style.display = 'none';
        button.textContent = 'Prikaži tabelu svih proizvoda';
    }
}

</script>