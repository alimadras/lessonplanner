</div>
</div>
</div>
<!-- BEGIN FOOTER -->
<div class="page-footer">
    <div class="page-footer-inner">
        <span class="m-footer__copyright">
            <?php echo date('Y'); ?> © 
            <a href="http://idaramsb.net" class="m-link">idaramsb</a>
        </span>
        <span class="m-footer__copyright right" style="margin-left:55%;">
            Design and Developed By <a href="http://moderni.in" target="_blank" class="m-link"> Moderni Infotech.</a>
        </span>
    </div>
    <div class="scroll-to-top">
        <i class="icon-arrow-up"></i>
    </div>
</div>
<!-- END FOOTER -->
<!-- END CONTAINER -->
</div>
<!-- BEGIN QUICK NAV -->

<!-- BEGIN PAGE LEVEL SCRIPTS -->
<script src="<?php echo THEME_PATH ?>assets/pages/scripts/dashboard.min.js" type="text/javascript"></script>
<!-- END PAGE LEVEL SCRIPTS -->
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="<?php echo THEME_PATH ?>/assets/global/scripts/datatable.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>/assets/global/plugins/datatables/datatables.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>/assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
<script src="<?php echo THEME_PATH ?>assets/pages/scripts/table-datatables-rowreorder.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>assets/pages/scripts/components-bootstrap-select.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-confirmation/bootstrap-confirmation.min.js" type="text/javascript"></script>
<!-- BEGIN THEME LAYOUT SCRIPTS -->
<script src="<?php echo THEME_PATH ?>assets/layouts/layout/scripts/layout.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>assets/layouts/layout/scripts/demo.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>assets/layouts/global/scripts/quick-sidebar.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH ?>assets/layouts/global/scripts/quick-nav.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH; ?>assets/js/jquery.confirm.js"></script>
<script src="<?php echo THEME_PATH; ?>assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<script src="<?php echo THEME_PATH; ?>assets/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js" type="text/javascript"></script>

  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js" type="text/javascript"></script>

<!-- END THEME LAYOUT SCRIPTS -->
<?php
$academyear = get_academic_year();
$role = $this->session->userdata['roleid'][0];
if (!empty($academyear)&& $role <> 2) {
    $startdate = $academyear->startDate;
    $enddate = $academyear->endDate;
} else {
    $startdate = (date('Y') - 10) . '-01-01';
    $enddate = (date('Y') + 15) . '-12-31';
}
$weekStart = date('Y-m-d', strtotime('next week monday'));
$weekEnd = date('Y-m-d', strtotime('next week saturday'));
?>
<script>
    
    $(".simpleConfirm").confirm({text: '<?php echo _l('delete_confirm_message'); ?>'});
    
    $(document).ready(function()
    {
        console.log($('.dashboard-stat2').length);
        if($('.dashboard-stat2').length == 0)
        {
        //Get Notifications==========
        // setInterval(function()
        // {
        //     $.ajax({
        //         type: "get",
        //         url: "<?php echo base_url('backend/dashboard/notifyme'); ?>",
        //         datatype: "json",
        //         success: function(data)
        //         {
        //             toastr.options = {
        //                 "closeButton": true,
        //                 "debug": false,
        //                 "positionClass": "toast-top-right",
        //                 "onclick": null,
        //                 "showDuration": "1000",
        //                 "hideDuration": "1000",
        //                 "timeOut": "4000",
        //                 "preventDuplicates": true,
        //                 "extendedTimeOut": "1000",
        //                 "showEasing": "swing",
        //                 "hideEasing": "linear",
        //                 "showMethod": "fadeIn",
        //                 "hideMethod": "fadeOut",
        //             }
        //             var data = $.parseJSON(data)
        //             $.each(data, function(i, item) {
        //                 toastr.info("<a href='<?php echo base_url('backend/dashboard/allnotification'); ?>'>" + item.title + "</a>");
        //             });
        //         }
        //     });
        // }, 60000);//time in milliseconds 
        }
        //End=========================================
        $("#files").change(function() {
            var filename = this.files[0].name
            $("#files_name").text(filename);
        });
        /*academic datepicker*/
        $('.todayafter').datepicker({
            format: "dd-mm-yyyy",
            startDate: new Date(),
        });
        
        /*academic datepicker*/
        $('.datepicker').datepicker({
            format: "dd-mm-yyyy",
            startDate: new Date('<?php echo $startdate ?>'),
            endDate: new Date('<?php echo $enddate ?>'),
        });
        /* Set start and end date between set asademic year *********/
        $(".academic_from_date").datepicker({
            format: 'dd-mm-yyyy',
            startDate: new Date('<?php echo $startdate ?>'),
            endDate: new Date('<?php echo $enddate ?>')
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
            $('.academic_to_date').datepicker('setStartDate', minDate);
        });
        $(".academic_to_date").datepicker({
            format: 'dd-mm-yyyy',
            startDate: new Date('<?php echo $startdate ?>'),
            endDate: new Date('<?php echo $enddate ?>')
        }).on('changeDate', function(selected) {
            var maxDate = new Date(selected.date.valueOf());
            $('.academic_from_date').datepicker('setEndDate', maxDate);
        });
        /* Set New Role *********/
        $("#role_header_action").change(function() {
            var roleid = $(this).val();
            if (roleid != "") {
                $.ajax({
                    type: "POST",
                    data: {roleid: roleid},
                    url: "<?php echo base_url('backend/dashboard/setnewrole') ?>",
                    success: function(data) {
                        window.location.href = "<?php echo base_url() . "backend/dashboard/index/"; ?>" + data;
                    }
                });
            }
        });
        /* Set New Student *********/
        $("#student_header_action").change(function() {
            var studentitsId = $(this).val();
            if (studentitsId != "") {
                $.ajax({
                    type: "POST",
                    data: {studentitsId: studentitsId},
                    url: "<?php echo base_url('backend/dashboard/setnewstudent') ?>",
                    success: function(data) {
                        window.location.href = "<?php echo base_url() . "backend/dashboard/index/"; ?>" + data; 
                    }
                });
            }
        });
        
        $('.fromdate').datepicker({
            format: 'dd-mm-yyyy',
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
            $('.todate').datepicker('setStartDate', minDate);
        });
        $('.todate').datepicker({
            format: 'dd-mm-yyyy',
        }).on('changeDate', function(selected) {
            var maxDate = new Date(selected.date.valueOf());
            $('.fromdate').datepicker('setEndDate', maxDate);
        });
        /*timepicker and datepikcer*/
        $('.timepicker').timepicker({
            
            minuteStep: 5,
            defaultTime: '10:45 PM'
        
        });
     
       
        
        $("#from_year").datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            startDate: 'y'
        }).on('change', function() {
            $(this).focus();
        });

        $("#to_year").datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true,
            startDate: '+1y'
        }).on('change', function() {
            $(this).focus();
        });
        $(".datepicker_year").datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true,
        }).on('change', function() {
            $(this).focus();
        });


        //success/error messages timeout=======
        setTimeout(function() {
            $('#alerts').fadeOut('slow');
            $('.alert').fadeOut('slow');
        }, 5000);
        //numberonly fo itis id
        $(".its_id").keydown(function(e) {
            // Allow: backspace, delete, tab, escape, enter and .
            if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110]) !== -1 ||
                    // Allow: Ctrl+A, Command+A
                            (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
                            // Allow: home, end, left, right, down, up
                                    (e.keyCode >= 35 && e.keyCode <= 40)) {
                        // let it happen, don't do anything
                        return;
                    }
                    if ($(this).val().length > 7) {
                        e.preventDefault();
                    }
                    // Ensure that it is a number and stop the keypress
                    if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                        e.preventDefault();
                    }

                });
    });

    /*Log Book datepicker*/
    $('.logdate').datepicker({
        format: "DD dd-mm-yyyy",
        startDate: new Date('<?php echo $weekStart ?>'),
        endDate: new Date('<?php echo $weekEnd ?>'),
        autoclose: true
    });




</script>

<!--end::Page Snippets -->
</body>

<!-- end::Body -->
</html>