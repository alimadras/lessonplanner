<div class="row">
    <div class="col-md-12">
        <div class="portlet box red">
            <div class="portlet-title portlet-title-list">
                <div class="caption">
                    <i class="fa fa-globe"></i><?php echo $coursedetaildata[0]->className . " " . $coursedetaildata[0]->divisionName . " - " . $coursedetaildata[0]->subjectname; ?>
                </div>
                <div class="tools"></div>
            </div>
            <div class="portlet-body forty-seven" id="thetable">
                <table class="table table-striped table-bordered table-hover listtable" id="ajax_sample2">
                    <thead>
                        <tr>
                            <th><?php echo _l('srno'); ?></th>
                            <th>Chapter</th>
                            <th>Completed</th>
                            <th>No. of Periods</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Remarks</th>
                            <th>By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($coursedetaildata as $detail) {
                            $i++;
                            $startdate = is_null($detail->startdate)?'':date_create($detail->startdate);
                            $endate = is_null($detail->endate)?'':date_create($detail->endate);
                            // echo date_format($date, "Y/m/d H:i:s");
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><span class="arabic2nd"><?php echo $detail->chapterName; ?></span></td>
                                <td><?php echo is_null($detail->divisionid) ? '<a href="#" onclick="logentry(\''.$detail->subjectId.'\',\''.$detail->classId.'\',\''.$detail->academicYear.'\',\''.$divisionid.'\',\''.$detail->chapterId.'\')"><i class="fa fa-close"></i></a>' : '<i class="fa fa-check" style="color:green"></i>'; ?></td>
                                <td><?php echo $detail->periods; ?></td>
                                <td><?php echo $startdate == ''?'':date_format($startdate, "d/m/Y"); ?></td>
                                <td><?php echo $endate == ''?'':date_format($endate, "d/m/Y"); ?></td>
                                <td><?php echo $detail->remarks; ?></td>
                                <td><?php echo $detail->itsids; ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>