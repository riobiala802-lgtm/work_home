<?php
session_start();
include './database/config.php';
include_once './Layouts/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';



if ($role === 'student') {
    $where = "WHERE user_id = $user_id";
} else {
    $where = "WHERE 1"; // show all records
}

/* ===========================
   OVERALL TOTALS
=========================== */

$query = "SELECT category, SUM(duration) as total
          FROM activities
          $where
          GROUP BY category";

$result = $conn->query($query);

$labels = [];
$data = [];

while ($row = $result->fetch_assoc()) {
    $labels[] = $row['category'];
    $data[] = $row['total'];
}

$hasData = count($labels) > 0;


/* ===========================
   DAILY TOTALS
=========================== */

$today = date('Y-m-d');

$query_daily = "SELECT category, SUM(duration) as total
                FROM activities
                $where
                AND DATE(activity_date) = '$today'
                GROUP BY category";

$result_daily = $conn->query($query_daily);

$daily_labels = [];
$daily_data = [];

while ($row = $result_daily->fetch_assoc()) {
    $daily_labels[] = $row['category'];
    $daily_data[] = $row['total'];
}

$hasDailyData = count($daily_labels) > 0;


/* ===========================
   WEEKLY TOTALS
=========================== */

$week_start = date('Y-m-d', strtotime('-6 days'));

$query_weekly = "SELECT category, SUM(duration) as total
                 FROM activities
                 $where
                 AND DATE(activity_date) BETWEEN '$week_start' AND '$today'
                 GROUP BY category";

$result_weekly = $conn->query($query_weekly);

$weekly_labels = [];
$weekly_data = [];

while ($row = $result_weekly->fetch_assoc()) {
    $weekly_labels[] = $row['category'];
    $weekly_data[] = $row['total'];
}

$hasWeeklyData = count($weekly_labels) > 0;
?>

<div id="content">

    <h2 class="text-center mb-4">
        📊 
        <?php
        if ($role == 'student') {
            echo "Student Dashboard";
        } elseif ($role == 'admin') {
            echo "Admin Dashboard";
        } else {
            echo "Super Admin Dashboard";
        }
        ?>
    </h2>

    <!-- Buttons -->
    <div class="d-flex justify-content-center mb-3">
        <button class="btn btn-outline-primary me-2" id="btnDaily">Daily</button>
        <button class="btn btn-outline-success me-2" id="btnWeekly">Weekly</button>
        <button class="btn btn-outline-dark" id="btnOverall">Overall</button>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5 class="text-center" id="pieTitle">Overall Pie Chart</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5 class="text-center" id="barTitle">Overall Bar Chart</h5>
                <canvas id="barChart"></canvas>
            </div>
        </div>
    </div>

    <div class="card p-3 mt-4 shadow-sm">
        <h5 class="text-center" id="lineTitle">Overall Line Chart</h5>
        <canvas id="lineChart"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

let pieChart = new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            data: <?php echo json_encode($data); ?>,
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545']
        }]
    }
});

let barChart = new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Total Hours',
            data: <?php echo json_encode($data); ?>,
            backgroundColor: '#0d6efd'
        }]
    }
});

let lineChart = new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Total Hours',
            data: <?php echo json_encode($data); ?>,
            borderColor: '#198754',
            fill: false,
            tension: 0.3
        }]
    }
});

const dailyLabels = <?php echo json_encode($daily_labels); ?>;
const dailyData = <?php echo json_encode($daily_data); ?>;
const weeklyLabels = <?php echo json_encode($weekly_labels); ?>;
const weeklyData = <?php echo json_encode($weekly_data); ?>;
const overallLabels = <?php echo json_encode($labels); ?>;
const overallData = <?php echo json_encode($data); ?>;

document.getElementById('btnDaily').addEventListener('click', () => {
    updateCharts(dailyLabels, dailyData, 'Daily');
});

document.getElementById('btnWeekly').addEventListener('click', () => {
    updateCharts(weeklyLabels, weeklyData, 'Weekly');
});

document.getElementById('btnOverall').addEventListener('click', () => {
    updateCharts(overallLabels, overallData, 'Overall');
});

function updateCharts(labels, data, type) {

    pieChart.data.labels = labels;
    pieChart.data.datasets[0].data = data;
    pieChart.update();
    document.getElementById('pieTitle').innerText = type + ' Pie Chart';

    barChart.data.labels = labels;
    barChart.data.datasets[0].data = data;
    barChart.update();
    document.getElementById('barTitle').innerText = type + ' Bar Chart';

    lineChart.data.labels = labels;
    lineChart.data.datasets[0].data = data;
    lineChart.update();
    document.getElementById('lineTitle').innerText = type + ' Line Chart';
}
</script>