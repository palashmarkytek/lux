<script src="<?php echo base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>
<link rel="stylesheet" href="//cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-breadcrumb">
    <div class="container-fluid">
      <div class="row mb-0 align-items-center">
        <div class="col-sm-6 col-5">
          <h5 class="m-0 text-dark"><?= trans('dashboard') ?></h5>
        </div><!-- /.col -->
        <div class="col-sm-6 col-7">
          <ol class="breadcrumb float-sm-right mb-0">
            <li class="breadcrumb-item"><a href="#"><?= trans('home') ?></a></li>
            <li class="breadcrumb-item active"><?= trans('dashboard') ?></li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 text-center">
          <h4>Welcome to <?= $this->general_settings['application_name'] ?>!</h4>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6">

          <!-- LINE CHART -->
          <div class="card card-info">
            <div class="card-header">
              <h3 class="card-title">&nbsp;&nbsp;Impressions & Clicks by Month</h3>
            </div>
            <div class="card-body">
              <div class="chart">
                <canvas id="lineChart" style="height:250px"></canvas>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col (LEFT) -->
        <div class="col-md-6">

          <!-- BAR CHART -->
          <div class="card card-info">
            <div class="card-header">
              <h3 class="card-title">&nbsp;&nbsp;Impressions & Revenue, Last 10 Days</h3>
            </div>
            <div class="card-body">
              <div class="chart">
                <canvas id="barChart" style="height:230px"></canvas>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

        </div>
        <!-- /.col (RIGHT) -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->

  <?php if ($this->session->has_userdata('is_seller')) { ?>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <!-- CAMPAIGN WISE DETAILS -->
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">&nbsp;&nbsp; Campaign Wise Details</h3>
              </div>
              <div class="card-body">
                <div class="card-body pt-0">
                  <div class="table-responsive">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Partner</th>
                        <th>Offer</th>
                        <th>Daily Budget</th>
                        <th>Type</th>
                        <th>Bid</th>
                        <th>Clicks</th>
                        <th>Impressions</th>
                        <th>CTR</th>
                        <th>CPC</th>
                        <th>Cost</th>
                        <th>Conversions</th>
                        <th>CVR</th>
                        <th>ROAS</th>
                        <th>Revenue</th>
                        <th>Status</th>
                        <th><?= trans('action') ?></th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Data will be loaded by DataTables via Ajax -->
                    </tbody>
                  </table>
                </div>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <script>
      $(document).ready(function () {
        var table = $("#example1").DataTable({
          "processing": true,
          "serverSide": true,
          "searching": false,
          "responsive": true, // Disable default search box
          "ajax": {
            "url": "<?= base_url('campaigns/list_data_json'); ?>",
            "type": "POST",
            "data": function (d) {
              d.keyword = $("input[name='keyword']").val();
              d.<?php echo $this->security->get_csrf_token_name(); ?> = "<?php echo $this->security->get_csrf_hash(); ?>";
            }
          },
          "columnDefs": [
            { "orderable": false, "targets": [0, 14, 15] }
          ]
        });

        $("input[name='keyword']").on("keyup", function () {
          table.draw();
        });

        $("body").on("change", ".tgl_checkbox", function () {
          $.post('<?= base_url("campaigns/change_status") ?>', {
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>',
            id: $(this).data('id'),
            status: $(this).is(':checked') ? 1 : 0
          },
          function (data) {
            $.notify("Status Changed Successfully", "success");
          });
        });
      });
    </script>

  <?php } ?>

  <?php if ($this->session->has_userdata('is_buyer')) { ?>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <!-- OFFER WISE DETAILS -->
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">&nbsp;&nbsp; Offer Wise Details</h3>
              </div>
              <div class="card-body">
                <div class="data_container"></div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    <script>
      function initializeDataTable() {
        if ($.fn.DataTable.isDataTable("#example1")) {
          $('#example1').DataTable().destroy();
        }
        $("#example1").DataTable({
          "processing": true,
          "serverSide": true,
          "searching": false, // Disable default search box
          "ajax": {
            "url": "<?php echo base_url('offers/list_data') ?>",
            "type": "POST",
            "data": function (d) {
              d.<?php echo $this->security->get_csrf_token_name(); ?> = "<?php echo $this->security->get_csrf_hash(); ?>";
            }
          },
          "columns": [
            { "data": "offer_name" },
            { "data": "buyer_name" },
            { "data": "impressions" },
            { "data": "clicks" },
            { "data": "ctr" },
            { "data": "rpc" },
            { "data": "revenue" }
          ]
        });
      }

      load_records();

      function load_records() {
        $('.data_container').html('<div class="text-center"><img src="<?php echo base_url('assets/dist/img') ?>/loading.png"/></div>');
        $('.data_container').html('<table id="example1" class="table table-bordered table-hover">' +
          '<thead>' +
          '<tr>' +
          '<th>Offer Name</th>' +
          '<th>Partner Name</th>' +
          '<th>Impressions</th>' +
          '<th>Clicks</th>' +
          '<th>CTR</th>' +
          '<th>RPC</th>' +
          '<th>Revenue</th>' +
          '</tr>' +
          '</thead>' +
          '<tbody></tbody>' +
          '</table>');
        initializeDataTable();
      }
    </script>
  <?php } ?>

</div>
<!-- /.content-wrapper -->

<!-- ChartJS 1.0.1 -->
<script src="<?= base_url() ?>assets/plugins/chartjs-old/Chart.min.js"></script>

<!-- Page Script -->
<script>
  $(function () {
    /* ChartJS
     * ------- 
     * Creating charts using ChartJS
     */

    //------------- 
    //- LINE CHART -
    //-------------
    var areaChartData = {
      labels: [<?= $graphData['month_name'] ?>],
      datasets: [
        {
          label: 'Impressions',
          fillColor: 'rgba(210, 214, 222, 1)',
          strokeColor: 'rgba(210, 214, 222, 1)',
          pointColor: 'rgba(210, 214, 222, 1)',
          pointStrokeColor: '#c1c7d1',
          pointHighlightFill: '#fff',
          pointHighlightStroke: 'rgba(220,220,220,1)',
          data: [<?= $graphData['impressions'] ?>]
        },
        {
          label: 'Clicks',
          fillColor: 'rgba(60,141,188,0.9)',
          strokeColor: 'rgba(60,141,188,0.8)',
          pointColor: '#3b8bba',
          pointStrokeColor: 'rgba(60,141,188,1)',
          pointHighlightFill: '#fff',
          pointHighlightStroke: 'rgba(60,141,188,1)',
          data: [<?= $graphData['clicks'] ?>]
        }
      ]
    };

    var areaChartOptions = {
      showScale: true,
      scaleShowGridLines: false,
      scaleGridLineColor: 'rgba(0,0,0,.05)',
      scaleGridLineWidth: 1,
      scaleShowHorizontalLines: true,
      scaleShowVerticalLines: true,
      bezierCurve: true,
      bezierCurveTension: 0.3,
      pointDot: false,
      pointDotRadius: 4,
      pointDotStrokeWidth: 1,
      pointHitDetectionRadius: 20,
      datasetStroke: true,
      datasetStrokeWidth: 2,
      datasetFill: true,
      legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%>' +
                      '<li><span style="background-color:<%=datasets[i].lineColor%>"></span>' +
                      '<%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      maintainAspectRatio: true,
      responsive: true
    };

    var lineChartCanvas = $('#lineChart').get(0).getContext('2d');
    var lineChart = new Chart(lineChartCanvas);
    var lineChartOptions = areaChartOptions;
    lineChartOptions.datasetFill = false;
    lineChart.Line(areaChartData, lineChartOptions);

    //------------- 
    //- BAR CHART -
    //-------------
    var barChartData = {
      labels: [<?= $graphData['date'] ?>],
      datasets: [
        {
          label: 'Impressions',
          fillColor: 'rgba(210, 214, 222, 1)',
          strokeColor: 'rgba(210, 214, 222, 1)',
          pointColor: 'rgba(210, 214, 222, 1)',
          pointStrokeColor: '#c1c7d1',
          pointHighlightFill: '#fff',
          pointHighlightStroke: 'rgba(220,220,220,1)',
          data: [<?= $graphData['day_impressions'] ?>]
        },
        {
          label: 'Revenue',
          fillColor: 'rgba(60,141,188,0.9)',
          strokeColor: 'rgba(60,141,188,0.8)',
          pointColor: '#3b8bba',
          pointStrokeColor: 'rgba(60,141,188,1)',
          pointHighlightFill: '#fff',
          pointHighlightStroke: 'rgba(60,141,188,1)',
          data: [<?= $graphData['revenue'] ?>]
        }
      ]
    };

    var barChartCanvas = $('#barChart').get(0).getContext('2d');
    var barChart = new Chart(barChartCanvas);

    // Modify second dataset colors for the bar chart
    barChartData.datasets[1].fillColor = '#00a65a';
    barChartData.datasets[1].strokeColor = '#00a65a';
    barChartData.datasets[1].pointColor = '#00a65a';

    var barChartOptions = {
      scaleBeginAtZero: true,
      scaleShowGridLines: true,
      scaleGridLineColor: 'rgba(0,0,0,.05)',
      scaleGridLineWidth: 1,
      scaleShowHorizontalLines: true,
      scaleShowVerticalLines: true,
      barShowStroke: true,
      barStrokeWidth: 2,
      barValueSpacing: 5,
      barDatasetSpacing: 1,
      legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%>' +
                      '<li><span style="background-color:<%=datasets[i].fillColor%>"></span>' +
                      '<%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      responsive: true,
      maintainAspectRatio: true
    };

    barChartOptions.datasetFill = false;
    barChart.Bar(barChartData, barChartOptions);
  });
</script>
