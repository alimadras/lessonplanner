<!-- BEGIN SIDEBAR -->
<div class="page-sidebar-wrapper">
    <!-- BEGIN SIDEBAR -->
    <!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
    <!-- DOC: Change data-auto-speed="200" to adjust the sub menu slide up/down speed -->
    <div class="page-sidebar navbar-collapse collapse top-menu">
        <ul id="side-menu" class="page-sidebar-menu  page-header-fixed page-sidebar-menu-light " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
            <!-- DOC: To remove the sidebar toggler from the sidebar you just need to completely remove the below "sidebar-toggler-wrapper" LI element -->
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
            <li class="sidebar-toggler-wrapper hide">
                <div class="sidebar-toggler">
                    <span></span>
                </div>
            </li>
            <?php
            $indian = 0;
            $schoolid = $this->session->userdata('schoolId');
            $menu_active = $this->db->where('status', 1)->where('parent_menu_id', '0')->order_by('name', 'ASC')->get('tblmenus')->result();
            foreach ($menu_active as $item) {

                if (isset($item->permission) && !empty($item->permission)) {
                    if (!has_permission($item->permission)) {
                        continue;
                    }
                }

                $submenu = false;
                $remove_main_menu = false;
                $url = '';
                if ($item->has_children) {
                    // echo $item->id;
                    $submenu = true;
                    $total_sub_items_removed = 0;
                    $submenus = $this->db->where('status', '1')->where('parent_menu_id', $item->id)->get('tblmenus')->result();
                    foreach ($submenus as $_sub_menu_check) {
                        if (isset($_sub_menu_check->permission) && !empty($_sub_menu_check->permission)) {
                            if (!has_permission($_sub_menu_check->permission)) {
                                $total_sub_items_removed++;
                            }
                        }
                    }
                    if ($total_sub_items_removed == count($submenus)) {
                        $submenu = false;
                        $remove_main_menu = true;
                    }
                } else {
                    // child items removed
                    if ($item->url == '#') {
                        continue;
                    }
                    $url = $item->url;
                }
                if ($remove_main_menu == true) {
                    continue;
                }

                $name = _l($item->name);
                if (strpos($name, 'translate_not_found') !== false) {
                    $name = $item->name;
                }
                $url = $item->url;
                if (!_startsWith($url, 'http://')) {
                    $url = base_url($url);
                }
                if ($item->id == 286 || $item->id == 287 || $item->id == 289 || $item->id == 291  || $item->id == 292 || $item->id == 296) { //for goal management, hifz ul quran, tarbiyat
                    $itsid = $this->session->userdata('itsId');
                    $url = $item->url . $itsid;
                }
                if ($item->id == 304) {
                    $itsid = $this->session->userdata('itsId');
                    $itsidb = base64_encode($itsid . '1405');
                    $url = $item->url . $itsidb;
                }


            ?>

                <li class="nav-item <?php if ($MenuTitle == $name) {
                                        echo "active";
                                    } ?>">
                    <a href="<?php echo $url; ?>" class="nav-link nav-toggle">
                        <!--<i class="icon-diamond"></i>-->
                        <?php if (!empty($item->icon)) { ?>
                            <i class="<?php echo $item->icon; ?>"></i>
                        <?php } ?>
                        <span class="title"><?php echo $name; ?></span>
                        <?php if ($submenu == true) { ?>
                            <span class="arrow"></span>
                        <?php } ?>

                    </a>
                    <?php if ($item->has_children == 1) { ?>
                        <ul class="sub-menu">
                            <?php
                            foreach ($submenus as $submenu) {
                                if (isset($submenu->permission) && !empty($submenu->permission)) {
                                    if (!has_permission($submenu->permission)) {
                                        continue;
                                    }
                                }

                                $name = _l($submenu->name);
                                if (strpos($name, 'translate_not_found') !== false) {
                                    $name = $submenu->name;
                                }

                                $url = $submenu->url;
                                if (!_startsWith($url, 'http://')) {
                                    $url = base_url($url);
                                }

                                //scholarship, medical and milaak for indians only
                                if ($submenu->id == 317 || $submenu->id == 319 || $submenu->id == 318) {
                                    if ($indian == 1) {
                            ?>
                                        <li class="nav-item <?php if (isset($SubmenuTitle) && $SubmenuTitle == $name) {
                                                                echo "active";
                                                            } ?>">
                                            <a href="<?php echo $url; ?><?php //echo base_url("backend/mastersetting/assignClasses"); 
                                                                        ?>" class="nav-link">
                                                <?php if (!empty($submenu->icon)) { ?>
                                                    <i class="<?php echo $submenu->icon; ?>"></i>
                                                <?php } ?>
                                                <span class="title"><?php echo $name; ?></span>
                                            </a>
                                        </li>

                                    <?php
                                    }
                                } else {


                                    ?>

                                    <li class="nav-item <?php if (isset($SubmenuTitle) && $SubmenuTitle == $name) {
                                                            echo "active";
                                                        } ?>">
                                        <a href="<?php echo $url; ?><?php //echo base_url("backend/mastersetting/assignClasses"); 
                                                                    ?>" class="nav-link">
                                            <?php if (!empty($submenu->icon)) { ?>
                                                <i class="<?php echo $submenu->icon; ?>"></i>
                                            <?php } ?>
                                            <span class="title"><?php echo $name; ?></span>
                                        </a>
                                    </li>
                            <?php  }
                            } ?>
                        </ul>
                    <?php } ?>
                </li>
            <?php
            } ?>
        </ul>

        <!-- END SIDEBAR MENU -->
        <!-- END SIDEBAR MENU -->
    </div>
    <!-- END SIDEBAR -->
</div>
<!-- END SIDEBAR -->