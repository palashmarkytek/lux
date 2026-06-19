<div class="datalist">
    <table id="example1" class="table">
        <thead>
            <tr>
                <th>Partner</th>
                <th>Offer</th>
                <th>Daily Budget</th>
                <th>Type</th>
                <th>Bid</th>
                <th>Impressions</th>
                <th>Clicks</th>
                <th>CTR</th>
                <th>CPC</th>
                <th>CPL</th>
                <th>Cost</th>
                <th>Conversions</th>
                <th>CVR</th>
                <th>ROAS</th>
                <th>Revenue</th>
                <th>Status</th>
                <th width="180"><?=trans('action')?></th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($info) > 0) { ?>
            <?php foreach ($info as $row): ?>
                <tr>
                    <td>
                        <?=$row['seller_name']?>
                    </td>
                    <td>
                       <?=$row['offer_name']?>
                    </td>
                    <td>
                        <?=$row['daily_budget']?>
                    </td>
                    <td></td>
                    <td><?=$row['min_bid']?></td>
                    <td><a href="<?=base_url('tracking/click/'.$row['campaign_id'])?>"><?=$row['clicks']?></a></td>
                    <td><a href="<?=base_url('tracking/impression/'.$row['campaign_id'])?>"><?=$row['impressions']?></a></td>
                    <td>
                    <?php
                    if (isset($row['clicks'], $row['impressions']) && $row['impressions'] > 0) {
                        $ctr = ($row['clicks'] / $row['impressions']) * 100;
                        echo number_format($ctr, 2) . '%'; // Output with 2 decimal places and a percentage symbol
                    } else {
                        echo '0.00%'; // Default to 0.00% if impressions are 0 or invalid data
                    }
                    ?>
                    </td>
                    <td>
                        <?php
                        if (isset($row['min_bid'], $row['clicks']) && $row['clicks'] > 0) {
                            $total = $row['min_bid'] * $row['clicks'];
                            $cpc = $total / $row['clicks'];
                            echo number_format($cpc, 2); // Format to 2 decimal places
                        } else {
                            echo '0.00'; // Default output if clicks are 0 or data is missing
                        }
                        ?>

                    </td>
                    <td>
                    <?php
                        if (isset($row['min_bid'], $row['clicks']) && $row['clicks'] > 0) {
                            $total = $row['min_bid'] * $row['clicks'];
                              echo number_format($total, 2);
                        } else {
                            echo '0.00'; // Default output if clicks are 0 or data is missing
                        }
                        ?>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                            <input class='tgl tgl-ios tgl_checkbox' data-id="<?=$row['campaign_id']?>"
                                id='cb_<?=$row['campaign_id']?>' type='checkbox' <?php echo ($row['is_active'] == 1) ? "checked" : ""; ?> />
                            <label class='tgl-btn' for='cb_<?=$row['campaign_id']?>'></label>

                    </td>
                    <td>
                        <a href="<?=base_url("campaigns/edit/" . $row['campaign_id']);?>" class="btn btn-success btn-xs mr5">
                            <i class="fa fa-edit"></i>
                        </a>
                        
                        <a href="<?=base_url("ads/" . $row['campaign_id']);?>" class="btn btn-warning btn-xs mr5">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="<?=base_url("campaigns/delete/" . $row['campaign_id']);?>"
                            onclick="return confirm('Are you sure to delete?')" class="btn btn-danger btn-xs"><i
                                class="fa fa-remove"></i></a>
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