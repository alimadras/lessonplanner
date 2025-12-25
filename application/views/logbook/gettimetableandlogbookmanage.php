<table id="logbooktable" style="width:100%">
    <tbody style="width:100%">
        <?php if (count($logbookdata) > 0) {
            $cdate = '';
            foreach ($logbookdata as $lbdata) {
                if ($lbdata->date != $cdate) { ?>
                    <tr style="background-color: grey;color:white">
                        <td colspan="5" style="padding:10px 0px 10px 0px;width:90%">
                            <span class="dates" style="margin:10px"><?php echo $lbdata->date;
                                                                    ?></span>
                        </td>
                    </tr>
                <?php } ?>
                <tr style="border-color:grey;border-bottom:1px solid;width:100%">
                    <?php echo "<td style='width:15px;padding:10px 0px 10px 0px;'>" . $lbdata->periodNo . ")</td>"; ?>
                    <td onclick='tdclick(event,"<?php echo $lbdata->logId; ?>");' style="padding:10px 0px 10px 0px;" data-pno="<?php echo $lbdata->logId; ?>">
                        <?php
                        $cdate = $lbdata->date;
                        $perioddetails = '<div style="min-width:100px;max-width:200px;width:30%;padding:10px;background-color:#3e67b5;color:white">' . '<input type="hidden" value="' . $lbdata->logId . '" id="log-' . $lbdata->logId . '">' . $lbdata->className . " " . $lbdata->divisionName . "-" . $lbdata->subjectName . '</div>';

                        $logdetails = $lbdata->bookname . " " . $lbdata->chapterName . "-" . $lbdata->teachingaids . ' ' . $lbdata->comment;
                        if (!is_null($lbdata->exempt)) {
                            $logdetails = '<span style="color:blue !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</span> ';
                        } else {
                            if (is_null($lbdata->lessonId)) {
                                $logdetails = '<span style="color:red !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</span> ';
                            } else {
                                $logdetails = '<a href="#" onclick="getlessonplan(' . $lbdata->lessonId . ')" style="color:green !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</a> ';
                            }
                        }
                        $masoolcomment = '<span style="color:grey !important" class="arabic2nd">' . $lbdata->masool_comment . '</span> ';
                        echo $perioddetails; ?>
                        <?php
                        ?>
                    </td>
                    <td onclick='tdclick(event,"<?php echo $lbdata->logId; ?>");' style="padding:10px 0px 10px 0px;" data-pno="<?php echo $lbdata->logId; ?>">
                        <?php echo $logdetails; ?>
                    </td>
                    <td onclick='tdclick(event,"<?php echo $lbdata->logId; ?>");' style="padding:10px 0px 10px 0px;" data-pno="<?php echo $lbdata->logId; ?>">
                        <?php echo $masoolcomment; ?></td>
                    <td style="padding:10px 0px 10px 0px;width:10%" id="l-<?php echo $lbdata->logId; ?>">
                        <?php
                        $ocdate = implode('-', array_reverse(explode('-', $lbdata->date)));
                        $ncdate = date("Y-m-d", strtotime($ocdate));
                        $todaysdate = date('Y-m-d');
                        if ($ncdate > $todaysdate) {
                            if ($lbdata->approve != 1 && $lbdata->approve != 2) {    ?>
                                <input type="checkbox" checked class="form-control m-input" value="<?php echo $lbdata->logId; ?>">
                        <?php } else {
                                echo 'Approved';
                            }
                        } else {
                            if ($lbdata->approve > 0) {
                                echo 'Approved';
                            }
                        } ?>
                    </td>
                </tr>
        <?php }
        } else {
            echo '<tr style="text-align:center"><td>No logs entered for this week</td></tr>';
        } ?>

    </tbody>
</table>
<div><button style="float:right" class="btn btn-success" onclick="approvelogs()">Approve</button></div>
<script>
    $('.dates').each(function(i, obj) {
        console.log($(this).html());
        var dateString = $(this).html();

        var dateParts = dateString.split("-");

        // month is 0-based, that's why we need dataParts[1] - 1
        var dateObject = new Date(+dateParts[2], dateParts[1] - 1, +dateParts[0]);
        var options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        formatted = dateObject.toLocaleDateString("en-US", options);
        $(this).html(formatted);
    });
</script>