<?php include 'includes/header.php'; ?>

<main>
  <h1>BI-Аналитика</h1>

  <?php
  $csvFile = 'data/bi-data.csv';
  $months = $calls = $satisfaction = [];

  if (file_exists($csvFile)) {
      echo "<table border='1' cellpadding='5'>";

      if (($handle = fopen($csvFile, "r")) !== FALSE) {
          $isHeader = true;
          while (($data = fgetcsv($handle, 1000, ",", "\"", "\\")) !== FALSE) {
              echo "<tr>";
              foreach ($data as $cell) {
                  echo "<td>" . htmlspecialchars($cell) . "</td>";
              }
              echo "</tr>";

              if (!$isHeader) {
                  $months[] = $data[0];
                  $calls[] = (int)$data[1];
                  $satisfaction[] = (int)$data[3];
              }
              $isHeader = false;
          }
          fclose($handle);
      }

      echo "</table>";
  } else {
      echo "<p>Файл BI-данных не найден.</p>";
  }
  ?>

  <canvas id="callsChart" width="600" height="300"></canvas>
  <canvas id="satisfactionChart" width="600" height="300"></canvas>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = <?= json_encode($months) ?>;
const calls = <?= json_encode($calls) ?>;
const satisfaction = <?= json_encode($satisfaction) ?>;

new Chart(document.getElementById('callsChart'), {
  type: 'bar',
  data: {
    labels: months,
    datasets: [{
      label: 'Количество обращений',
      data: calls,
      backgroundColor: 'rgba(54, 162, 235, 0.7)'
    }]
  }
});

new Chart(document.getElementById('satisfactionChart'), {
  type: 'line',
  data: {
    labels: months,
    datasets: [{
      label: 'Удовлетворённость клиентов (%)',
      data: satisfaction,
      fill: false,
      borderColor: 'rgba(75, 192, 192, 1)',
      tension: 0.2
    }]
  }
});
</script>

<?php include 'includes/footer.php'; ?>


