<?php
include("includes/header.php");
include("../Config/config.php"); // Include your database connection file

// Fetch Total Customers
$query_customers = "SELECT COUNT(*) as total_customers FROM register_view";
$result_customers = $mysqli->query($query_customers);
if ($result_customers) {
    $total_customers = $result_customers->fetch_assoc()['total_customers'] ?? 0;
} else {
    $total_customers = 0; // Default value in case of an error
}

// Fetch Total Products
$query_products = "SELECT COUNT(*) as total_products FROM product_view";
$result_products = $mysqli->query($query_products);
if ($result_products) {
    $total_products = $result_products->fetch_assoc()['total_products'] ?? 0;
} else {
    $total_products = 0; // Default value in case of an error
}

// Fetch Total Orders
$query_orders = "SELECT COUNT(*) as total_orders FROM order_items_view"; // Assuming you have an 'orders' table
$result_orders = $mysqli->query($query_orders);
if ($result_orders) {
    $total_orders = $result_orders->fetch_assoc()['total_orders'] ?? 0;
} else {
    $total_orders = 0; // Default value in case of an error
}

// Fetch Total Sales
$query_sales = "SELECT SUM(total_amount) as total_sales FROM orders WHERE status = 'Completed'"; // Summing total_amount for completed orders
$result_sales = $mysqli->query($query_sales);
if ($result_sales) {
    $total_sales = $result_sales->fetch_assoc()['total_sales'] ?? 0;
} else {
    $total_sales = 0; // Default value in case of an error
}

// Fetch Sales Data Over Time (e.g., monthly sales)
$query_sales_time = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as sales
                     FROM orders 
                     WHERE status = 'Completed' 
                     GROUP BY month 
                     ORDER BY month ASC";
$result_sales_time = $mysqli->query($query_sales_time);

$months = [];
$sales_data = [];

while ($row = $result_sales_time->fetch_assoc()) {
    $months[] = $row['month'];
    $sales_data[] = (float)$row['sales'];
}

// Fetch Popular Product Categories (based on the number of products per category)
$query_category_popularity = "SELECT ProductCategory, COUNT(*) as category_count
                               FROM product
                               GROUP BY ProductCategory
                               ORDER BY category_count DESC";
$result_category_popularity = $mysqli->query($query_category_popularity);

$categories = [];
$category_counts = [];

while ($row = $result_category_popularity->fetch_assoc()) {
    $categories[] = $row['ProductCategory']; // Make sure 'ProductCategory' is the correct column name
    $category_counts[] = (int)$row['category_count'];
}

?>

<div class="row">
    <!-- Total Information Cards -->
    <div class="col-md-3 mb-4">
        <div class="card card-body p-3">
            <div class="row">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Customers</p>
                <h5 class="font-weight-bolder mb-0"><?php echo $total_customers; ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-body p-3">
            <div class="row">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Stocks</p>
                <h5 class="font-weight-bolder mb-0"><?php echo $total_products; ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-body p-3">
            <div class="row">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Order</p>
                <h5 class="font-weight-bolder mb-0"><?php echo $total_orders; ?></h5>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-body p-3">
            <div class="row">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Sales</p>
                <h5 class="font-weight-bolder mb-0"><?php echo number_format($total_sales, 2); ?></h5>
            </div>
        </div>
    </div>
</div>

<!-- Sales Over Time (Bar Graph) -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-body p-3">
            <h5 class="font-weight-bolder mb-4">Sales Over Time (Bar Graph)</h5>
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</div>

<!-- Product Category Popularity Pie Chart and Sales Table -->
<div class="row">
    <!-- Pie Chart (Smaller size) -->
    <div class="col-md-6 mb-4">
        <div class="card card-body p-3">
            <h5 class="font-weight-bolder mb-4">Popular Product Categories</h5>
            <canvas id="categoryChart" width="300" height="300"></canvas>
        </div>
    </div>

    <!-- Sales Table (for Product Categories) -->
    <div class="col-md-6 mb-4">
        <div class="card card-body p-3">
            <h5 class="font-weight-bolder mb-4">Product Category Sales</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Number of Products</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $index => $category) { ?>
                        <tr>
                            <td><?php echo $category; ?></td>
                            <td><?php echo $category_counts[$index]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delivery Schedule Table Option -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-body p-3">
            <h5 class="font-weight-bolder mb-4">Delivery Schedule</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Delivery Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Monday to Friday</td>
                        <td>9 AM - 5 PM</td>
                    </tr>
                    <tr>
                        <td>Saturday</td>
                        <td>9 AM - 1 PM</td>
                    </tr>
                    <tr>
                        <td>Sunday</td>
                        <td>Closed</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delivery Schedule Calendar Option (FullCalendar) -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-body p-3">
            <h5 class="font-weight-bolder mb-4">Delivery Schedule Calendar</h5>
            <div id="deliveryCalendar"></div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- FullCalendar JS and CSS (Version 5) -->
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@5.5.1/main.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@5.5.1/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@5.5.1/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.5.1/main.min.js"></script>

<script>
    // Log the data to check if it's correct
    console.log('Months:', <?php echo json_encode($months); ?>);
    console.log('Sales Data:', <?php echo json_encode($sales_data); ?>);

    var months = <?php echo json_encode($months); ?>;
    var salesData = <?php echo json_encode($sales_data); ?>;

    var ctx = document.getElementById('salesChart').getContext('2d');
    var salesChart = new Chart(ctx, {
        type: 'line', // Change to 'line' for line graph
        data: {
            labels: months,
            datasets: [{
                label: 'Total Sales',
                data: salesData,
                backgroundColor: 'rgba(75, 192, 192, 0.2)', // Light background color for the line
                borderColor: 'rgba(75, 192, 192, 1)', // Line color
                borderWidth: 2, // Line width
                fill: true, // Optional: fill under the line
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Sales (in PHP)'
                    },
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart for Popular Product Categories
    var categoryCtx = document.getElementById('categoryChart').getContext('2d');
    var categoryChart = new Chart(categoryCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($categories); ?>,
            datasets: [{
                data: <?php echo json_encode($category_counts); ?>,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#F39C12'],
            }]
        }
    });

    // FullCalendar for Delivery Schedule
    var calendarEl = document.getElementById('deliveryCalendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: [
            { title: 'Delivery on Weekdays', start: '2024-12-01', end: '2024-12-05' },
            { title: 'Delivery on Saturday', start: '2024-12-06', end: '2024-12-06' },
            { title: 'No Delivery on Sunday', start: '2024-12-07', end: '2024-12-07' }
        ]
    });
    calendar.render();
</script>

</body>
</html>
