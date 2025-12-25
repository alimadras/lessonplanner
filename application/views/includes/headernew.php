<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title><?php echo isset($title) ? "MSB | " . $title : "MSB | " . 'Idara MSB'; ?></title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1" name="viewport" />
        <meta content="Preview page of Metronic Admin Theme #1 for statistics, charts, recent events and reports" name="description" />
        <meta content="" name="author" />
        <!--Google Maps API URL-->
<!--        <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?libraries=places&key=AIzaSyDbgKnXhCO8lAciZRnuP3Sg8ItLW_juapE"></script>-->
        <!--<script type="text/javascript" src="https://maps.googleapis.com/maps/api/place/textsearch/json?libraries=places&key=AIzaSyDbgKnXhCO8lAciZRnuP3Sg8ItLW_juapE"></script>-->
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css" />
        <!-- END GLOBAL MANDATORY STYLES -->
        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-daterangepicker/daterangepicker.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/morris/morris.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/fullcalendar/fullcalendar.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/jqvmap/jqvmap/jqvmap.css" rel="stylesheet" type="text/css" />
        <!-- END PAGE LEVEL PLUGINS -->
        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <link href="<?php echo THEME_PATH ?>/assets/global/plugins/datatables/datatables.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>/assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css" rel="stylesheet" type="text/css" />
        <!-- END PAGE LEVEL PLUGINS -->
        <!-- BEGIN THEME GLOBAL STYLES -->
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-toastr/toastr.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/css/components-md.min.css" rel="stylesheet" id="style_components" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/css/plugins-md.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
        <!-- END THEME GLOBAL STYLES -->
        <!-- BEGIN THEME LAYOUT STYLES -->
        <link href="<?php echo THEME_PATH ?>assets/layouts/layout/css/layout.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/layouts/layout/css/themes/darkblue.min.css" rel="stylesheet" type="text/css" id="style_color" />
        <link href="<?php echo THEME_PATH ?>assets/layouts/layout/css/custom.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo THEME_PATH ?>assets/css/style.css" rel="stylesheet" type="text/css" />

           <link href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
        
        <!-- END THEME LAYOUT STYLES -->
        <link rel="shortcut icon" href="<?php echo base_url('uploads/school_logo/school_manage.png'); ?>" /> 

        <!-- BEGIN CORE PLUGINS -->
            <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">-->

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Popper JS -->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>-->

<!-- Latest compiled JavaScript -->
<!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>-->
        <!--<script src="<?php echo THEME_PATH ?>assets/global/plugins/jquery.min.js" type="text/javascript"></script>-->
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/js.cookie.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/jquery.blockui.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js" type="text/javascript"></script>
        <!-- END CORE PLUGINS -->
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-toastr/toastr.min.js" type="text/javascript"></script>
        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/moment.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/bootstrap-daterangepicker/daterangepicker.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/morris/morris.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/morris/raphael-min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/counterup/jquery.waypoints.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/counterup/jquery.counterup.min.js" type="text/javascript"></script>
        <!--<script src="<?php echo THEME_PATH ?>assets/global/plugins/fullcalendar/fullcalendar.min.js" type="text/javascript"></script>-->
        <script src="<?php echo THEME_PATH ?>assets/global/plugins/fullcalendar/fullcalendar.js" type="text/javascript"></script>
        <!-- END PAGE LEVEL PLUGINS -->
        <!-- BEGIN THEME GLOBAL SCRIPTS -->
        <script src="<?php echo THEME_PATH ?>assets/global/scripts/app.min.js" type="text/javascript"></script>     
        <script src="<?php echo THEME_PATH ?>assets/pages/scripts/ui-toastr.min.js" type="text/javascript"></script>
        <!--<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.17.0/dist/jquery.validate.js" type="text/javascript"></script>-->
        <!-- END THEME GLOBAL SCRIPTS -->
        <!--BEGIN Validation JS-->
        <script src="<?php echo THEME_PATH ?>/assets/global/plugins/jquery-validation/js/jquery.validate.min.js" type="text/javascript"></script>
        <script src="<?php echo THEME_PATH ?>/assets/global/plugins/jquery-validation/js/additional-methods.min.js" type="text/javascript"></script>
        <!--END Validation JS-->
       
         <script>
            function setSelectionRange(input, selectionStart, selectionEnd) {
                if (input.setSelectionRange) {
                    input.focus();
                    input.setSelectionRange(selectionStart, selectionEnd);
                }
                else if (input.createTextRange) {
                    var range = input.createTextRange();
                    range.collapse(true);
                    range.moveEnd('character', selectionEnd);
                    range.moveStart('character', selectionStart);
                    range.select();
                }
            }
            function setCaretToPos(input, pos) {
                setSelectionRange(input, pos, pos);
            }
        </script>
    </head>
    <!-- END HEAD -->
    <body class="page-header-fixed page-sidebar-closed-hide-logo page-md">
        <div class="page-wrapper">
            <!-- BEGIN HEADER -->
            <div class="page-header navbar navbar-fixed-top">
                <!-- BEGIN HEADER INNER -->
                <div class="page-header-inner ">
                    <!-- BEGIN LOGO -->
                    <div class="page-logo">
                        <?php
                        //echo "<pre>";print_r($this->session->userdata());exit;
                        $schoolName = "Idara MSB";
                        if ($this->session->userdata('isStaff') == 0 && $this->session->userdata('isMuraqeeb') == 0)
                            $schoolName = "Idara MSB";
                        else {
                            $this->schoolId = implode(",", $this->session->userdata('schoolId'));
                            $getSchool = $this->dbhandle->get_whereall('tblschools', array('schoolId' => $this->schoolId, 'status' => 1));
                            if (!empty($getSchool)) {
                                $schoolName = $getSchool->schoolName;
                            }
                        }
                        ?>
                        <a href="<?php echo base_url(); ?>" target="_blank">
                            <h3 style="font-size:18px !important;" class="logo-default"><?php echo $schoolName; ?></h3>
                            <!--<img src="<?php echo THEME_PATH ?>assets/layouts/layout/img/logo.png" alt="logo" class="logo-default" />--> 
                        </a>
                        <div class="menu-toggler sidebar-toggler">
                            <span></span>
                        </div>
                    </div>
                   
                    <div class="header_center_section">
                        <h3><?php echo ucfirst($this->session->userdata("role")); ?></h3>
                        <div class="form-group form-md-line-input form-md-floating-label">
                            <?php
                            $getuserdata = $this->dbhandle->get_whereall("tblusers", array('userid' => $this->session->userdata("userid")));
                            if (!empty($getuserdata)) {
                                $roleids = $getuserdata->roleId;
                                $roles = $this->dbhandle->getSelectWhere('tblroles', ("roleId REGEXP CONCAT('(^|,)(', REPLACE('$roleids', ',', '|'), ')(,|$)')"));
                                if (count($roles) > 1)
                                    echo render_dropdown('role_header_action', $roles, array('roleid', array('name')), '', $this->session->userdata("roleid"), array(), array(), '', 'role_header_action');
                            }
                            if ($this->session->userdata('roleid') == '52') {
                                $parentitsId = $this->session->userdata('itsId');
                                $students = $this->master->getStudentAll("(tblstudents.fatheritsId=$parentitsId or tblstudents.motheristId=$parentitsId) and status=1 and alumni=0 and tblacademicyear.isCurrent=1");

                                echo render_dropdown('student_header_action', $students, array('studentitsId', array('fullName')), '', $this->session->userdata("studentitsId"), array(), array(), '', 'student_header_action');
                            }
                            ?>
                        </div>
                        
                        
                    </div>
                    
                    <!-- END RESPONSIVE MENU TOGGLER -->
                    <!-- BEGIN RESPONSIVE MENU TOGGLER -->
                    <a href="javascript:;" class="menu-toggler responsive-toggler" data-toggle="collapse" data-target=".navbar-collapse">
                        <span></span>
                    </a>
                    <!-- END RESPONSIVE MENU TOGGLER -->
                    <!-- BEGIN TOP NAVIGATION MENU -->
                    
                    
                    <div class="top-menu">
                        <ul class="nav navbar-nav pull-right">
                            <!-- BEGIN NOTIFICATION DROPDOWN -->
                            <!-- DOC: Apply "dropdown-dark" class after "dropdown-extended" to change the dropdown styte -->
                            <!-- DOC: Apply "dropdown-hoverable" class after below "dropdown" and remove data-toggle="dropdown" data-hover="dropdown" data-close-others="true" attributes to enable hover dropdown mode -->
                            <!-- DOC: Remove "dropdown-hoverable" and add data-toggle="dropdown" data-hover="dropdown" data-close-others="true" attributes to the below A element with dropdown-toggle class -->
                      <?php if($this->session->userdata('loginflag')!="")
                            {?>
                            <li>
   <div class="form-group form-md-line-input form-md-floating-label">
       <a href="<?php echo base_url('authentication/loginassuperadmin/')?>"><button type="button" class="btn blue blue_login"><i class="fa fa-arrow-left" aria-hidden="true"></i>
            Superadmin Dashboard</button></a>
                    </div>
                        </li>
                            <?php } ?>
                            <li class="dropdown dropdown-extended dropdown-notification" id="header_notification_bar">

                                <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                    <i class="icon-bell"></i>
                                    <?php
                                    $pndata = getUnreadMessage();
                                    if (!empty($pndata) && $pndata->count > 0) {
                                        ?> <span class="badge badge-default"><?php echo $pndata->count; ?> </span>   
                                    <?php } ?>
                                </a>

                                <ul class="dropdown-menu">
                                    <?php
                                    if (!empty($pndata) && $pndata->count > 0) {
                                        ?>
                                        <li class="external">
                                            <h3>
                                                <span class="bold"><?php echo $pndata->count; ?> pending</span> notifications</h3>
                                            <a href="<?php echo base_url('backend/dashboard/allnotification') ?>">view all</a>
                                        </li>
                                    <?php } ?>
                                    <li>
                                        <ul class="dropdown-menu-list scroller" style="height: 250px;" data-handle-color="#637283">
                                            <?php
                                            $notification = pushNotification(5);
                                               
                                            foreach ($notification as $value) {
                                                ?>
                                                <li>
                                                    <a href="<?php echo base_url('backend/dashboard/allnotification') ?>">
                                                        <span class="time"><?php echo $time = time_elapsed_string($value->createdate); ?></span>
                                                        <span class="details">
                                                            <span class="label label-sm label-icon label-warning">
                                                                <i class="fa fa-bell-o"></i>
                                                            </span> <?php echo (strlen($time) < 5) ? substr($value->title, 0, 23) : substr($value->title, 0, 18); ?>... 
                                                        </span>
                                                    </a>
                                                </li>
                                                <?php
                                            }
                                            if (count($notification) > 4) {
                                                ?>
                                                <div style="text-align: center; padding: 8px">
                                                    <a href="<?php echo base_url('backend/dashboard/allnotification') ?>">view all</a>
                                                </div>
                                            <?php }
                                            ?> 
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- END TODO DROPDOWN -->
                            <!-- BEGIN USER LOGIN DROPDOWN -->
                            <!-- DOC: Apply "dropdown-dark" class after below "dropdown-extended" to change the dropdown styte -->
                            <?php
                            $getUser = $this->dbhandle->get_whereall('tblusers', array('userid' => $this->session->userdata("userid")));
//                            if (!empty($getUser) && $getUser->getphotofromits == "1") {
//                                $profile_pic = "https://www.idaramsb.net/newidara/assets/img/itsphoto.php?itsid=$getUser->itsId";
//                            } else
                                
                                if (!empty($getUser) && $getUser->profilePic != "") {
                                $profile_pic = base_url('uploads/users/') . $getUser->profilePic;
                            } else {
                                $profile_pic = base_url('uploads/users/') . "user_img.jpg";
                            }
                            ?>
                            <li class="dropdown dropdown-user">
                                <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                    <img alt="" class="img-circle" src="<?php echo $profile_pic; ?>" />
                                    <span class="username username-hide-on-mobile"> <?php if ($this->session->userdata('fullname')) echo ucfirst($this->session->userdata('fullname')); ?> </span>
                                    <i class="fa fa-angle-down"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-default">
                                    <li>
                                        <a href="<?php echo base_url("backend/dashboard/updateProfile"); ?>">
                                            <i class="icon-user"></i> My Profile </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url("authentication/logout"); ?>">
                                            <i class="icon-key"></i> Log Out </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <!-- END TOP NAVIGATION MENU -->
                </div>
                <!-- END HEADER INNER -->
            </div>
            <!-- END HEADER -->
            <!-- BEGIN HEADER & CONTENT DIVIDER -->
            <div class="clearfix"> </div>
            <div id="container"></div>
            <!-- END HEADER & CONTENT DIVIDER -->
            <!-- BEGIN CONTAINER -->
            <div class="page-container">
                <!-- BEGIN CONTENT -->
                <div class="page-content-wrapper">