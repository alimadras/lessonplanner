<table id="logbooktable" style="width:100%">
    <tbody style="width:100%">

        <?php
        $k = 0;
        for ($i = 1; $i < 21; $i++) {
            $k = $k + 1;
            $dua = 0;
            $lunch = 0;
            $timings = '';
            if ($breakdata != '') {
                foreach ($breakdata as $break) {

                    if ($break->periodNo == $i) {
                        $timings = $break->fromTime;
                        if ($break->isDua == 1) {
                            $dua = 1;
                            $k = $k - 1;
                            break;
                        }
                        if ($break->isLunch == 1) {
                            $lunch = 1;
                            $k = $k - 1;
                            break;
                        }
                    }
                }
            }
        ?>

            <tr id="row-<?php echo $i; ?>" style="border-color:grey;border-bottom:1px solid;width:100%;<?php echo $dua == 1 ? "background-color:#f5e076" : ($lunch == 1 ? "background-color:#b7f0ad" : ""); ?>">
                <?php
                $pnum = $dua == 1 ? '<h5 style="margin:auto;color:black">Dua</h5>' : ($lunch == 1 ? '<h5 style="margin:auto;color:black">Break</h5>' : $k . ")");
                echo "<td style='width:15px;padding:10px 0px 10px 0px;'>" . $pnum . "</td>"; ?>
                <?php echo "<td style='width:100px;padding:10px 0px 10px 0px;'>" . $timings . "</td>"; ?>

                <td onclick='tdclick(event,"<?php echo $i; ?>");' style="padding:10px 0px 10px 0px;" data-pno="<?php echo $i; ?>">
                    <?php
                    $j = $i - 1;
                    $perioddetails = '';
                    $logdetails = '';
                    $masoolcomment = '';
                    if (count($logbookdata) > 0) {
                        foreach ($logbookdata as $lbdata) {
                            $perioddetails = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->className) ? '<input type="hidden" value="' . $logbookdata[$j]->logId . '" id="log-' . $i . '">' . $logbookdata[$j]->className . " " . $logbookdata[$j]->divisionName . "-" . $logbookdata[$j]->subjectName : '') : ($lbdata->periodNo == $i ? '<input type="hidden" value="' . $lbdata->logId . '" id="log-' . $i . '">' . $lbdata->className . " " . $lbdata->divisionName . "-" . $lbdata->subjectName : '');
                            if ($perioddetails != '') {
                                $perioddetails = '<div style="min-width:100px;max-width:200px;width:100%;padding:10px;background-color:#3e67b5;color:white">' . $perioddetails . '</div>';
                                break;
                            }
                        }
                    }
                    if ($perioddetails == '') {
                        if (count($timetabledata) > 0) {
                            foreach ($timetabledata as $ttdata) {
                                $perioddetails = $ttdata->periodNo == $i ? $ttdata->className . " " . $ttdata->divisionName . "-" . $ttdata->subjectName : '';
                                if ($perioddetails != '') {
                                    $perioddetails = '<div style="min-width:100px;max-width:200px;width:100%;padding:10px;background-color:#3e67b5;color:white">' . $perioddetails . '</div>';
                                    break;
                                }
                            }
                        }
                    }
                    if (count($logbookdata) > 0) {
                        foreach ($logbookdata as $lbdata) {
                            $exempt  = empty($lbdata->periodNo) ? (!isset($logbookdata[$j]->exempt) ? 0 : 1) : ($lbdata->periodNo == $i ? (!is_null($lbdata->exempt) ? 1 : 0) : 0);
                            $logdetails = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->bookname) ? $logbookdata[$j]->bookname . " " . $logbookdata[$j]->chaptername . "-" . $logbookdata[$j]->teachingaids . "-" . $logbookdata[$j]->comment : '') : ($lbdata->periodNo == $i ? $lbdata->bookname . " " . $lbdata->chaptername . "-" . $lbdata->teachingaids . ' ' . $lbdata->comment : '');
                            $textbookid  = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->textbookId) ? $logbookdata[$j]->textbookId : 0) : ($lbdata->periodNo == $i ? $lbdata->textbookId : 0);
                            $chapterid  = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->chapterId) ? $logbookdata[$j]->chapterId : 0) : ($lbdata->periodNo == $i ? $lbdata->chapterId : 0);
                            $masoolcomment = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->masool_comment) ? '<span style="color:grey !important" class="arabic2nd">' . $logbookdata[$j]->masool_comment . '</span> ' : '') : ($lbdata->periodNo == $i ? '<span style="color:grey !important" class="arabic2nd">' . $lbdata->masool_comment . '</span> ' : '');
                            $lessonid = empty($lbdata->periodNo) ? (!isset($logbookdata[$j]->lessonId) ? 0 : $logbookdata[$j]->lessonId) : ($lbdata->periodNo == $i ? $lbdata->lessonId : 0);

                            $textbookid = base64_encode($textbookid);
                            $chapterid = base64_encode($chapterid);

                            if ($logdetails != '') {
                                if ($exempt == 0) {
                                    if (!is_null($lessonid)) {
                                        if ($lessonid != 0) {
                                            $logdetails = '<a target="_blank" href="' . base_url('backend/lessonplanner/lessonplanlisting') . '/' . $textbookid . '/' . $chapterid . '" style="color:green !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</a> ';
                                        } else {
                                            $logdetails = '<a target="_blank" href="' . base_url('backend/lessonplanner/lessonplanlisting') . '/' . $textbookid . '/' . $chapterid . '" style="color:red !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</a> ';
                                        }
                                    } else {
                                        if ($lessonid != 0) {
                                            $logdetails = '<a target="_blank" href="' . base_url('backend/lessonplanner/lessonplanlisting') . '/' . $textbookid . '/' . $chapterid . '" style="color:green !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</a> ';
                                        } else {
                                            $logdetails = '<a target="_blank" href="' . base_url('backend/lessonplanner/lessonplanlisting') . '/' . $textbookid . '/' . $chapterid . '" style="color:red !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</a> ';
                                        }
                                    }
                                } else {
                                    $logdetails = '<span style="color:blue !important;font-size:x-large" class="arabic2nd">' . $logdetails . '</span> ';
                                }
                                break;
                            }
                        }
                    }
                    echo $perioddetails; ?>
                    <?php //echo $logbookdata[$i]->subjectName);
                    ?>
                </td>
                <td onclick='tdclick(event,"<?php echo $i; ?>");' style="padding:10px 0px 10px 0px;" data-pno="<?php echo $i; ?>"><?php echo $logdetails; ?></td>
                <td onclick='tdclick(event,"<?php echo $i; ?>");' style="padding:10px 0px 10px 0px;" data-pno="<?php echo $i; ?>"><?php echo $masoolcomment; ?></td>
                <?php $logid = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->logId) ? $logbookdata[$j]->logId : 0) : ($lbdata->periodNo == $i ? $lbdata->logId : 0); ?>
                <?php $logapprove = empty($lbdata->periodNo) ? (isset($logbookdata[$j]->approve) ? $logbookdata[$j]->approve : 0) : ($lbdata->periodNo == $i ? $lbdata->approve : 0); ?>
                <td style="padding:10px 0px 10px 0px;width:10%" id="l-<?php echo $logid; ?>">
                    <?php if ($logapprove != 0) {    ?>
                        <?php if ($logapprove != 2) {    ?>
                            <input type="checkbox" checked class="form-control m-input" value="<?php echo $logid; ?>">
                    <?php } else {
                            echo 'Done';
                        }
                    } ?>
                </td>
            </tr>
        <?php } ?>

    </tbody>
</table>
<div><button style="float:right" class="btn btn-success" onclick="approvelogs()">Done</button></div>