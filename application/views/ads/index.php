<!-- Include DataTables CSS and JS as before -->
<link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<!-- Include jQuery UI CSS for the datepicker -->
<script src="<?php echo base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?php echo base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<div class="content-wrapper">
    <section class="content">
        <!-- For Messages -->
        <?php $this->load->view('includes/_messages.php') ?>
        <div class="container-fluid">
          <div class="row mb-0 align-items-center">
            <div class="col-sm-6">
              <h5 class="pt-3 pb-3 text-dark mb-0"><?php echo $title ?></h5>
            </div><!-- /.col -->
        </div>
        </div>
        <?php /*
        <div class="card">
            <div class="card-header d-flex justify-content-between border-0">
                <div class="d-flex align-items-center">
                    <h3 class="card-title"><?php echo $title ?></h3>
                </div>
                <div class="page-menu-links">
                    <?php if($this->session->has_userdata('is_buyer')): ?>
                        <a href="<?php echo base_url('ads/add'); ?>" class="ml-3 link-text">Add New Ad</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>*/?>
    </section>

    <!-- Main content -->
    <section class="content mt10">
        <div class="card">
            <div class="card-body">
                <!-- Date and Keyword Filters -->
                <div class="date-filter" style="margin-bottom: 15px;">
                    <label>
                        From:
                        <input type="text" id="min_date" class="form-control datepicker" placeholder="YYYY-MM-DD"
                            style="width:150px;" autocomplete="off" />
                    </label>
                    <label>
                        To:
                        <input type="text" id="max_date" class="form-control datepicker" placeholder="YYYY-MM-DD"
                            style="width:150px;" autocomplete="off" />
                    </label>
                    <label>
                        Search:
                        <input type="text" id="custom_search" class="form-control" placeholder="Search..."
                            style="width:150px;" autocomplete="off" />
                    </label>
                    <button id="filterBtn" class="btn btn-primary">Filter</button>
                </div>

                <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Partner</th>
                            <th>Offer Name</th>
                            <th>Review Status</th>
                           <?php if($this->session->has_userdata('is_buyer')): ?>
                                <th>Status</th>
                            <?php endif; ?>
                            <th width="180"><?php echo trans('action') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>

<script>
    $(document).ready(function () {
        // Initialize jQuery UI datepicker on inputs with the class .datepicker
        $(".datepicker").datepicker({
            dateFormat: "yy-mm-dd"
        });

        // Initialize DataTable with server-side processing
        var table = $("#example1").DataTable({
            "processing": true,
            "serverSide": true,
            "searching": false, // Disable default search box
            "ajax": {
                "url": "<?php echo base_url('ads/list_data/' . $campaign_id) ?>",
                "type": "GET",
                "data": function (d) {
                    d.from_date = $("#min_date").val();
                    d.to_date = $("#max_date").val();
                    d.keyword = $("#custom_search").val();
                    d.<?php echo $this->security->get_csrf_token_name(); ?> = "<?php echo $this->security->get_csrf_hash(); ?>";
                }
            },
            "columns": [
                { "data": "ad_name" },
                { "data": "seller_name" },
                { "data": "offer_name" },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        var reviewStatus = (row.is_submit_for_review == 1)
                            ? '<span class="text-primary">Ready to Review</span>'
                            : '<span class="text-warning">Not Ready to Review</span>';
                        reviewStatus += '<br>(' + (row.auto_review == 1
                            ? '<span class="text-primary">Auto Approved</span>'
                            : (row.is_review == 1
                                ? '<span class="text-primary">Approved</span>'
                                : '<span class="text-danger">Not yet Approved</span>')) + ')';
                        return reviewStatus;
                    }
                },
               <?php if($this->session->has_userdata('is_buyer')): ?>
                 {
                        "data": "is_active",
                        "render": function (data, type, row) {
                            var checked = (data == 1) ? "checked" : "";
                            return '<input class="tgl tgl-ios tgl_checkbox" data-id="' + row.ad_id + '" id="cb_' + row.ad_id + '" type="checkbox" ' + checked + ' />' +
                                '<label class="tgl-btn" for="cb_' + row.ad_id + '"></label>';
                        },
                        "orderable": false
                    },
                <?php endif; ?>
             {
                    "data": "ad_id",
                    "render": function (data, type, row) {
                        var buttons = "";
                        <?php if($this->session->has_userdata('is_buyer')): ?>
                            buttons += '<a href="<?php echo base_url("ads/edit/") ?>' + data + '" class="btn btn-warning btn-xs mr5"><i class="fa fa-edit"></i></a>';
                            buttons += '<a href="<?php echo base_url("ads/delete/") ?>' + data + '" onclick="return confirm(\'Are you sure to delete?\')" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></a>';
                        <?php endif; ?>
                        buttons += '<a href="<?php echo base_url("ads/review/") ?>' + data + '" class="btn btn-info btn-xs mr5"><i class="fa fa-eye"></i></a>';
                        return buttons;
                    },
                    "orderable": false
                }
            ]
        });

        // Redraw table when clicking the Filter button
        $("#filterBtn").click(function () {
            table.draw();
        });

        // Status toggle event handler (uses Bootstrap Notify for feedback)
        $("body").on("change", ".tgl_checkbox", function () {
            $.post('<?php echo base_url("ads/change_status") ?>',
                {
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