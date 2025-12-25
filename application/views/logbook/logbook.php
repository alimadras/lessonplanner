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
        <li><a href="<?php echo base_url('logbook/printlog') ?>"> <?php echo _l('print'); ?></a></li>
        <li><a href="#" class="caption video-play" data-toggle="modal" data-target="#myModal" style="float:right !important; font-size:1.5rem"><i class="fa fa-video-camera" title="Lesson Plan and Logbook Tutorial"></i></a></li>
        </ul>
    </div>
    <?php include_once(APPPATH . 'views/includes/alerts.php'); ?>
    <div class="row">
        <div class="col-md-12 ">
            <div class="portlet light bordered">
                <div class="panel-group accordion" id="accordion3">
                    <div class="panel panel-default">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div id="caleandar">

                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="portlet box red">
                            <div class="portlet-title portlet-title-list">
                                <div class="caption">
                                    <i class="fa fa-globe"></i><button id="yesterday" class="btn btn-primary" style="border-radius: 50%;" onclick="sDate('9/1/2022')">
                                        <</button> <span id="formatted"></span> <button id="tomorrow" class="btn btn-primary" style="border-radius: 50%;" onclick="sDate('9/3/2022')">></button>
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

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="width: 800px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Lesson Plan and Logbook Tutorial</h4>
            </div>
            <div class="modal-body">
                <center>
                    <!-- <iframe width="560" height="315" src="https://youtu.be/JKbUQLzVmN0" id="video" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/BqeIcLwQGjI" id="video" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </center>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>

</div>
<script>
    $("#myModal").on("shown.bs.modal", function(e) {
            $("#video").attr(
                "src",
                'https://www.youtube.com/embed/BqeIcLwQGjI'
            );
        });
        $("#myModal").on("hide.bs.modal", function(e) {
            $("#video").attr("src", ""); // Remove the video source.
        });
    $('#caleandar').calendarsPicker({
        pickerClass: 'myPicker',
        onSelect: function(dates) {
            gDate();
        }
    });

    $('#formatPicker').val('').calendarsPicker('option', {
        dateFormat: 'yyyy-mm-dd'
    });

    function tdclick(event, pno) {
        // console.log('td clicked');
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
                url: '<?php echo base_url('logbook/logentry'); ?>',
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
        $('#caleandar').calendarsPicker('setDate', dates);
        // gDate();
    }

    function gDate() {
        const tempCircle1 = $('#logbooktable').removeClass('loadanimate');
        window.setTimeout(() => {
            tempCircle1.addClass('loadanimate');
        }, 5);
        var datos = new Date($('#caleandar').calendarsPicker('getDate'));
        if (datos == 'Invalid Date') {
            datos = new Date();
        }
        // console.log(datos);
        var yesterday = new Date(datos.getTime() - 24 * 60 * 60 * 1000);
        var tomorrow = new Date(datos.getTime() + 24 * 60 * 60 * 1000);
        // yesterday.setDate(datos.getTime() - 24 * 60 * 60 * 1000);
        // tomorrow.setDate(datos.getTime() + 24 * 60 * 60 * 1000);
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

        var d = yesterday.getDate();
        var m = yesterday.getMonth();
        m += 1; // JavaScript months are 0-11
        var y = yesterday.getFullYear();
        if (d < 10) {
            d = "0" + d;
        }
        if (m < 10) {
            m = "0" + m;
        }
        var yest = m + "/" + d + "/" + y;

        var d1 = tomorrow.getDate();
        var m1 = tomorrow.getMonth();
        m1 += 1; // JavaScript months are 0-11
        if (d1 < 10) {
            d1 = "0" + d1;
        }
        if (m1 < 10) {
            m1 = "0" + m1;
        }
        var y1 = tomorrow.getFullYear();
        var tom = m1 + "/" + d1 + "/" + y1;
        var formatted = '';
        var options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        formatted = datos.toLocaleDateString("en-US", options);
        console.log(day0 + tod);

        document.getElementById("yesterday").setAttribute("onClick", "javascript:sDate('" + yest + "');");
        document.getElementById("tomorrow").setAttribute("onClick", "javascript:sDate('" + tom + "');");
        document.getElementById("formatted").innerHTML = formatted;

        $.ajax({
            url: '<?php echo base_url('logbook/gettimetableandlogbook'); ?>',
            method: 'post',
            data: {
                dow: day0,
                cdate: tod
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
            url: '<?php echo base_url('logbook/logentry'); ?>',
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
                // console.log(res);
                $("#studentInfo").modal('hide');
                gDate();
            },
        })
    }
    function deletentry(logid) {
        $.ajax({
            url: '<?php echo base_url('logbook/logentry'); ?>',
            method: 'post',
            data: {
                deletelogid: logid
                
            },
            success: function(res) {
                $("#studentInfo").modal('hide');
                gDate();
            },
        })
    }
    function approvelogs() {
        $('input[type=checkbox]').each(function() {
            if (this.checked) {
                var logid = $(this).val();
                if (logid != 0) {
                    $.ajax({
                        url: '<?php echo base_url('logbook/logbook'); ?>',
                        method: 'post',
                        data: {
                            logidapprove: logid
                        },
                        success: function(res) {
                            $('#l-' + logid).html('Done');
                        },
                    })
                }
            }
        });
    }
</script>