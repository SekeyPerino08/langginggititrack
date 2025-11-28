<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flavor Haven | Analytics Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lora:wght@400;600&family=Montserrat:wght@300;500&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --gold: #D4A017;
            --dark-brown: #3C2F2F;
            --cream: #F8F1E9;
            --wood: #8B4513;
        }
        body {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1517248135467-2c7ed3da9ab6?ixlib=rb-4.0.3&auto=format&fit=crop&q=80') center/cover no-repeat fixed;
            color: #eee;
            font-family: 'Lora', serif;
            min-height: 100vh;
        }
        .navbar { background: rgba(60,47,47,0.95); backdrop-filter: blur(10px); }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 4.5rem;
            color: var(--gold);
            text-shadow: 3px 3px 10px rgba(0,0,0,0.8);
        }
        .section-card {
            background: rgba(248,241,233,0.95);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            margin-bottom: 2.5rem;
            color: #333;
        }
        .card-header {
            background: var(--dark-brown);
            color: var(--gold);
            padding: 1.5rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            text-align: center;
        }
        .badge-high { background: #c0392b; }
        .badge-med  { background: #e67e22; }
        .badge-low  { background: #27ae60; }
        footer { background: var(--dark-brown); color: #ccc; padding: 2rem 0; margin-top: 4rem; }
    </style>
</head>
<body>

<!-- Elegant Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand text-warning fw-bold fs-3" href="#">Flavor Haven</a>
        <span class="ms-auto text-white-50">Business Analytics Dashboard</span>
    </div>
</nav>

<!-- Hero Header -->
<div class="text-center py-5 mt-5">
    <h1 class="hero-title">Flavor Haven</h1>
    <p class="lead fs-3 text-warning">Data-Driven Dining Excellence</p>
</div>

<div class="container my-5">
    <?php include 'db_connect.php'; ?>

    <!-- 3 Beautiful Charts -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="section-card">
                <div class="card-header">Top Sellers</div>
                <div class="p-4"><canvas id="topChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="section-card">
                <div class="card-header">Revenue by Category</div>
                <div class="p-4"><canvas id="catChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="section-card">
                <div class="card-header">Daily Performance</div>
                <div class="p-4"><canvas id="dailyChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Forecast Table -->
    <div class="section-card">
        <div class="card-header">November 2025 Demand Forecast</div>
        <div class="table-responsive p-4">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr><th>Menu Item</th><th>Avg Daily</th><th>30-Day Forecast</th><th>Risk Level</th></tr>
                </thead>
                <tbody>
                <?php
                $q = $conn->query("SELECT menu_item, ROUND(SUM(quantity_sold)/4,1) AS daily, ROUND(SUM(quantity_sold)/4*30) AS forecast
                                   FROM sales GROUP BY menu_item ORDER BY forecast DESC");
                while($r = $q->fetch_assoc()){
                    $risk = $r['daily']>70 ? 'HIGH' : ($r['daily']>30 ? 'MEDIUM' : 'LOW');
                    $badge = $risk=='HIGH'?'badge-high':($risk=='MEDIUM'?'badge-med':'badge-low');
                    echo "<tr>
                        <td><strong>{$r['menu_item']}</strong></td>
                        <td>{$r['daily']}</td>
                        <td><strong>" . number_format($r['forecast']) . "</strong></td>
                        <td><span class='badge $badge text-white px-3 py-2'>$risk</span></td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Prescriptive Recommendations -->
    <div class="section-card">
        <div class="card-header text-warning">Chef's Recommendations This Week</div>
        <div class="row p-4">
            <?php
            $p = $conn->query("SELECT menu_item, ROUND(SUM(quantity_sold)/4,1) AS daily FROM sales GROUP BY menu_item ORDER BY daily DESC");
            $rank = 1;
            while($r = $p->fetch_assoc()){
                $item = $r['menu_item']; $d = $r['daily'];
                $order = ceil($d * 7 * 1.25);
                if($d > 90)      $msg = "Order <strong>$order portions NOW</strong> – sells out daily!";
                elseif($d > 60)  $msg = "Launch <strong>Combo Deal</strong> with this item";
                elseif($d > 30)  $msg = "Keep steady prep + upsell with dessert";
                else             $msg = "Run <strong>limited-time 20% off</strong> to clear stock";
            ?>
            <div class="col-md-6 mb-3">
                <div class="bg-white rounded-3 p-3 shadow-sm border-start border-warning border-5">
                    <h5 class="text-dark fw-bold">#<?= $rank++ ?> <?= $item ?></h5>
                    <p class="text-success fs-5 mb-1">7-Day Need: <strong><?= number_format($order) ?></strong></p>
                    <p class="text-muted"><?= $msg ?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Elegant Footer -->
<footer class="text-center">
    <div class="container">
        <p>&copy; 2025 Flavor Haven Restaurant • Data-Driven Decisions by Business Analytics Team</p>
    </div>
</footer>

<!-- Charts -->
<script>
<?php
// Top Sellers
$t = $conn->query("SELECT menu_item, SUM(quantity_sold) total FROM sales GROUP BY menu_item ORDER BY total DESC LIMIT 8");
$l1=[]; $d1=[];
while($r=$t->fetch_assoc()){ $l1[]=$r['menu_item']; $d1[]=$r['total']; }
?>
new Chart(document.getElementById('topChart'), {type:'doughnut',data:{labels:<?=json_encode($l1)?>,datasets:[{data:<?=json_encode($d1)?>,backgroundColor:['#8B4513','#D2691E','#A0522D','#CD853F','#F4A460','#DEB887','#D2B48C','#BC8F8F']}]},options:{plugins:{legend:{position:'bottom'}}}});

<?php
// Category Revenue
$c = $conn->query("SELECT category, SUM(total_sales) rev FROM sales GROUP BY category");
$lc=[]; $dc=[];
while($r=$c->fetch_assoc()){ $lc[]=$r['category']; $dc[]=round($r['rev'],2); }
?>
new Chart(document.getElementById('catChart'), {type:'pie',data:{labels:<?=json_encode($lc)?>,datasets:[{data:<?=json_encode($dc)?>,backgroundColor:['#8B4513','#D2691E','#A0522D','#CD853F']}]},options:{plugins:{legend:{position:'bottom'}}}});

<?php
// Daily Trend
$d = $conn->query("SELECT DATE_FORMAT(order_date,'%a %b %d') d, SUM(total_sales) s FROM sales GROUP BY order_date ORDER BY order_date");
$ld=[]; $dd=[];
while($r=$d->fetch_assoc()){ $ld[]=$r['d']; $dd[]=round($r['s'],2); }
?>
new Chart(document.getElementById('dailyChart'), {type:'line',data:{labels:<?=json_encode($ld)?>,datasets:[{label:'Revenue',data:<?=json_encode($dd)?>,borderColor:'#D4A017',backgroundColor:'rgba(212,160,23,0.2)',tension:0.4,fill:true}]},options:{plugins:{legend:{display:false}}}});
</script>
</body>
</html>