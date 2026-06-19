<div class="datalist">
    <table id="example1" class="table">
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
        <tbody>
            <?php if(count($info) > 0) { ?>
            <?php foreach ($info as $row): ?>
                <tr>
                    <td><?=$row['campaign_id']?></td>
                    <td><?=$row['type']?></td>
                    <td><?=$row['utm_campaign'] ?? 'N/A'?></td>
                    <td><?=$row['utm_source'] ?? 'N/A'?></td>
                    <td><?=$row['s1'] ?? 'N/A'?></td>
                    <td><?=$row['s2'] ?? 'N/A'?></td>
                    <td><?=$row['ip'] ?? 'N/A'?></td>
                    <td><?=$row['added_date']?></td>
                </tr>
            <?php endforeach;?>
            <?php }else{ ?>
                <tr>
                    <td colspan="9" style="text-align:center;">No record found.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
