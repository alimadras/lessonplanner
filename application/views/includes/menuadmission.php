<!-- BEGIN SIDEBAR -->
<div class="page-sidebar-wrapper">
    <!-- BEGIN SIDEBAR -->
    <!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
    <!-- DOC: Change data-auto-speed="200" to adjust the sub menu slide up/down speed -->
    <div class="page-sidebar navbar-collapse collapse top-menu">
        <?php

        $link = explode("/", $_SERVER['REQUEST_URI']);

        $active = "";
        if ($link[2] == "getstudentstatus") { ?>
        <ul id="side-menu" class="page-sidebar-menu  page-header-fixed page-sidebar-menu-light "
            data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
            <li class="nav-item ">
                <a href="<?= base_url('admission/admissionForm') ?>" class="nav-link"><i class="fafa-book"></i><span
                        class="title">Admission Form</span></a>
            </li>
            <li class="nav-item active">
                <a href="<?= base_url('admission/getstudentstatus') ?>" class="nav-link"><i class="fafa-book"></i><span
                        class="title">Application Status</span></a>
            </li>

        </ul>
        <?php
        } elseif ($link[2] == "admissionForm") { ?>
        <ul id="side-menu" class="page-sidebar-menu  page-header-fixed page-sidebar-menu-light "
            data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
            <li class="nav-item active">
                <a href="<?= base_url('admission/admissionForm') ?>" class="nav-link"><i class="fafa-book"></i><span
                        class="title">Admission Form</span></a>
            </li>
            <li class="nav-item ">
                <a href="<?= base_url('admission/getstudentstatus') ?>" class="nav-link"><i class="fafa-book"></i><span
                        class="title">Application Status</span></a>
            </li>
        </ul>
        <?php
        }
        ?>


        <!-- END SIDEBAR MENU -->
        <!-- END SIDEBAR MENU -->
    </div>
    <!-- END SIDEBAR -->
</div>
<!-- END SIDEBAR -->