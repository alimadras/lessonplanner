<?php
$lclass = '';
$ldivision = '';
$lsubject = '';
$ltextbook = '';
$lchapter = '';
$lteacheringaid = '';
$lcomment = '';
$classname = '';
$subjectname = '';
$divisionname = '';
$bookname = '';
$chaptername = '';
$masoolcomment = '';
if (isset($logbookdata)) {
    if (count($logbookdata) > 0) {
        $llogid = $logid == '' ? 0 : $logid;
        $lclass = $logbookdata[0]->classid;
        $ldivision = $logbookdata[0]->divisionid;
        $lsubject = $logbookdata[0]->subjectid;
        $ltextbook = isset($logbookdata[0]->textbookId) ? $logbookdata[0]->textbookId : '';
        $lchapter = isset($logbookdata[0]->chapterId) ? $logbookdata[0]->chapterId : '';
        $lteacheringaid = isset($logbookdata[0]->teachingaids) ? $logbookdata[0]->teachingaids : '';
        $lcomment = isset($logbookdata[0]->comment) ? $logbookdata[0]->comment : '';
        $classname = isset($logbookdata[0]->className) ? $logbookdata[0]->className : '';
        $subjectname = isset($logbookdata[0]->subjectName) ? $logbookdata[0]->subjectName : '';
        $divisionname = isset($logbookdata[0]->divisionName) ? $logbookdata[0]->divisionName : '';
        $bookname = isset($logbookdata[0]->bookname) ? $logbookdata[0]->bookname : '';
        $chaptername = isset($logbookdata[0]->chapterName) ? $logbookdata[0]->chapterName : '';
        $masoolcomment = isset($logbookdata[0]->masool_comment) ? $logbookdata[0]->masool_comment : '';
    }
}
$logmanaged = 0;
if (isset($logmanage)) {
    $logmanaged = $logmanage;
}
// echo $logmanaged;
if ($logmanaged == 0) {
?>
    <?php if ($logid != '') {
        echo "<div class='row' style='text-align:right;margin:-20px -10px 20px 0px'><button class='btn btn-danger' onclick='deletentry(" . $logid . ")'>Delete Entry</button></div>";
    } ?>
    <div class="row">
        <input type="hidden" id="logmanaged" value="<?php echo $logmanaged; ?>">
        <input type="hidden" id="date" value="<?php echo $cdate; ?>">
        <input type="hidden" id="periodno" value="<?php echo $pno; ?>">
        <input type="hidden" id="logid" value="<?php echo $logid == '' ? 0 : $logid; ?>">
        <div class="col-sm-2">
            <select class="form-control m-input" id="gclasses" name="gclasses" onchange="getdata('gdivision','gclasses','<option>Divisions</option>')">

                <option>Class</option>
                <?php
                $selected = '';
                $getclasses = '';
                foreach ($gclasses as $key => $value) {
                    $getclasses = $getclasses . '<option value="' . $key . '">' . $value . '</option>';
                }
                echo $getclasses;
                ?>

            </select>
        </div>
        <div class="col-sm-2">
            <select class="form-control m-input" id="gdivision" onchange="getdata('gsubject','gdivision','<option>Subjects</option>')">
                <option>Division</option>
            </select>
        </div>
        <div class="col-sm-2">
            <select class="form-control m-input" id="gsubject" onchange="getdata('gtextbook','gsubject','<option>Textbooks</option>')">
                <option>Subject</option>
            </select>
        </div>
        <div class="col-sm-2">
            <select class="form-control m-input" id="gtextbook" onchange="getdata('gchapter','gtextbook','<option>Chapters</option>')">
                <option>Textbook</option>
            </select>
        </div>
        <div class="col-sm-3">
            <select class="form-control m-input arabic2nd" id="gchapter">
                <option>Chapter</option>
            </select>
        </div>
    </div>
    <div class="row" style="margin-top:10px;margin-bottom:20px">
        <div class="col-sm-6">
            <textarea class="form-control m-input arabic2nd" dir="rtl" id="comment" placeholder="From - To"></textarea>
        </div>
        <div class="col-sm-6">
            <textarea class="form-control m-input arabic2nd" dir="rtl" id="teachingaid" placeholder="Teaching-aids"></textarea>
        </div>
    </div>
    <div class="row" style="margin-top:10px;margin-bottom:20px">
        <div class="col-sm-12">
            Masool Remarks: <span class="arabic2nd" dir="rtl"><?php echo isset($masoolcomment) ? $masoolcomment : ''; ?></span>
        </div>
    </div>


<?php } else {
?>
    <div class="row">
        <input type="hidden" id="logmanaged" value="<?php echo $logmanaged; ?>">
        <input type="hidden" id="logid" value="<?php echo $logid == '' ? 0 : $logid; ?>">
        <div class="col-sm-3">
            <b>Class:</b> <?php echo $classname . " " . $divisionname; ?>
        </div>
        <div class="col-sm-3">
            <b>Subject:</b> <?php echo $subjectname; ?>
        </div>
        <div class="col-sm-3">
            <b>Textbook:</b> <?php echo $bookname; ?>
        </div>
        <div class="col-sm-3 arabic2nd">
            <b>Chapter:</b> <?php echo $chaptername; ?>
        </div>
    </div>
    <div class="row" style="margin-top:10px;margin-bottom:20px">
        <div class="col-sm-6">
            <b> From - to:</b> <span class="arabic2nd" dir="rtl"><?php echo $lcomment; ?></span>
        </div>
        <div class="col-sm-6" >
            <b>Teaching Aids:</b> <span class="arabic2nd" dir="rtl"><?php echo $lteacheringaid; ?></span>
        </div>
    </div>
    <?php if ($logmanaged == 1) { ?>
        <div class="row" style="margin-top:10px;margin-bottom:20px">
            <div class="col-sm-12">
                <textarea id="masoolcomment" class="form-control m-input arabic2nd" dir="rtl" placeholder="Masool Remarks"><?php echo $masoolcomment; ?></textarea>
            </div>
        </div>
    <?php }
    if ($logmanaged == 2) { ?>
        <div class="row" style="margin-top:10px;margin-bottom:20px">
            <div class="col-sm-12">
                <b>Masool Remarks:</b> <span class="arabic2nd" dir="rtl"><?php echo $masoolcomment; ?></span>
            </div>
        </div>
<?php }
} ?>
<script>
    function getdata(to, from, firsthing) {
        var classid = $('#' + from).find(":selected").val();
        if (from == 'gsubject' || from == 'gdivision') {   
            classid = classid + ',' + $('#gclasses').find(":selected").val();
            // console.log('this fired');
        }
        $.ajax({
            url: '<?php echo base_url('logbook/getlogdata'); ?>',
            method: 'post',
            data: {
                gfrom: from,
                gdata: classid
            },
            success: function(res) {
                $("#" + to).html(firsthing);
                $("#" + to).append(res);
            },
        })
    }
    <?php if (isset($logbookdata)) {
        if (count($logbookdata) > 0) {
            echo "populatedata();";
    ?>

            function populatedata() {
                var logid = <?php echo $llogid; ?>;
                $('#gclasses').val('<?php echo $lclass; ?>').change();
                setTimeout(function() {
                    $('#gdivision').val('<?php echo $ldivision; ?>').change();
                    setTimeout(function() {
                        $('#gsubject').val('<?php echo $lsubject; ?>').change();
                        if (logid > 0) {
                            setTimeout(function() {
                                $('#gtextbook').val('<?php echo $ltextbook; ?>').change();
                                setTimeout(function() {
                                    $('#gchapter').val('<?php echo $lchapter; ?>');
                                    $('#comment').val('<?php echo $lcomment; ?>');
                                    $('#teachingaid').val('<?php echo $lteacheringaid; ?>');
                                }, 700);
                            }, 700);
                        }
                    }, 700);
                }, 700);
            }
    <?php
        }
    } ?>
</script>