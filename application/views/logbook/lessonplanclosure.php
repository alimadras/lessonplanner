<style>
    @font-face {
        font-family: 'Kanz-al-Marjaan';
        src: url('../fonts/Kanz-al-Marjaan.ttf');
    }

    .arabic2nd {
        font-family: 'Kanz-al-Marjaan' !important;
    }
</style>
<?php //var_dump($lessonplan);
?>
<div id="hider"><a href="#" onclick="hideshow();">Show Lesson Plan</a></div>
<div id="thetable">
    <div class="row">
        <div class="portlet-body form">
            <div class="portlet-body form">
                <div class="form-group m-form__group">
                    <div class="row">
                        <div class="col-lg-4 mr-1">
                            <label class="lbl_title"><?php echo _l('date'); ?> :
                                <span class="arabic2nd"><?php echo isset($lessonplan->lpdate) ? date("d-m-Y H:i", strtotime($lessonplan->lpdate)) : ""; ?></span> </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 mr-1">
                            <label class="lbl_title"><?php

                                                        echo _l('chapter'); ?> :</label>
                            <span class="arabic2nd"><?php echo isset($lessonplan->chapterName) ? $lessonplan->chapterName : ""; ?></span>
                        </div>
                        <div class="col-lg-3 mr-1">
                            <label class="lbl_title"><?php echo _l('subject'); ?> :</label>
                            <span class="arabic2nd"> <?php echo isset($lessonplan->subjectName) ? $lessonplan->subjectName : ""; ?> </span>
                        </div>
                        <div class="col-lg-3 mr-1">
                            <label class="lbl_title"><?php echo _l('class'); ?> :
                                <span class="arabic2nd"><?php echo isset($lessonplan->className) ? $lessonplan->className . " " . $lessonplan->divisionName : ""; ?></span> </label>
                        </div>
                        <div class="col-lg-3 mr-1">
                            <label class="lbl_title"><?php echo _l('deliveryvenue'); ?> :
                                <span class="arabic2nd"><?php echo isset($lessonplan->deliveryVenue) ? $lessonplan->deliveryVenue : ""; ?></span> </label>
                        </div>
                    </div>
                    <br />
                    <?php if ($lessonplan->secondstep == 2) { ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <embed src="<?php echo base_url("uploads/lessonplanner/secondstep/") . $lessonplan->pdfName; ?>" type="application/pdf" width="100%" height="680" style="margin-top: 10px;">
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="heading_info"><?php echo _l('revision'); ?></h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 mr-1">
                                <label><b><?php echo _l('revision'); ?> :</b>
                                    <span class="arabic2nd"><?php echo $lessonplan->revision; ?></span> </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="heading_info"><?php echo _l('object_outcomes'); ?></h4>
                            </div>
                        </div>
                        <?php
                        $object = unserialize($lessonplan->outcomes);
                        $outcomeType = unserialize($lessonplan->outcomeType);
                        if (!empty($object)) {
                            $i = 0;
                            foreach ($object as $obj) {
                                if (isset($outcomeType[$i])) $out = $outcomeType[$i];
                                else $out = "";
                        ?>
                                <div class="row">
                                    <div class="col-lg-6 mr-1">
                                        <label><b><?php echo _l('outcomes'); ?> :</b></label>
                                        <span class="arabic2nd"><?php echo $obj; ?> </span>
                                    </div>
                                    <div class="col-lg-6 mr-1">
                                        <label><b><?php echo _l('type'); ?> : </b></label>
                                        <span class="arabic2nd"><?php echo $out; ?> </span>
                                    </div>
                                </div>
                        <?php
                                $i++;
                            }
                        }
                        ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="heading_info"><?php echo _l('resources'); ?></h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mr-1">
                                <label><b><?php echo _l('resourcesRequired'); ?> :</b>
                                    <span class="arabic2nd"><?php echo $lessonplan->resourcesRequired; ?></span> </label>
                            </div>
                            <div class="col-lg-12 mr-1">
                                <label><b><?php echo _l('teachingAids'); ?> :</b>
                                    <span class="arabic2nd"><?php echo $lessonplan->teachingAids; ?></span> </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="heading_info"><?php echo _l('lesson_concept'); ?></h4>
                            </div>
                        </div>
                        <br />
                        <?php
                        $critical_str = $major_str = $minor_str = '';
                        $critical = unserialize($lessonplan->critical);
                        if (!empty($critical)) {
                            $critical_str = implode(",", $critical);
                        }
                        $major = unserialize($lessonplan->major);
                        if (!empty($major)) {
                            $major_str = implode(",", $major);
                        }
                        $minor = unserialize($lessonplan->minor);
                        if (!empty($minor)) {
                            $minor_str = implode(",", $minor);
                        }
                        ?>
                        <div class="row">
                            <div class="col-lg-12 mr-1">
                                <label> <b><?php echo _l('critical'); ?> : </b> </label>
                                <span class="arabic2nd"><?php echo $critical_str; ?></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mr-1">
                                <label> <b><?php echo _l('major'); ?> : </b></label>
                                <span class="arabic2nd"> <?php echo $major_str; ?> </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mr-1">
                                <label> <b><?php echo _l('minor'); ?> : </b></label>
                                <span class="arabic2nd"> <?php echo $minor_str; ?> </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="heading_info"><?php echo _l('multipleintelligence'); ?></h4>
                            </div>
                        </div>
                        <?php
                        $intelligence_str = "";
                        $intelligence = unserialize($lessonplan->multipleIntelligence);
                        if (!empty($lessonplan) && $lessonplan->multipleIntelligence != "") {
                            $inteligence = unserialize($lessonplan->multipleIntelligence);
                        }
                        ?>
                        <div class="row">
                            <div class="col-lg-12 mr-1">
                                <label><?php echo $intelligence_str; ?></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mr-1">
                                <label><b><?php echo _l('misheets'); ?> : </b><a href="<?php echo base_url("uploads/lessonplanner/misheet/") . $lessonplan->miSheets; ?>" download="<?php echo  $lessonplan->miSheets; ?>"><?php echo $lessonplan->miSheets; ?></a></label>
                            </div>
                        </div>
                        <?php
                        if ($lessonplan->secondstep == 1) {
                        ?>
                            <div class="row">
                                <div class="col-lg-12 mr-1">
                                    <label><b><?php echo _l('2ndstep'); ?> : </b><a href="<?php echo base_url("uploads/lessonplanner/secondstep/") . $lessonplan->pdfName; ?>" download="<?php echo  $lessonplan->pdfName; ?>"><?php echo $lessonplan->pdfName; ?></a></label>
                                </div>
                            </div>
                        <?php } ?>
                </div>
            </div>
            <?php
                        if ($lessonplan->secondstep == 0) {
            ?>
                <table class="table table-striped table-bordered table-hover arabic2nd" id="sample2">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th width='20%'><?php echo _l('instructional_design'); ?></th>
                            <th width='65%'><?php echo _l('description'); ?></th>
                            <th width='15%'><?php echo _l('time_minutes'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $h = 1;
                            foreach ($lessonheadings as $headings) {
                                $designdata = $this->dbhandle->get_whereall('tbllessonplandesign', array('lessonId' => $lessonid));
                        ?>
                            <tr>
                                <td><?php echo $h++; ?></td>
                                <td><?php echo ucfirst($headings->heading); ?> </td>
                                <td><?php
                                    $head = $headings->heading . "Description";
                                    $headtime = $headings->heading . "Time";
                                    $description = isset($designdata->$head) ? $designdata->$head : "";
                                    $time = isset($designdata->$headtime) ? $designdata->$headtime : "";
                                    echo $description;
                                    ?>
                                <td>
                                    <?php
                                    echo $time;
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
        <?php }
                    }
                    $data = array(
                        'name' => 'lessonId',
                        'type' => 'hidden',
                        'value' => $lessonid
                    );
                    echo form_input($data);
                    $getfeedback = $this->dbhandle->get_whereall('tbllessonfeedbaack', array('lessonid' => $lessonid));
                    // _pa($getfeedback);
        ?>
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading_info"><?php echo _l('add_material'); ?></h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 mr-1">
                <label><b><?php echo _l('add_material'); ?> : </b><a href="<?php echo base_url("uploads/lessonplanner/secondstep/") . $lessonplan->materialFile; ?>" download="<?php echo  $lessonplan->materialFile; ?>"><?php echo $lessonplan->materialFile; ?></a></label>
            </div>
        </div>

        <?php if (!empty($getfeedback->masoolFeedback)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading_info"><?php echo _l('masoolfeedback'); ?></h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 mr-1 arabic2nd">
                    <?php
                    $masoolfeedback = isset($getfeedback->masoolFeedback) ? $getfeedback->masoolFeedback : "";
                    echo $masoolfeedback;
                    ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($getfeedback->hodFeedback)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading_info"><?php echo _l('hodfeedback'); ?></h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 mr-1">
                    <?php
                    $hodfeedback = isset($getfeedback->hodFeedback) ? $getfeedback->hodFeedback : "";
                    echo $hodfeedback;
                    ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($getfeedback->hosFeedback)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading_info"><?php echo _l('hosfeedback'); ?></h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 mr-1">
                    <?php
                    $hosfeedback = isset($getfeedback->hosFeedback) ? $getfeedback->hosFeedback : "";
                    echo $hodfeedback;
                    ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($getfeedback->principalFeedback)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading_info"><?php echo _l('principalfeedback'); ?></h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 mr-1">
                    <?php
                    $principalfeedback = isset($getfeedback->principalFeedback) ? $getfeedback->principalFeedback : "";
                    echo $principalfeedback;
                    ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($getfeedback->viceprincipalFeedback)) { ?>
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading_info"><?php echo _l('viceprincipalfeedback'); ?></h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 mr-1">
                    <?php
                    $viceprincipalfeedback = isset($getfeedback->viceprincipalFeedback) ? $getfeedback->viceprincipalFeedback : "";
                    echo $viceprincipalfeedback
                    ?>
                </div>
            </div>
        <?php } ?>

        </div>
    </div>
</div>
<form class="m-form" id="sub-form1" action="<?php echo base_url('backend/lessonplanner/closelessonplan') ?>" method="post">
    <input type="hidden" name="lessonplanid" value="<?php echo $lessonid; ?>">
    <input type="hidden" name="textbookid" value="<?php echo $lessonplan->textbookId; ?>">
    <input type="hidden" name="chapterid" value="<?php echo $lessonplan->chapterId; ?>">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="heading_info"><?php echo _l('assessmentOfStudent'); ?></h4>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 mr-1">
            <?php
            $aos = isset($lessonplanclosure->aos) ? $lessonplanclosure->aos : "";
            $data = array(
                'name' => "aos",
                'id' => 'aos',
                'value' => $aos,
                'class' => 'form-control description arabic2nd',
                'rows' => '3',
                'cols' => '10',
            );
            echo form_textarea($data);
            ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <h4 class="heading_info"><?php echo _l('evaluationOfSelf'); ?></h4>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 mr-1">
            <?php
            $eos = isset($lessonplanclosure->eos) ? $lessonplanclosure->eos : "";
            $data = array(
                'name' => "eos",
                'id' => 'eos',
                'value' => $eos,
                'class' => 'form-control description arabic2nd',
                'rows' => '3',
                'cols' => '10',
            );
            echo form_textarea($data);
            ?>
        </div>
    </div>
</form>
<script>
    $("#thetable").hide();

    function submitclosure() {
        
        $("#sub-form1").submit();
    }

    function hideshow() {
        $("#thetable").toggle();
    }

    function ldir(dir) {
        $('.arabic2nd').attr("dir", dir);
    }
    ldir('rtl');
</script>