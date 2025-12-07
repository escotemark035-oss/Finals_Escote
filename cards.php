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
<div class="h-25 w-50"><canvas id="count"></canvas></div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const canvas = document.getElementById('count');

  const labels = <?=json_encode($labels)?>;
  const values = <?=json_encode($values)?>;

  new Chart(canvas, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        label: labels,
        data: values,
        backgroundColor: ['pink', 'red', 'yellow', 'green', 'blue'],
        hoverOffset: 25
      }]
    }
  })
</script>