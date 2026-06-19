<div class="datalist">
    <div class="table-responsive">
    <table id="example1" class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Partner</th>
                <th>Offer name</th>
                <th>Review Status</th>
                <?php if($this->session->has_userdata('is_buyer')){ ?>
                <th>Status</th>
                <?php } ?>
                <th width="180"><?= trans('action') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($info) > 0) { ?>
                <?php foreach ($info as $row): ?>
                    <tr>
                        <td>
                            <?= $row['ad_name'] ?>
                        </td>
                        <td>
                            <?= $row['seller_name'] ?>
                        </td>
                        <td>
                            <?= $row['offer_name'] ?>
                        </td>
                        <td>
                            <?= ($row['is_submit_for_review']==1)?'<span class="text-primary">Ready to Review</span>':'<span class="text-warning">Not Ready to Review</span>' ?> <br>
                            (<?= ($row['auto_review']==1)?'<span class="text-primary">Auto Approved</span>':(($row['is_review']==1)?'<span class="text-primary">Approved</span>':'<span class="text-danger">Not yet Approved</span>') ?>)
                        </td>
                        <?php if($this->session->has_userdata('is_buyer')): ?>
                        <td>
                            <input class='tgl tgl-ios tgl_checkbox' data-id="<?= $row['ad_id'] ?>" id='cb_<?= $row['ad_id'] ?>'
                                type='checkbox' <?php echo ($row['is_active'] == 1) ? "checked" : ""; ?> />
                            <label class='tgl-btn' for='cb_<?= $row['ad_id'] ?>'></label>

                        </td>
                        <?php endif; ?>
                        <td>
                        <?php if($this->session->has_userdata('is_buyer')): ?>
                                <a href="<?= base_url("ads/edit/" . $row['ad_id']); ?>" class="btn btn-warning btn-xs mr5">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <a href="<?= base_url("ads/delete/" . $row['ad_id']); ?>"
                                    onclick="return confirm('Are you sure to delete?')" class="btn btn-danger btn-xs">
                                    <i class="fa fa-remove"></i>
                                </a>
                                <?php endif; ?>
                                <a href="<?= base_url("ads/review/" . $row['ad_id']); ?>" class="btn btn-info btn-xs mr5">
                                    <i class="fa fa-eye"></i>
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
</div>