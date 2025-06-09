<div id="dashboard">
    <div class="card-container">
        <div class="stats-card" style="background: #ff69b4">
            <h5>Customers</h5>
            <h2><?php echo $total_customers; ?></h2>
        </div>
        <div class="stats-card" style="background: #ffa500">
            <h5>Products</h5>
            <h2><?php echo $total_products; ?></h2>
        </div>
        <div class="stats-card" style="background: #ff69b4">
            <h5>Orders</h5>
            <h2><?php echo $total_orders; ?></h2>
        </div>
        <div class="stats-card" style="background: #ffa500">
            <h5>Revenue</h5>
            <h2><?php echo $total_revenue ?: 0; ?> $</h2>
        </div>
    </div>
</div>
