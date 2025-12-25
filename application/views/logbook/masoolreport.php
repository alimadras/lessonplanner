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
            $teacher = getteacher();
            if (!in_array($roleslug, $teacher)) {
            ?>
                <li><a href="<?php echo base_url('backend/school/viewlogbook') ?>"> <?php echo _l('logbook'); ?></a></li>
            <?php } ?>
        </ul>
    </div>
    <?php include_once(APPPATH . 'html/includes/alerts.php'); ?>
    <div class="row">
        <div class="col-md-12 ">
            <div class="portlet light bordered">
                <div class="panel-group accordion" id="accordion3" style="margin-top:20px">
                    <div class="panel panel-default">
                        <div class="row">
                            <div class="col-sm-6">
                                Start Date:<br>
                                <input type="date" class="form-control m-input" id="startdate" onchange="gDate()">
                            </div>
                            <div class="col-sm-6">
                                End Date:<br>
                                <input type="date" class="form-control m-input" id="endate" onchange="gDate()">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="portlet box red">
                            <div class="portlet-title portlet-title-list">
                                <div class="caption">
                                    <i class="fa fa-globe"></i>Lesson Report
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
                <button type="submit" id="assub" class="btn btn-primary" onclick="savelog()"><?php echo _l("save"); ?><p><i class="fa fa-check"></i></p></button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo _l("cancel"); ?><p><i class="fa fa-times"></i></p></button>
            </div>
        </div>
    </div>
</div>
<script>
    // $('#caleandar').calendarsPicker({
    //     pickerClass: 'myPicker',
    //     onSelect: function(dates) {
    //         gDate();
    //     }
    // });

    // $('#formatPicker').val('').calendarsPicker('option', {
    //     dateFormat: 'yyyy-mm-dd'
    // });

    function tdclick(event, pno) {
        console.log('td clicked');
        event.stopPropagation();
        var id = pno;
        var logid = $('#log-' + pno).val();
        var datos = new Date($('#caleandar').calendarsPicker('getDate'));
        if (datos == 'Invalid Date') {
            datos = new Date();
        }
        var day0 = datos.getDay();
        var d0 = datos.getDate();
        var m0 = datos.getMonth();
        m0 += 1; // JavaScript months are 0-11
        var y0 = datos.getFullYear();
        if (d0 < 10) {
            d0 = "0" + d0;
        }
        if (m0 < 10) {
            m0 = "0" + m0;
        }
        var tod = d0 + "-" + m0 + "-" + y0;
        if (id != '') {
            $.ajax({
                url: '<?php echo base_url('backend/logbook/logentry'); ?>',
                method: 'post',
                data: {
                    pno: id,
                    cdate: tod,
                    dow: day0,
                    logid: logid
                },
                success: function(res) {
                    $("#studentInfo").find('.modal-body').html(res);
                    $("#studentInfo").modal('show');
                },
            })
        }
    };

    function sDate(datees) {
        var dates = datees.split(',');
        $('#startdate').val(dates);
        gDate();
    }

    function gDate() {
        const tempCircle1 = $('#logbooktable').removeClass('loadanimate');
        window.setTimeout(() => {
            tempCircle1.addClass('loadanimate');
        }, 5);
        var datos = new Date($('#startdate').val());
        var datos7 = new Date($('#endate').val());
        if (datos == '' || datos == 'Invalid Date') {
            datos = new Date();
            while(datos.getDay() > 0){
                datos = new Date(datos.getTime() - (24 * 60 * 60 * 1000));  
            }
            datos7 = new Date(datos.getTime() + (24 * 60 * 60 * 1000) * 6);
            var day0 = datos.getDay();
            var d0 = datos.getDate();
            var m0 = datos.getMonth();
            m0 += 1; // JavaScript months are 0-11
            var y0 = datos.getFullYear();
            if (d0 < 10) {
                d0 = "0" + d0;
            }
            if (m0 < 10) {
                m0 = "0" + m0;
            }
            var fstartdate = y0 + "-" + m0 + "-" + d0;
            $('#startdate').val(fstartdate);

            var d1 = datos7.getDate();
            var m1 = datos7.getMonth();
            m1 += 1; // JavaScript months are 0-11
            var y1 = datos7.getFullYear();
            if (d1 < 10) {
                d1 = "0" + d1;
            }
            if (m1 < 10) {
                m1 = "0" + m1;
            }
            var fendate = y1 + "-" + m1 + "-" + d1;
            $('#endate').val(fendate);
        }

        var startdate = datos;
        var endate = datos7;

        var day0 = datos.getDay();
        var d0 = startdate.getDate();
        var m0 = startdate.getMonth();
        m0 += 1; // JavaScript months are 0-11
        var y0 = startdate.getFullYear();
        if (d0 < 10) {
            d0 = "0" + d0;
        }
        if (m0 < 10) {
            m0 = "0" + m0;
        }
        var fstartdate = y0 + "-" + m0 + "-" + d0;

        var d1 = endate.getDate();
        var m1 = endate.getMonth();
        m1 += 1; // JavaScript months are 0-11
        var y1 = endate.getFullYear();
        if (d1 < 10) {
            d1 = "0" + d1;
        }
        if (m1 < 10) {
            m1 = "0" + m1;
        }
        var fendate = y1 + "-" + m1 + "-" + d1;

        // var options = {
        //     weekday: 'long',
        //     year: 'numeric',
        //     month: 'long',
        //     day: 'numeric'
        // };

        // var formatted1 = startdate.toLocaleDateString("en-US", options);
        // var formatted2 = endate.toLocaleDateString("en-US", options);
        // // console.log(day0 + tod);

        // document.getElementById("yesterday").setAttribute("onClick", "javascript:sDate('" + pstartdate + "');");
        // document.getElementById("tomorrow").setAttribute("onClick", "javascript:sDate('" + nstartdate + "');");
        // document.getElementById("startdate").innerHTML = formatted1;
        // document.getElementById("endate").innerHTML = formatted2;

        $.ajax({
            url: '<?php echo base_url('backend/logbook/getmasoolreport'); ?>',
            method: 'post',
            data: {
                teacheritsid: <?php echo $teacheritsid ?>,
                startdate: fstartdate,
                endate: fendate
            },
            success: function(res) {
                $("#thetable").html(res);
            },
        })


    }
    gDate();

    function savelog() {
        var logid = $('#logid').val();
        var classid = $('#gclasses').find(":selected").val();
        var divisionid = $('#gdivision').find(":selected").val();
        var subjectid = $('#gsubject').find(":selected").val();
        var textbookid = $('#gtextbook').find(":selected").val();
        var chapterid = $('#gchapter').find(":selected").val();
        var teachingaids = $('#teachingaid').val();
        var comment = $('#comment').val();
        var date = $('#date').val();
        var periodno = $('#periodno').val();
        $.ajax({
            url: '<?php echo base_url('backend/logbook/logentry'); ?>',
            method: 'post',
            data: {
                logid: logid,
                classid: classid,
                divisionid: divisionid,
                subjectid: subjectid,
                textbookid: textbookid,
                chapterid: chapterid,
                teachingaids: teachingaids,
                date: date,
                periodno: periodno,
                comment: comment
            },
            success: function(res) {
                $("#studentInfo").modal('hide');
                gDate();
            },
        })
    }
</script>