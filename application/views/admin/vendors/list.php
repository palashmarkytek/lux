<div class="datalist">
    <table id="example1" class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Address</th>
                <th width="100"><?php echo trans('status') ?></th>
                <th width="120"><?php echo trans('action') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($info) > 0) { ?>
                <?php foreach ($info as $row): ?>
                    <tr>
                        <td>
                            <?php echo $row['vendor_name'] ?>
                        </td>
                        <td>
                            <?php echo $row['address'] ?>
                        </td>
                        <td>
                            <input class='tgl tgl-ios tgl_checkbox' data-id="<?php echo $row['vendor_id'] ?>"
                                id='cb_<?php echo $row['vendor_id'] ?>' type='checkbox' <?php echo ($row['is_active'] == 1) ? "checked" : ""; ?> />
                            <label class='tgl-btn' for='cb_<?php echo $row['vendor_id'] ?>'></label>
                        </td>
                        <td>
                            <a href="<?php echo base_url("admin/vendors/edit/" . $row['vendor_id']); ?>"
                                class="btn btn-warning btn-xs mr5">
                                <i class="fa fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php } else { ?>
                <tr>
                    <td colspan="10" style="text-align:center;">
                        No record found.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>