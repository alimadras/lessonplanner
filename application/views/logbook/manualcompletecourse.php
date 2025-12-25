<?php

?>
<div class="row" style="margin-top:10px;margin-bottom:20px">
<div class="col-sm-4">
        Chapter began on
        <input type="date" class="form-control m-input" id="startdate" required></textarea>
    </div>    
<div class="col-sm-4">
        Chapter was completed on
        <input type="date" class="form-control m-input" id="endate" required></textarea>
    </div>
    <div class="col-sm-4">
        Periods it took to complete the chapter<br>
        <input type="number" class="form-control m-input" id="periods" required></textarea>
    </div>
</div>
<div class="row" style="margin-top:10px;margin-bottom:20px">
    <input type="hidden" id="academicyear1" value="<?php echo $academicyear; ?>">
    <input type="hidden" id="classid1" value="<?php echo $classid; ?>">
    <input type="hidden" id="divisionid1" value="<?php echo $divisionid; ?>">
    <input type="hidden" id="subjectid1" value="<?php echo $subjectid; ?>">
    <input type="hidden" id="chapterid1" value="<?php echo $chapterid; ?>">
    <div class="col-sm-12">Remarks:<br>
        <select class="form-control m-input" id="remarks" required>
            <option value="Logs were maintained physically as module was still not developed">Logs were maintained physically as module was still not developed</option>
            <option value="Chapter completed, but forgot to log chapter in logbook">Chapter completed, but forgot to log chapter in logbook</option>
            <option value="Divisions were merged for this chapter. Logbook was filled for other division">Divisions were merged for this chapter. Logbook was filled for other division</option>
            <option value="The syllabus was officially curtailed and this chapter was omitted">The syllabus was officially curtailed and this chapter was omitted</option>
            <option value="Chapter will not be taught this year">Chapter will not be taught this year</option>
        </select>
    </div>
</div>


<script>

</script>