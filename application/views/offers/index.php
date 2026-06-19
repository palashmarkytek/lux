<!-- DataTables CSS -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<!-- Include jQuery UI CSS for the datepicker -->
<script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <?php $this->load->view('includes/_messages.php') ?>
        <?php /*
        <div class="card">
            <div class="card-header d-flex justify-content-between border-0">
                <div class="d-flex align-items-center">
                    <h3 class="card-title"><?= $title ?></h3>
                </div>
                <div class="page-menu-links">
                    <a href="<?= base_url('offers/add'); ?>" class="link-text"><i class="fa fa-plus"></i> Add New Offer</a>
                </div>
            </div>
        </div>*/ ?>

        <div class="container-fluid">
          <div class="row mb-0 align-items-center">
            <div class="col-sm-6">
              <h5 class="pt-3 pb-3 text-dark mb-0"><?= $title ?></h5>
            </div><!-- /.col -->
        </div>
        </div>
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
                <!-- Load Offers list (via JSON request) -->
                <div class="data_container"></div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>

<script>
    $(document).ready(function(){
        // Initialize jQuery UI Datepicker on inputs with the "datepicker" class
        $(".datepicker").datepicker({
            dateFormat: 'yy-mm-dd'
        });

        // Load DataTable when the page loads
        load_records();

        // Re-load DataTable with filters when Filter button is clicked
        $("#filterBtn").on("click", function(){
            load_records();
        });
    });

    function initializeDataTable() {
        // Destroy any existing instance of DataTable
        if ($.fn.DataTable.isDataTable("#example1")) {
            $('#example1').DataTable().destroy();
        }

        $("#example1").DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?= base_url('offers/list_data') ?>",
                "type": "POST",
                "data": function (d) {
                    // Add CSRF token
                    d.<?= $this->security->get_csrf_token_name(); ?> = "<?= $this->security->get_csrf_hash(); ?>";
                    // Add filter parameters
                    d.min_date = $('#min_date').val();
                    d.max_date = $('#max_date').val();
                    d.custom_search = $('#custom_search').val();
                }
            },
            "columns": [
                { "data": "offer_name" },
                { "data": "buyer_name" },
                { "data": "impressions" },
                { "data": "clicks" },
                { "data": "ctr" },
                { "data": "rpc" },
                { "data": "revenue" },
                { "data": "added_date" },
                { "data": "is_active", "orderable": false, "searchable": false },
                { "data": "action", "orderable": false, "searchable": false }
            ]
        });
    }

    function load_records() {
        // Optionally show a loading image
        $('.data_container').html('<div class="text-center"><img src="<?= base_url('assets/dist/img/loading.png') ?>" alt="loading"/></div>');
        
        // Build the table structure and initialize DataTable
        $('.data_container').html(
            '<div class="table-responsive"><table id="example1" class="table table-bordered table-hover">' +
                '<thead>' +
                    '<tr>' +
                        '<th>Offer Name</th>' +
                        '<th>Partner Name</th>' +
                        '<th>Impressions</th>' +
                        '<th>Clicks</th>' +
                        '<th>CTR</th>' +
                        '<th>RPC</th>' +
                        '<th>Revenue</th>' +
                        '<th>Create Date</th>' +
                        '<th>Status</th>' +
                        '<th>Action</th>' +
                    '</tr>' +
                '</thead>' +
                '<tbody></tbody>' +
            '</table></diV>'
        );
        initializeDataTable();
    }

    // Change status handler remains unchanged
    $("body").on("change", ".tgl_checkbox", function () {
        $.post('<?= base_url("offers/change_status") ?>', {
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
                id: $(this).data('id'),
                status: $(this).is(':checked') ? 1 : 0
            },
            function (data) {
                $.notify("Status Changed Successfully", "success");
            }
        );
    });
</script>
