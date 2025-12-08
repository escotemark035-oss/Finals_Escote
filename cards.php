<?php


  $counts = [];

  $counts += countAttendance();
  $counts += countExam();
  $counts += countInquiry();
  $counts += countToday();
  $counts += countOthers();

  $labels = array_keys($counts);
  $values = array_values($counts);
  
  
?>
<div class=" w-75"><canvas id="count"></canvas></div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const canvas = document.getElementById('count');

  const labels = <?=json_encode($labels)?>;
  const values = <?=json_encode($values)?>;

  new Chart(canvas, {
    type: 'bar',          // change to bar chart
    data: {
      labels: labels,
      datasets: [{
        label: 'Counts',
        data: values,
        backgroundColor: ['pink', 'red', 'yellow', 'green', 'blue'],
      }]
    },
    options: {
      indexAxis: 'y',     // makes the bars horizontal
      responsive: true,
      plugins: {
        legend: {
          position: 'top',
        },
      }
    }
  })
</script>