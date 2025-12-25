<table class="table table-striped table-bordered table-hover listtable" id="ajax_sample2">
    <thead>
        <tr>
            <th><?php echo _l('srno'); ?></th>
            <th>Class</th>
            <th>Division</th>
            <?php foreach ($idarasubjects as $subjects) {
                echo '<th>' . $subjects->subjectname . '</th>';
            } ?>


        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $classname = '';
        $division = '';
        $subject = '';
        $row = '';
        $noofsubjects = count($idarasubjects);

        foreach ($classdata as $classes) {

            $columno = '';
            $row = $row . '<tr>';
            $i++;
            $classname = $classes->className;
            $division = $classes->divisionName;
            $row = $row . '<td>' . $i . '</td><td>' . $classname . '</td><td>' . $division . '</td>';
            foreach ($idarasubjects as $subjected) {
                $columno = $columno . '<td>';
                foreach ($coursedata as $course) {
                    if ($classes->classid == $course->classid && $classes->divisionid == $course->divisionid && $subjected->subjectid == $course->subjectId) {
                        if($course->chaptersdone != 0 && $course->chapters != 0){
                        $perc = round(($course->chaptersdone / $course->chapters) * 100, 1);
                        }
                        else{
                            $perc = 0;
                        }
                        $columno = $columno . '<a href="#" onclick="tdclick(\'' . $course->subjectId . '\',\'' . $course->classid . '\', \'' . $course->academicyear . '\', \'' . $course->divisionid . '\' )">' . $perc . '%</a>';
                        break;
                    }
                }
                $columno = $columno . '</td>';
            }
            $row = $row . $columno . "</tr>";
        }

        echo $row;
        ?>
    </tbody>
</table>