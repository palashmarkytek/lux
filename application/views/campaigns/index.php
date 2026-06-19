<!-- index.php -->

<!-- Include DataTables CSS and JS as before -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<!-- Include jQuery UI CSS for the datepicker -->
<script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<div class="content-wrapper">
    <section class="content">

        <div class="container-fluid">
          <div class="row mb-0 align-items-center">
              <div class="col-sm-6">
                <h5 class="pt-3 pb-3 text-dark mb-0"><?= $title ?></h5>
              </div>
          </div>
        </div>

        <?php $this->load->view('includes/_messages.php') ?>
        <!-- <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <h3 class="card-title"><?= $title ?></h3>
                </div>
                <div class="page-menu-links">
                    <a href="<?= base_url('campaigns/add'); ?>" class="link-text">Make A Campaign</a>
                </div>
            </div>
        </div> -->
    </section>

    <!-- Main content -->
    <section class="content pt-0">
        <div class="card">
            <div class="card-body">
                <div class="date-filter" style="margin-bottom: 15px;">
                    <label>
                        From:
                        <input type="text" id="min_date" class="form-control datepicker" placeholder="YYYY-MM-DD" style="width:150px;" autocomplete="off" />
                    </label>
                    <label>
                        To:
                        <input type="text" id="max_date" class="form-control datepicker" placeholder="YYYY-MM-DD" style="width:150px;" autocomplete="off" />
                    </label>
                    <label>
                        Search:
                        <input type="text" id="custom_search" class="form-control" placeholder="Search..." style="width:150px;" autocomplete="off" />
                    </label>
                    <button id="filterBtn" class="btn btn-primary">Filter</button>
                </div>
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
                            <th>CPL</th>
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
    </section>
</div>

<script>
    $(document).ready(function () {
        // Initialize datepickers
        $(".datepicker").datepicker({
            dateFormat: "yy-mm-dd"
        });

        // Initialize DataTable with server-side processing
        var table = $("#example1").DataTable({
            "processing": true,
            "serverSide": true,
            "searching": false, // Disable default search box
            "ajax": {
                "url": "<?= base_url('campaigns/list_data_json'); ?>",
                "type": "POST",
                "data": function (d) {
                    d.from_date = $("#min_date").val();
                    d.to_date = $("#max_date").val();
                    d.keyword = $("#custom_search").val();
                    d.<?= $this->security->get_csrf_token_name(); ?> = "<?= $this->security->get_csrf_hash(); ?>";
                }
            },
            "columnDefs": [
                { "orderable": false, "targets": [0, 14, 15] } // Adjust indices as needed
            ]
        });

        // Redraw table when the filter button is clicked
        $("#filterBtn").on("click", function () {
            table.draw();
        });

        // Optionally, redraw table when Enter is pressed in the search field
        $("#custom_search").on("keyup", function (e) {
            if(e.keyCode === 13) {
                table.draw();
            }
        });

        // Handle status toggle change event
        $("body").on("change", ".tgl_checkbox", function () {
            $.post('<?= base_url("campaigns/change_status") ?>', {
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
                id: $(this).data('id'),
                status: $(this).is(':checked') ? 1 : 0
            },
            function (data) {
                $.notify("Status Changed Successfully", "success");
            });
        });
    });
</script>
