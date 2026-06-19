<div class="datalist">
    <table id="example1" class="table table-bordered table-hover">
        <thead>
            <tr>
                <th width="50">User Id</th>
                <th><?=trans('user')?></th>
                <th><?=trans('email')?></th>
                <th width="100"><?=trans('status')?></th>
                <th width="120"><?=trans('action')?></th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($info) > 0) { ?>
            <?php foreach ($info as $row): ?>
                <tr>
                    <td>
                        <?=$row['display_id']?>
                    </td>
                    <td>
                        <div class="m0 mb5"><?=$row['firstname']?>     <?=$row['lastname']?></div>
                        <small class="text-muted"><?=$row['admin_role_title']?></small>
                    </td>
                    <td>
                        <?=$row['email']?>
                    </td>
                    <td>
                        <?php if (!in_array($row['admin_id'], array(1))): ?>
                            <input class='tgl tgl-ios tgl_checkbox' data-id="<?=$row['admin_id']?>"
                                id='cb_<?=$row['admin_id']?>' type='checkbox' <?php echo ($row['is_active'] == 1) ? "checked" : ""; ?> />
                            <label class='tgl-btn' for='cb_<?=$row['admin_id']?>'></label>
                        <?php endif;?>
                    </td>
                    <td>
                        <a href="<?=base_url("admin/edit/" . $row['admin_id']);?>" class="btn btn-warning btn-xs mr5">
                            <i class="fa fa-edit"></i>
                        </a>
                        <?php if (!in_array($row['admin_id'], array(1))): ?>
                        <a href="<?=base_url("admin/delete/" . $row['admin_id']);?>"
                            onclick="return confirm('Are you sure to delete?')" class="btn btn-danger btn-xs"><i
                                class="fa fa-remove"></i></a>
                                <?php endif;?>
                    </td>
                </tr>
            <?php endforeach;?>
            <?php }else{ ?>
                <tr>
                    <td colspan="10" style="text-align:center;">
                        No record found.
                    </td>
                    </tr>
            <?php } ?>
        </tbody>
    </table>
</div>