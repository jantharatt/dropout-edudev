<!-- jQuery -->
<script src="../assets/plugins/jquery/jquery.min.js"></script>

<!-- jQuery UI -->
<script src="../assets/plugins/jquery-ui/jquery-ui.min.js"></script>

<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>

<!-- Bootstrap 4 -->
<script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- ChartJS -->
<script src="../assets/plugins/chart.js/Chart.min.js"></script>

<!-- Sparkline -->
<script src="../assets/plugins/sparklines/sparkline.js"></script>

<!-- JQVMap -->
<script src="../assets/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>

<!-- jQuery Knob -->
<script src="../assets/plugins/jquery-knob/jquery.knob.min.js"></script>

<!-- Moment -->
<script src="../assets/plugins/moment/moment.min.js"></script>

<!-- Date Range Picker -->
<script src="../assets/plugins/daterangepicker/daterangepicker.js"></script>

<!-- Tempusdominus -->
<script src="../assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Summernote -->
<script src="../assets/plugins/summernote/summernote-bs4.min.js"></script>

<!-- overlayScrollbars -->
<script src="../assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- DataTables -->
<script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>

<!-- Export -->
<script src="../assets/plugins/jszip/jszip.min.js"></script>
<script src="../assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="../assets/plugins/pdfmake/vfs_fonts.js"></script>

<script src="../assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- bs-custom-file-input -->
<script src="../assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<!-- AdminLTE -->
<script src="../assets/dist/js/adminlte.min.js"></script>

<!-- Dashboard -->
<script src="../assets/dist/js/pages/dashboard.js"></script>

<!-- OPTIONAL demo -->
<!-- <script src="../assets/dist/js/demo.js"></script> -->

<script>
$(function () {

  // ===== ข้อมูลกราฟ =====
  const chartData = {
    labels: ['กศฐ.', 'สสอ.', 'สป.', 'กศน.', 'สช.'],
    datasets: [{
      data: [20, 15, 25, 35, 5],

      backgroundColor: [
        '#f56954', // แดง
        '#00a65a', // เขียว
        '#f39c12', // เหลือง
        '#00c0ef', // ฟ้า
        '#3c8dbc'  // น้ำเงิน
      ]
    }]
  };

  // ===== ตั้งค่า =====
  const chartOptions = {
    maintainAspectRatio: false,
    responsive: true,

    plugins: {
      legend: {
        position: 'top'
      }
    },

    cutout: '55%' // ความหนาโดนัท
  };

  // ===== Chart 1 =====
  new Chart($('#donutChart1'), {
    type: 'doughnut',
    data: chartData,
    options: chartOptions
  });

  // ===== Chart 2 =====
  new Chart($('#donutChart2'), {
    type: 'doughnut',
    data: chartData,
    options: chartOptions
  });

  // ===== Chart 3 =====
  new Chart($('#donutChart3'), {
    type: 'doughnut',
    data: {
      labels: ['ติดตามพบตัว'],
      datasets: [{
        data: [100],
        backgroundColor: ['#3c8dbc']
      }]
    },
    options: chartOptions
  });

  // ===== Chart 4 =====
  new Chart($('#donutChart4'), {
    type: 'doughnut',
    data: {
      labels: ['ไม่พบตัว'],
      datasets: [{
        data: [0.1],
        backgroundColor: ['#dc3545']
      }]
    },
    options: chartOptions
  });

});
</script>
</body>
</html>
