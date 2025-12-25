<script type="text/javascript" src="<?php echo THEME_PATH ?>assets/js/jquery.calendars.js"></script>
<script type="text/javascript" src="<?php echo THEME_PATH ?>assets/js/jquery.calendars.plus.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo THEME_PATH ?>assets/css/jquery.calendars.picker.css">
<script type="text/javascript" src="<?php echo THEME_PATH ?>assets/js/jquery.plugin.js"></script>
<script type="text/javascript" src="<?php echo THEME_PATH ?>assets/js/jquery.calendars.picker.js"></script>
<style>
    .loadanimate {
        animation-name: load;
        animation-duration: .2s;
    }

    @keyframes load {
        from {
            margin-left: -10px;
        }

        to {
            margin-left: 0px;
        }
    }

    .myPicker {
        width: 100% !important
    }

    .myPicker a {
        padding: 10px;
    }

    .myPicker .calendars-month {
        width: 100% !important
    }

    .myPicker .calendars-month-header {
        width: 100%;
    }

    .myPicker .calendars-month-header,
    .calendars-month-header select {
        background-color: #185d8f;
    }

    .myPicker .calendars-nav {
        background-color: #5271b3;
    }

    .myPicker .calendars-nav a {
        padding-top: 10px;
    }

    .myPicker .calendars-month thead {
        background-color: #185d8f !important;
    }

    .calendars-month td .calendars-weekend {
        background-color: #e1ecfc !important;
    }

    .calendars-month td {
        background-color: white !important;
    }
</style>
<div class="page-content">
    <div class="mr-auto navbar-box">
        <ul class="dash-navbar nav-direction-col">
            <li><a class="selected" href="<?php echo base_url('backend/teacher/addlogbook') ?>"><?php echo _l('addlogbook'); ?></a></li>
            <?php
            $roleslug = $this->session->userdata('role_slug');
            $teacher = [];
            if (!in_array($roleslug, $teacher)) {
            ?>
                <li><a href="<?php echo base_url('backend/school/viewlogbook') ?>"> <?php echo _l('logbook'); ?></a></li>
            <?php } ?>
        </ul>
    </div>
   
    <div class="row">
        <div class="col-md-12 ">
            <div class="portlet light bordered">
                <div class="panel-group accordion" id="accordion3" style="margin-top:20px">
                    <div class="panel panel-default">
                        <div class="row">

                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="portlet box red">
                            <div class="portlet-title portlet-title-list">
                                <div class="caption">
                                    <i class="fa fa-globe"></i>Course Completion
                                </div>
                                <div class="tools"></div>
                            </div>
                            <div class="portlet-body forty-seven" id="thetable">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal student_info_modal fade" id="studentInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?php echo _l("lessoninfo"); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding:20px"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo _l("close"); ?><p><i class="fa fa-times"></i></p></button>
            </div>
        </div>
    </div>
</div>
<div class="modal student_info_modal fade" id="studentInfo1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?php echo _l("lessoninfo"); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding:20px"></div>
            <div class="modal-footer">
                <button type="submit" id="assub" class="btn btn-primary" onclick="savelog()"><?php echo _l("save"); ?><p><i class="fa fa-check"></i></p></button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo _l("cancel"); ?><p><i class="fa fa-times"></i></p></button>
            </div>
        </div>
    </div>
</div>
<script>

    function gdata(){
        $.ajax({
            url: '<?php echo base_url('logbook/coursecompletion'); ?>',
            method: 'post',
            data: {
                fetchdata: 1
            },
            success: function(res) {
                $("#thetable").html(res);
            },
        })
    }
    gdata();
    function tdclick(subjectid, classid, academicyear, divisionid) {
        event.stopPropagation();
        $.ajax({
            url: '<?php echo base_url('logbook/coursecompletiondetail'); ?>',
            method: 'post',
            data: {
                subjectid: subjectid,
                classid: classid,
                academicyear: academicyear,
                divisionid: divisionid
            },
            success: function(res) {
                $("#studentInfo").find('.modal-body').html(res);
                $("#studentInfo").modal('show');
            },
        })
    }

    function logentry(subjectid, classid, academicyear, divisionid, chapterid) {
        event.stopPropagation();
        $.ajax({
            url: '<?php echo base_url('logbook/manualcompletecourse'); ?>',
            method: 'post',
            data: {
                subjectid: subjectid,
                classid: classid,
                academicyear: academicyear,
                divisionid: divisionid,
                chapterid: chapterid
            },
            success: function(res) {
                $("#studentInfo1").find('.modal-body').html(res);
                $("#studentInfo1").modal('show');
            },
        })
    }

    function savelog() {
        var insertmanualcompletecourse = 1;
        var remarks = $('#remarks').find(":selected").val();
        var academicyear = $('#academicyear1').val();
        var classid = $('#classid1').val();
        var divisionid = $('#divisionid1').val();
        var subjectid = $('#subjectid1').val();
        var chapterid = $('#chapterid1').val();
        var periods = $('#periods').val();
        var startdate = $('#startdate').val();
        var endate = $('#endate').val();

        if (remarks == '' || periods == '' || startdate == '' || endate == '') {
            alert("Kindly fill all the details");
        } else {
            $.ajax({
                url: '<?php echo base_url('logbook/manualcompletecourse'); ?>',
                method: 'post',
                data: {
                    insertmanualcompletecourse: insertmanualcompletecourse,
                    academicyear1:academicyear,
                    classid1: classid,
                    divisionid1: divisionid,
                    subjectid1: subjectid,
                    chapterid1: chapterid,
                    periods: periods,
                    startdate: startdate,
                    endate: endate,
                    remarks: remarks
                },
                success: function(res) {
                    console.log(res);
                    $("#studentInfo").modal('hide');
                    $("#studentInfo1").modal('hide');
                    tdclick(subjectid, classid, academicyear, divisionid);
                    gdata();
                },
            })
        }
    }
</script>