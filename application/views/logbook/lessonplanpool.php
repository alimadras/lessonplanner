<style>
    .arabicfont {
        font-family: 'Kanz-al-Marjaan' !important;
        direction: rtl;
        font-size: 18px !important;
    }

    .text_centre {
        text-align: center;
    }

    th {
        text-align: center;
    }
</style>
<div class="page-content">
    <div class="mr-auto navbar-box">
        <ul class="dash-navbar nav-direction-col">
            <li><a href="<?php echo base_url('backend/logbook/lessonplanpool') ?>"> Lesson Plan Pool</a></li>
            <?php
            $roleslug = $this->session->userdata('role_slug');
            $teacher = getteacher();
            if (!in_array($roleslug, $teacher)) {
            ?>
                <!-- <li><a href="<?php //echo base_url('backend/logbook/printlog') 
                                    ?>"> <?php //echo _l('print'); 
                                            ?></a></li> -->
            <?php } ?>
        </ul>
    </div>
    <?php include_once(APPPATH . 'html/includes/alerts.php'); ?>
    <div class="row">
        <div class="col-md-12 ">
            <div class="portlet box red">
                <div class="portlet-title portlet-title-list">
                    <div class="caption">
                        Lesson Plan Pool
                    </div>
                    <div class="tools"></div>
                </div>
                <div class="portlet-body forty-seven">
                    <?php if (isset($totalsubjects)) { ?>
                        <table id="thetable">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Subject</th>
                                    <th>Textbooks</th>
                                    <th>Chapters</th>
                                    <th>Lesson Plans</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                foreach ($totalsubjects as $subjects) {
                                    $i++;
                                    $editbtn = '<a class="edit" href="' . base_url('backend/logbook/lessonplanpool/subject/' . base64_encode($subjects->subjectid)) . '"><i class="fa fa-plus"></i><i class="fa fa-plus"></i></a>';
                                ?>
                                    <tr>
                                        <td class="text_centre"><?php echo $i; ?></td>
                                        <td class="text_centre"><?php echo $subjects->subjectname; ?></td>
                                        <td class="text_centre"><?php echo $subjects->books; ?></td>
                                        <td class="text_centre"><?php echo $subjects->chapters; ?></td>
                                        <td class="text_centre"><?php echo $subjects->lessonplans; ?></td>
                                        <td class="text_centre"><?php echo $editbtn ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php   } ?>
                    <?php if (isset($totalbooks)) { ?>
                        <table id="thetable">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Book</th>
                                    <th>Class</th>
                                    <th>Chapters</th>
                                    <th>Lesson Plans</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                foreach ($totalbooks as $books) {
                                    $i++;
                                    $editbtn = '<a class="edit" href="' . base_url('backend/logbook/lessonplanpool/book/' . base64_encode($books->itextbookid)) . '"><i class="fa fa-plus"></i><i class="fa fa-plus"></i></a>';
                                ?>
                                    <tr>
                                        <td class="text_centre"><?php echo $i; ?></td>
                                        <td class="text_centre"><?php echo $books->ibookname; ?></td>
                                        <td class="text_centre"><?php echo $books->classname; ?></td>
                                        <td class="text_centre"><?php echo $books->chapters; ?></td>
                                        <td class="text_centre"><?php echo $books->lessonplans; ?></td>
                                        <td class="text_centre"><?php echo $editbtn ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php   } ?>
                    <?php if (isset($totalchapters)) { ?>
                        <table id="thetable">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Chapter</th>
                                    <th>Lesson Plans</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                foreach ($totalchapters as $chapters) {
                                    $i++;
                                    $editbtn = '<a class="edit" href="' . base_url('backend/logbook/lessonplanpool/chapter/' . base64_encode($chapters->ichapterid)) . '"><i class="fa fa-plus"></i><i class="fa fa-plus"></i></a>';
                                ?>
                                    <tr>
                                        <td class="text_centre"><?php echo $i; ?></td>
                                        <td <?php if (preg_match('/\p{Arabic}/u', $chapters->ichaptername)) {
                                                echo "class='arabicfont'";
                                            }
                                            ?>><?php echo $chapters->ichaptername; ?></td>
                                        <td class="text_centre"><?php echo $chapters->lessonplans; ?></td>
                                        <td class="text_centre"><?php echo $editbtn ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php   } ?>
                    <?php if (isset($totallessons)) { ?>
                        <table id="thetable">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Chapter</th>
                                    <th>Date of Plan</th>
                                    <th>Rating</th>
                                    <th>Centre</th>
                                    <th>By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                foreach ($totallessons as $lessons) {
                                    $i++;
                                    $editbtn = '<a class="view edit" href="javascript:void(0);" data-id="' . $lessons->lessonId . '"><i class="fa fa-eye"></i><i class="fa fa-eye"></i></a>';
                                ?>
                                    <tr>
                                        <td class="text_centre"><?php echo $i; ?></td>
                                        <td class=<?php if (preg_match('/\p{Arabic}/u', $lessons->ichaptername)) {
                                                        echo "arabicfont";
                                                    }
                                                    ?>><?php echo $lessons->ichaptername; ?></td>
                                        <td class="text_centre"><?php echo date('d-M-Y', strtotime($lessons->createdDate)); ?>
                                        </td>
                                        <td class="text_centre"><?php echo $lessons->lprating; ?></td>
                                        <td class="text_centre"><?php echo $lessons->schoolNameforIts; ?></td>
                                        <td class="text_centre"><?php echo $lessons->fullName; ?></td>
                                        <td class="text_centre"><?php echo $editbtn ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php   } ?>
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
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="submit" id="assub" class="btn btn-primary"><?php echo _l("approve"); ?><p><i class="fa fa-check"></i></p></button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo _l("cancel"); ?><p><i class="fa fa-times"></i></p></button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        var table = $(' #thetable').DataTable({
            "pageLength": 50
        });
        $(document).on('click', '.view', function() {
            var lessonplanid = $(this).attr('data-id');
            $.ajax({
                method: 'post',
                url: '<?php echo base_url('backend/mastersetting/getlessonplan') ?>',
                data: {
                    lessonplanid: lessonplanid
                },
                success: function(res) {
                    $('.modal-content').html(res);
                    $('#studentInfo').modal('show');
                },
            });
        });
    });
</script>