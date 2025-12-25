<table class="table table-striped table-bordered table-hover listtable" id="ajax_sample2">
    <thead>
        <tr>
            <th><?php echo _l('srno'); ?></th>
            <th><?php echo _l('school'); ?></th>
            <th>DI Staff</th>
            <th>Logs done (periods)</th>
            <th>Logs checked (periods)</th>
            <th>Chapters in log</th>
            <th>LPs of chapters</th>
            <th>LPs checked</th>
            <th>LPs Rating</th>
            <th>Observations</th>
            <th>Observations Average</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        foreach ($logbookdata as $lbdata) {
            $i++;
        ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $lbdata->schoolName; ?></td>
                <td><?php echo $lbdata->distaff == '' ? 0 : $lbdata->distaff; ?></td>
                <td><?php echo $lbdata->periods == '' ? 0 : $lbdata->periods; ?></td>
                <td><?php echo $lbdata->approve == '' ? 0 : $lbdata->approve; ?></td>
                <td><?php echo $lbdata->chapters == '' ? 0 : $lbdata->chapters; ?></td>
                <td><?php echo $lbdata->lps == '' ? 0 : $lbdata->lps; ?></td>
                <td><?php echo $lbdata->lpchecked == '' ? 0 : $lbdata->lpchecked; ?></td>
                <td><?php echo $lbdata->lprating == '' ? 'N/A' : round($lbdata->lprating,2)."/5"; ?></td>
                <td><?php echo $lbdata->obs == '' ? 0 : $lbdata->obs; ?></td>
                <td><?php echo $lbdata->average == '' ? 'N/A' : round(($lbdata->average*100),2)."%"; ?></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<script>
    var table = $('#ajax_sample2').DataTable({"scrollX": true});

    function getData(itsid) {
        $.ajax({
            url: '<?php echo base_url('backend/logbook/gettimetableandlogbookmanage'); ?>',
            method: 'post',
            data: {
                teacheritsid: itsid,
                startdate: '<?php echo $startdate; ?>',
                endate: '<?php echo $endate; ?>'
            },
            success: function(res) {
                $("#studentInfo").find('.modal-body').html(res);
                $("#studentInfo").modal('show');
            },
        })
    }
</script>