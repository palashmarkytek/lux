<!-- DataTables -->
<link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <!-- For Messages -->
        <?php $this->load->view('includes/_messages.php') ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <h3 class="card-title">
                        <?php echo $title ?>
                    </h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content pt-0">
        <div class="card">
            <div class="card-body pt-0 mt-5">
                <!-- Load Tracking list (json request) -->
                <!-- Place this above your table in the view (e.g., index.php or list.php) -->
                <div class="date-filter" style="margin-bottom: 15px;">
                    <label>From:
                        <input type="text" id="min_date" class="form-control datepicker" placeholder="YYYY-MM-DD"
                            style="width:150px;" />
                    </label>
                    <label>To:
                        <input type="text" id="max_date" class="form-control datepicker" placeholder="YYYY-MM-DD"
                            style="width:150px;" />
                    </label>
                    <label>Search:
                        <input type="text" id="custom_search" class="form-control" placeholder="Search..."
                            style="width:150px;" />
                    </label>
                    <button id="filterBtn" class="btn btn-primary">Filter</button>
                </div>

                <!-- HTML Table Markup (e.g., in list.php) -->
                <div class="datalist">
                    <table id="example1" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Campaign ID</th>
                                <th>Type</th>
                                <th>UTM Campaign</th>
                                <th>UTM Source</th>
                                <th>S1</th>
                                <th>S2</th>
                                <th>IP</th>
                                <th>Added Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>

<!-- DataTables & jQuery Scripts -->
<script src="<?php echo base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    $(document).ready(function () {
        // Initialize datepickers
        $(".datepicker").datepicker({ dateFormat: 'yy-mm-dd' });

        // Initialize DataTable with server-side processing and disable default search
        var table = $('#example1').DataTable({
            processing: true,
            serverSide: true,
            searching: false, // Disable default search box
            ajax: {
                url: "<?php echo base_url('tracking/list_data') ?>",
                type: "POST",
                data: function (d) {
                    // Append extra parameters for date filtering and custom search
                    d.min_date = $('#min_date').val();
                    d.max_date = $('#max_date').val();
                    d.custom_search = $('#custom_search').val();
                    d.<?php echo $this->security->get_csrf_token_name(); ?> = '<?php echo $this->security->get_csrf_hash(); ?>';
                }
            },
            columns: [
                { data: "campaign_id" },
                { data: "type" },
                { data: "utm_campaign" },
                { data: "utm_source" },
                { data: "s1" },
                { data: "s2" },
                { data: "ip" },
                { data: "added_date" }
            ],
            order: [[7, "desc"]]
        });

        // Redraw table when the filter button is clicked
        $('#filterBtn').on('click', function () {
            table.draw();
        });

        // Redraw table on keyup in the custom search box for instant feedback
        $('#custom_search').on('keyup', function () {
            table.draw();
        });
    });
</script>
