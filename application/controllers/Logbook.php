<?php
defined('BASEPATH') or exit('No direct script access allowed');
// error_reporting(-1);
// ini_set('display_errors', 1);
class Logbook extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        _check_login();
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        $this->academicYear = $this->session->userdata('iyearid');
        $this->userid = $this->session->userdata('userid');
        $this->allclasses = "0";
    }

    /* Teacher Log Book */

    public function logbook($id = '')
    {



        //     $sqlquery = "select aa.day,aa.fromtime,aa.totime,
        //     if(aa.teacherid is null,j.itsid,aa.teacherid)teacherid,
        //     if(aa.subjectId is null,j.subjectId,aa.subjectId)subjectid,
        //     if(aa.subjectName is null,j.subjectName,aa.subjectName)subjectname,
        //     if(aa.classId is null,j.classId,aa.classId)classid,
        //     if(aa.className is null,j.className,aa.className)classname,
        //     if(aa.divId is null,j.divisionId,aa.divId)divid,
        //     if(aa.divisionName is null,j.divisionName,aa.divisionName)divisionName,
        //     if(aa.schoolid is null,j.schoolid,aa.schoolid)schoolid,
        //     if(aa.academicyear is null,j.academicyear,aa.academicyear)academicyear,
        //     if(aa.periodNo is null,j.periodNo,aa.periodNo)periodNo,
        //     j.logid,j.textbookid,j.chapterid,j.teachingaids,j.date,j.comment,j.approve
        //     from (select a.day,a.periodNo,a.teacherid,a.subjectId,i.subjectName,b.classId,f.className,b.divId,h.divisionName,c.fromtime,c.totime,d.schoolid,d.academicYear from tbltimetableassign a join tblmastertimetable b on a.day = b.day and a.periodNo = b.periodNo and a.teacherId = b.teacherId join tblscheduleperiods c on a.periodno = c.periodNo join tblschedule d on c.scheduleId = d.scheduleId and b.classId = d.classId join tblassignsubjects e on a.subjectId = e.assignsubjectId join tblsubjects i on e.subjectId = i.subjectId join tblclass f on b.classId = f.classId join tblassigndivisions g on b.divId = g.assigndivisionId join tbldivision h on g.divisionId = h.divsid where d.schoolId = 2 and d.academicyear = 688 and a.teacherid = 40438037 and a.day = 5)aa
        //     left join (select a.*,i.subjectName,f.className,h.divisionName from tbllogbook a join tblassignsubjects e on a.subjectId = e.assignsubjectId join tblsubjects i on e.subjectId = i.subjectId join tblclass f on a.classId = f.classId join tblassigndivisions g on a.divisionId = g.assigndivisionId join tbldivision h on g.divisionId = h.divsid where a.schoolId = 2 and a.academicYear = 688 and a.itsId = 40438037 and a.date = '05-09-2022')j on aa.teacherid = j.itsId and aa.subjectId = j.subjectId and aa.classid = j.classId and aa.divId = j.divisionId and aa.schoolId = j.schoolId and aa.academicYear = j.academicYear and aa.periodNo = j.periodNo order by periodno;";

        //     $entrydata = $this->db->query($sqlquery)->result();

        // foreach ($entrydata as $entry) {
        //     $itsid = $entry->UserId;

        // }
        if ($this->input->post('logidapprove')) {
            $dataarray = array(
                'approve' => 2
            );
            $this->dbhandle->updateData('tbllogbook', $dataarray, array('logId' => $this->input->post('logidapprove')));
        } else {
            $data['MenuTitle'] = _l('lessonplanner');
            $data['SubmenuTitle'] = _l('logbook');
            $data['title'] = "Log Book";
            $data['page'] = 'logbook/logbook';
            $this->load->view('includes/template', $data);
        }
    }

    public function gettimetableandlogbook()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        $this->academicYear = $this->session->userdata('iyearid');
        $schoolid =  $this->schoolId;
        $academicyear =  $this->academicYear == '' ? 0 : $this->academicYear;
        $teacherid =  $this->itsId;
        $dow = $this->input->post('dow');
        $cdate = $this->input->post('cdate');
        $sqlquery = "select a.day,a.periodNo,a.teacherid,a.subjectId,e.subjectname subjectName,b.classId,e.classname className,e.divisionid divId,e.divisionname divisionName,c.fromtime,c.totime,d.schoolid,d.academicYear,j.id exempt,c.scheduleid from tbltimetableassign a join (select * from tbltimetable where status = 1) b on a.tid = b.tid join tblscheduleperiods c on a.periodno = c.periodNo and b.scheduleid = c.scheduleid join tblschedule d on c.scheduleId = d.scheduleId and b.classId = d.classId join tblmapsubjects e on a.subjectId = e.subjectid join tblsubjects i on e.subjectId = i.subjectId left join tblexemptfromlp j on e.subjectid = j.subjectid join tblclass f on e.classid = f.classId where d.schoolId = " . $schoolid . " and d.academicyear = " . $academicyear . " and a.teacherid = " . $teacherid . " and a.day = " . $dow . " group by b.tid,a.periodno";
        $timetabledata = $this->db->query($sqlquery)->result();
        // echo $this->db->last_query();
        $scheduleids = array();
        foreach ($timetabledata as $tt) {
            if (!in_array($tt->scheduleid, $scheduleids)) {
                array_push($scheduleids, $tt->scheduleid);
            }
        }
        if (count($scheduleids) > 0) {
            $schedules = implode(',', $scheduleids);
            $sqlquery3 = "select * from tblscheduleperiods where scheduleid in (" . $schedules . ") group by periodno order by periodno";
            $breakdata = $this->db->query($sqlquery3)->result();
            // echo $this->db->last_query();
        } else {
            $breakdata = '';
        }

        $sqlquery2 = "select a.*,s.subjectname subjectName,s.classname className,s.divisionname divisionName,j.ibookname bookname,k.ichaptername chaptername, l.lessonId, m.id exempt from tbllogbook a join tblmapsubjects s on a.subjectId = s.subjectid and a.classid = s.classid and a.divisionId = s.divisionid and a.itsid = " . $teacherid . " and a.academicYear = " . $academicyear . " left join tblexemptfromlp m on s.subjectid = m.subjectid join tblidaratextbooks j on a.textbookId = j.itextbookid join tblidarachapters k on a.chapterId = k.ichapterid left join tbllessonplan l on a.textbookId = l.textbookId and a.chapterId = l.chapterId and a.itsId = l.teacherItsid and a.academicYear = l.academicYear where a.date = '" . $cdate . "';";
        $logbookdata = $this->db->query($sqlquery2)->result();


        // echo $this->db->last_query();
        $data['timetabledata'] = $timetabledata;
        $data['logbookdata'] = $logbookdata;
        $data['breakdata'] = $breakdata;

        $this->load->view('logbook/gettimetableandlogbook', $data);
    }

    public function logentry()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata('itsId');
        $this->academicYear = $this->session->userdata('iyearid');
        $this->userid = $this->session->userdata('userid');
        // echo $this->db->last_query();
        if ($this->input->post()) {
            if ($this->input->post('classid')) {
                if ($this->input->post('logid') == 0) {
                    $dataarray = array(
                        'schoolId' => $this->schoolId,
                        'academicYear' => $this->academicYear,
                        'teacherId' => $this->userid,
                        'itsId' => $this->itsId,
                        'classId' => $this->input->post('classid'),
                        'divisionId' => $this->input->post('divisionid'),
                        'subjectId' => $this->input->post('subjectid'),
                        'textbookId' => $this->input->post('textbookid'),
                        'chapterId' => $this->input->post('chapterid'),
                        'teachingaids' => $this->input->post('teachingaids'),
                        'date' => $this->input->post('date'),
                        'periodNo' => $this->input->post('periodno'),
                        'comment' => $this->input->post('comment'),
                        'hos_comment' => '',
                        'principal_comment' => '',
                        'masool_comment' => '',
                        'viceprinci_comment' => '',
                        'approve' => 0,
                        'ipAddress' => $_SERVER['REMOTE_ADDR']
                    );
                    $this->db->insert('tbllogbook', $dataarray);

                    $logbookid = $this->db->insert_id();
                } else {
                    $dataarray = array(
                        'schoolId' => $this->schoolId,
                        'academicYear' => $this->academicYear,
                        'teacherId' => $this->userid,
                        'itsId' => $this->itsId,
                        'classId' => $this->input->post('classid'),
                        'divisionId' => $this->input->post('divisionid'),
                        'subjectId' => $this->input->post('subjectid'),
                        'textbookId' => $this->input->post('textbookid'),
                        'chapterId' => $this->input->post('chapterid'),
                        'teachingaids' => $this->input->post('teachingaids'),
                        'date' => $this->input->post('date'),
                        'periodNo' => $this->input->post('periodno'),
                        'comment' => $this->input->post('comment')
                    );

                    $this->db->update('tbllogbook', $dataarray, array('logId' => $this->input->post('logid')));
                }
            }
            if ($this->input->post('logmanaged')) {
                $dataarray = array(
                    'masool_comment' => $this->input->post('masoolcomment')
                );
                $this->dbhandle->update('tbllogbook', $dataarray, array('logId' => $this->input->post('logid')));
            }
            if ($this->input->post('deletelogid')) {
                $deletelogid = $this->input->post('deletelogid');
                $this->db->query("delete from tbllogbook where logid = " . $deletelogid);
            }
        }
        //get classes
        $classes = array();
        $sqlquery2 = "select * from tblmapsubjects s join tblmapteachers t on s.msid = t.msid where instituteid = " . $this->schoolId . " and teacherid = " . $this->itsId . " and yearid = " . $this->academicYear . ";";
        $classresult = $this->db->query($sqlquery2)->result();
        if (!empty($classresult)) {
            foreach ($classresult as $c) {
                $classes[$c->classid] = $c->classname;
            }
        }
        $data['gclasses'] = $classes;
        //send pno and date to page
        if ($this->input->post('pno')) {
            $data['pno'] = $this->input->post('pno');
            $data['cdate'] = $this->input->post('cdate');
            $ocdate = implode('-', array_reverse(explode('-', $data['cdate'])));
            $cdate = date("Y-m-d", strtotime($ocdate));
            $todaysdate = date('Y-m-d');
            if ($cdate <= $todaysdate) {
                $data['logmanage'] = 2;
            }

            $data['dow'] = $this->input->post('dow');
            $data['logid'] = $this->input->post('logid');
            if ($this->input->post('logmanage')) {
                $data['logmanage'] = $this->input->post('logmanage');
            }
            if ($this->input->post('logid') != '') {
                $sqlquery2 = "select a.*,a.classId classid, a.divisionId divisionid,a.subjectId subjectid,s.subjectname subjectName,s.classname className,s.divisionname divisionName,j.ibookname,k.ichaptername from tbllogbook a join tblmapsubjects s on a.subjectid = s.subjectid and a.classid = s.classid and a.divisionId = s.divisionid join tblidaratextbooks j on a.textbookId = j.itextbookid join tblidarachapters k on a.chapterId = k.ichapterid where a.logId = " . $this->input->post('logid');
                $data['logbookdata'] = $this->db->query($sqlquery2)->result();
                // echo $this->db->last_query();
            } else {
                // echo "this fired";
                $sqlquery = "select a.day,a.periodNo,a.teacherid,s.subjectid,s.subjectname,s.classid,s.classname,s.divisionid,s.divisionname,c.fromtime,c.totime,d.schoolid,d.academicYear from tbltimetableassign a join (select * from tbltimetable where status = 1) b on a.tid = b.tid join tblscheduleperiods c on a.periodno = c.periodNo and b.scheduleid = c.scheduleid join tblschedule d on c.scheduleId = d.scheduleId and b.classId = d.classId join tblmapsubjects s on b.classid = s.classid and b.divid = s.divisionid and s.instituteid = " . $this->schoolId . " where d.academicyear = " . $this->academicYear . " and a.teacherid = " . $this->itsId . " and a.day = " . $this->input->post('dow') . " and a.periodNo = " . $this->input->post('pno') . " group by b.tid,a.periodno;";

                // $sqlquery = "select a.day,a.periodNo,a.teacherid,i.subjectId,i.subjectName,f.classId,f.className,b.divId divisionId,h.divisionName,c.fromtime,c.totime,d.schoolid,d.academicYear from tbltimetableassign a join (select * from tbltimetable where status = 1) b on a.tid = b.tid join tblscheduleperiods c on a.periodno = c.periodNo and b.scheduleid = c.scheduleid join tblschedule d on c.scheduleId = d.scheduleId and b.classId = d.classId join tblassignsubjects e on a.subjectId = e.assignsubjectId join tblsubjects i on e.subjectId = i.subjectId join tblassignclasses k on k.assignclassId = b.classid and k.schoolid = d.schoolId join tblclass f on k.classId = f.classId join tblassigndivisions g on b.divId = g.assigndivisionId join tbldivision h on g.divisionId = h.divsid where d.schoolId = " . $this->schoolId . " and d.academicyear = " . $this->academicYear . " and a.teacherid = " . $this->itsId . " and a.day = " . $this->input->post('dow') . " and a.periodNo = " . $this->input->post('pno') . " group by b.tid,a.periodno";
                $data['logbookdata'] = $this->db->query($sqlquery)->result();
                // echo $this->db->last_query();
            }
        }

        $this->load->view('logbook/logentry', $data);
    }

    public function getlogdata()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        $this->academicYear = $this->session->userdata('iyearid');
        $this->userid = $this->session->userdata('userid');
        //get divisions
        if ($this->input->post('gfrom')) {
            if ($this->input->post('gfrom') == 'gclasses') {
                $sqlquery = "SELECT s.divisionid divid,s.divisionname divname FROM tblmapsubjects s join tblmapteachers t on s.msid = t.msid WHERE t.teacherid = " . $this->userid . " AND s.instituteid = " . $this->schoolId . " AND t.yearid = " . $this->academicYear . " and s.classid = " . $this->input->post('gdata');
                $divisiondata = $this->db->query($sqlquery)->result();
                $divisions = '';
                foreach ($divisiondata as $division) {
                    $divisions = $divisions . '<option value="' . $division->divid . '">' . $division->divname . '</option>';
                }
                echo $divisions;
            }
            //get subjects
            if ($this->input->post('gfrom') == 'gdivision') {
                $gdatastring = $this->input->post('gdata');
                $gdatarr = explode(',', $gdatastring);
                $sqlquery = "SELECT s.subjectid subjectId,s.subjectname subjectName FROM tblmapsubjects s join tblmapteachers t on s.msid = t.msid WHERE t.teacherid = " . $this->userid . " AND s.instituteid = " . $this->schoolId . " AND t.yearid = " . $this->academicYear . " and s.classid = " . $gdatarr[1] . " and s.divisionid = " . $gdatarr[0];
                $divisiondata = $this->db->query($sqlquery)->result();
                $divisions = '';
                foreach ($divisiondata as $division) {
                    $divisions = $divisions . '<option value="' . $division->subjectId . '">' . $division->subjectName . '</option>';
                }
                echo $sqlquery . $divisions;
            }

            //get textbooks
            if ($this->input->post('gfrom') == 'gsubject') {
                $gdatastring = $this->input->post('gdata');
                $gdatarr = explode(',', $gdatastring);
                $sqlquery = "select * from tblidaratextbooks where classid = " . $gdatarr[1] . " and subjectid = " . $gdatarr[0];
                $divisiondata = $this->db->query($sqlquery)->result();
                $divisions = '';
                foreach ($divisiondata as $division) {
                    $divisions = $divisions . '<option value="' . $division->itextbookid . '">' . $division->ibookname . '</option>';
                }
                echo $divisions;
            }

            //get chapters
            if ($this->input->post('gfrom') == 'gtextbook') {
                $sqlquery = "select * from tblidarachapters where ibookid = " . $this->input->post('gdata') . " order by chorder";
                $divisiondata = $this->db->query($sqlquery)->result();
                // echo $this->db->last_query();
                $divisions = '';
                foreach ($divisiondata as $division) {
                    $divisions = $divisions . '<option value="' . $division->ichapterid . '">' . $division->ichaptername . '</option>';
                }
                echo $divisions;
            }
        }
    }

    public function logbookManage()
    {
        if ($this->input->post('logidapprove')) {
            $dataarray = array(
                'approve' => 1
            );
            $this->db->update('tbllogbook', $dataarray, array('logId' => $this->input->post('logidapprove')));
        } else {
            $data['MenuTitle'] = _l('lessonplanner');
            $data['SubmenuTitle'] = _l('logbook');
            $data['title'] = "Log Book Manage";
            $data['page'] = 'logbook/logbookmanage';
            $this->academicYear = $this->session->userdata('iyearid');
            $this->schoolId = $this->session->userdata('schoolId');
            $sqlquery2 = callAPI('GET', 'https://hr.majmamarkazi.com/profile_api.php?apiid=NQ&instituteid=' . $this->schoolId, false, [
                "Authorization: Bearer bXNiMTQwNQ",
                "Content-Type: application/json"
            ]);
            $teachers = json_decode($sqlquery2, true);
            $data['teacheritsids'] = $teachers['message'];
            $this->load->view('includes/template', $data);
        }
    }

    public function gettimetableandlogbookmanage()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        $this->academicYear = $this->session->userdata('academicYear');
        $schoolid =  $this->schoolId;
        $academicyear =  $this->academicYear == '' ? 0 : $this->academicYear;
        $teacherid =  $this->input->post('teacheritsid');
        $startdate = $this->input->post('startdate');
        $endate = $this->input->post('endate');

        $sqlquery2 = "select a.*,s.subjectname subjectName, s.classname className,s.divisionname divisionName,j.ibookname bookname,k.ichaptername chapterName, l.lessonId, m.id exempt from tbllogbook a join tblmapsubjects s on a.schoolid = s.instituteid and a.classId = s.classid and a.divisionId = s.divisionid and a.subjectId = s.subjectid left join tblexemptfromlp m on s.subjectid = m.subjectid join tblmapteachers t on s.msid = t.msid and a.teacherId = t.teacherid join tblidaratextbooks j on a.textbookId = j.itextbookid join tblidarachapters k on a.chapterId = k.ichapterId left join (select * from tbllessonplan group by textbookid,chapterid,teacheritsid,academicyear) l on a.textbookId = l.textbookId and a.chapterId = l.chapterId and a.itsId = l.teacherItsid and a.academicYear = l.academicYear where  a.itsId = " . $teacherid . " and STR_TO_DATE(a.date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "' order by STR_TO_DATE(a.date, '%d-%m-%Y'),a.periodno";
        $logbookdata = $this->db->query($sqlquery2)->result();
        // echo $this->db->last_query();
        $data['logbookdata'] = $logbookdata;
        $this->load->view('logbook/gettimetableandlogbookmanage', $data);
    }

    public function lessonreport()
    {
        $data['MenuTitle'] = _l('lessonplanner');
        $data['SubmenuTitle'] = _l('logbook');
        $data['title'] = "Log Book Report";
        $data['page'] = 'logbook/lessonreport';
        $data['teacheritsid'] = $this->itsId = $this->session->userdata("itsId"); //change later to dropdown or something like that
        $this->load->view('includes/template', $data);
    }

    public function getlessonreport()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        if ($this->itsId == 20301038 || $this->itsId == 60423542) {
            $this->schoolId = "2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,26,30,34";
        }
        $this->academicYear = $this->session->userdata('academicYear');
        $schoolid =  $this->schoolId;
        $academicyear =  $this->academicYear == '' ? 0 : $this->academicYear;
        $teacherid =  $this->input->post('teacheritsid');
        $startdate = $this->input->post('startdate');
        $endate = $this->input->post('endate');
        $sqlquery2 = "select a.days,a.periods,a.approve,d.chapters,d.lps,d.lpchecked,d.lprating,d.obs,d.average,b.teacherid from (select count(*)days, sum(periods1)periods,itsId,sum(approve)approve from (SELECT count(*)periods1,STR_TO_DATE(date, '%d-%m-%Y')date,itsId,sum(if(approve=1,1,(if(masool_comment <> '',1,0))))approve FROM tbllogbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "' group by date,itsId)b where itsid in (select teacherid from tblmapteachers t join tblmapsubjects s on t.msid = s.msid where t.yearid = " . $this->academicYear . " and s.instituteid = " . $this->schoolId . " )group by itsId)a left join (select count(*)chapters,count(lessonid)lps,count(feedid)lpchecked,avg(lpratingg)lprating,sum(obs)obs,avg(average)average,itsid from (select count(*),chapterid,max(lessonid)lessonid,max(feedid)feedid,avg(lpratingg)lpratingg,obs,avg(avg)average,itsid from (select * from (select a.*,b.lessonId,b.feedId,b.lpratingg,b.obs,b.avg from (select * from tbllogbook where subjectid not in (select subjectid from tblexemptfromlp) ) a left join (select a.*,b.feedId,b.lprating lpratingg,c.observation_id obs,c.avg from tbllessonplan a left join tbllessonfeedbaack b on a.lessonId = b.lessonId left join (select count(observation_id)observation_id, lessonplanid, avg(avg)avg from tblobservations group by lessonplanid) c on a.lessonId = c.lessonplanid) b on a.teacherId = b.teacherId and a.academicYear = b.academicYear and a.chapterId = b.chapterId)logbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . " . $startdate . " . "' and '" . $endate . "')a group by chapterid, itsid )b group by itsid)d on a.itsId = d.itsid right join (select teacherid from tblmapteachers t join tblmapsubjects s on t.msid = s.msid where t.yearid = 1447 and s.instituteid = 1) b on a.itsId = b.teacherid;";
        // $sqlquery2 = "select a.days,a.periods,d.chapters,d.lps,b.itsId, b.fullName,c.schoolName from (select count(*)days, sum(periods1)periods,itsId from (SELECT count(*)periods1,STR_TO_DATE(date, '%d-%m-%Y')date,itsId FROM tbllogbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "' group by date,itsId)b where itsid in (select itsid from tblusers where status = 1 and liveuser = 1 and roleid in (select roleid from tblroles where ismuraqeeb = 1 or roleid = 59))group by itsId)a left join (select count(*)chapters,count(lessonid)lps,itsid from (select count(*),chapterid,max(lessonid)lessonid,itsid from (select * from (select a.*,b.lessonId from tbllogbook a left join tbllessonplan b on a.teacherId = b.teacherId and a.academicYear = b.academicYear and a.chapterId = b.chapterId)logbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "')a group by chapterid, itsid )b group by itsid)d on a.itsId = d.itsid right join (select * from tblusers where status = 1 and liveuser = 1 and roleid in (select roleid from tblroles where ismuraqeeb = 1 or roleid = 59)) b on a.itsId = b.itsId join tblschools c on b.schoolId = c.schoolid order by c.schoolname,b.fullname;";
        $logbookdata = $this->db->query($sqlquery2)->result();
        echo $this->db->last_query();
        $data['logbookdata'] = $logbookdata;
        $data['startdate'] = $startdate;
        $data['endate'] = $endate;
        $this->load->view('logbook/getlessonreport', $data);
    }

    public function masoolreport()
    {
        $data['MenuTitle'] = _l('lessonplanner');
        $data['SubmenuTitle'] = _l('logbook');
        $data['title'] = "Log Book Report";
        $data['page'] = 'logbook/masoolreport';
        $data['teacheritsid'] = $this->itsId = $this->session->userdata("itsId"); //change later to dropdown or something like that
        $this->load->view('includes/template', $data);
    }

    public function getmasoolreport()
    {
        $this->schoolId = implode(",", $this->session->userdata('schoolId'));
        $this->itsId = $this->session->userdata("itsId");
        if ($this->itsId == 20301038 || $this->itsId == 60423542 || $this->itsId == 20359799) {
            $this->schoolId = "2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,26,30,34";
        }
        $this->academicYear = $this->session->userdata('academicYear');
        $schoolid =  $this->schoolId;
        $academicyear =  $this->academicYear == '' ? 0 : $this->academicYear;
        $teacherid =  $this->input->post('teacheritsid');
        $startdate = $this->input->post('startdate');
        $endate = $this->input->post('endate');
        $sqlquery2 = "select count(*)distaff,sum(periods)periods, sum(approve)approve, sum(chapters)chapters,sum(lps)lps,sum(lpchecked) lpchecked,avg(lprating) lprating,sum(obs)obs,avg(average)average, schoolname,schoolid from (select a.days,a.periods,a.approve,d.chapters,d.lps,d.lpchecked,d.lprating,d.obs,d.average,b.itsId, b.fullName,c.schoolName,c.schoolId from (select count(*)days, sum(periods1)periods,itsId,sum(approve)approve from (SELECT count(*)periods1,STR_TO_DATE(date, '%d-%m-%Y')date,itsId,sum(if(approve=1,1,(if(masool_comment <> '',1,0))))approve FROM tbllogbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "' group by date,itsId)b where itsid in (select itsid from tblusers where status = 1 and liveuser = 1 and roleid in (select roleid from tblroles where ismuraqeeb = 1 or roleid = 59))group by itsId)a left join (select count(*)chapters,count(lessonid)lps,count(feedid)lpchecked,avg(lprating)lprating,sum(obs)obs,avg(average)average,itsid from (select count(*),chapterid,max(lessonid)lessonid,max(feedid)feedid,avg(lpratingg)lprating,obs,avg(avg)average,itsid from (select * from (select a.*,b.lessonId,b.feedId,b.lpratingg lpratingg,b.obs,b.avg from (select * from tbllogbook where subjectid not in (select subjectid from tblexemptfromlp) ) a left join (select a.*,b.feedId,b.lprating lpratingg,c.observation_id obs,c.avg from tbllessonplan a left join tbllessonfeedbaack b on a.lessonId = b.lessonId left join (select count(observation_id)observation_id, lessonplanid, avg(avg)avg from tblobservations group by lessonplanid) c on a.lessonId = c.lessonplanid) b on a.teacherId = b.teacherId and a.academicYear = b.academicYear and a.chapterId = b.chapterId)logbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "')a group by chapterid, itsid )b group by itsid)d on a.itsId = d.itsid right join (select * from tblusers where status = 1 and liveuser = 1 and roleid in (select roleid from tblroles where ismuraqeeb = 1 or roleid = 59) and schoolid in (" . $this->schoolId . ")) b on a.itsId = b.itsId join tblschools c on b.schoolId = c.schoolid)c group by schoolid;";
        // $sqlquery2 = "select a.days,a.periods,d.chapters,d.lps,b.itsId, b.fullName,c.schoolName from (select count(*)days, sum(periods1)periods,itsId from (SELECT count(*)periods1,STR_TO_DATE(date, '%d-%m-%Y')date,itsId FROM tbllogbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "' group by date,itsId)b where itsid in (select itsid from tblusers where status = 1 and liveuser = 1 and roleid in (select roleid from tblroles where ismuraqeeb = 1 or roleid = 59))group by itsId)a left join (select count(*)chapters,count(lessonid)lps,itsid from (select count(*),chapterid,max(lessonid)lessonid,itsid from (select * from (select a.*,b.lessonId from tbllogbook a left join tbllessonplan b on a.teacherId = b.teacherId and a.academicYear = b.academicYear and a.chapterId = b.chapterId)logbook where STR_TO_DATE(date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "')a group by chapterid, itsid )b group by itsid)d on a.itsId = d.itsid right join (select * from tblusers where status = 1 and liveuser = 1 and roleid in (select roleid from tblroles where ismuraqeeb = 1 or roleid = 59)) b on a.itsId = b.itsId join tblschools c on b.schoolId = c.schoolid order by c.schoolname,b.fullname;";
        $logbookdata = $this->db->query($sqlquery2)->result();
        // echo $this->db->last_query();
        $data['logbookdata'] = $logbookdata;
        $data['startdate'] = $startdate;
        $data['endate'] = $endate;
        $this->load->view('logbook/getmasoolreport', $data);
    }

    public function printlog()
    {
        $data['MenuTitle'] = _l('lessonplanner');
        $data['SubmenuTitle'] = _l('logbook');
        $data['title'] = "Log Book Print";
        $data['page'] = 'logbook/printlog';
        $data['teacheritsid'] = $this->itsId = $this->session->userdata("itsId"); //change later to dropdown or something like that
        $data['teacherfullname'] = $this->itsId = $this->session->userdata("fullname");
        $this->load->view('includes/template', $data);
    }

    public function getprintlog()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        $this->academicYear = $this->session->userdata('academicYear');
        $schoolid =  $this->schoolId;
        $academicyear =  $this->academicYear == '' ? 0 : $this->academicYear;
        $teacherid =  $this->input->post('teacheritsid');
        $startdate = $this->input->post('startdate');
        $endate = $this->input->post('endate');

        $sqlquery2 = "select a.*,s.subjectname subjectName,s.classname className,s.divisionname divisionName,j.ibookname bookname,k.ichaptername chapterName, l.lessonId, m.id exempt from tbllogbook a join tblmapsubjects s on a.schoolId = s.instituteid and a.classid = s.classid and a.divisionId = s.divisionid and a.subjectId = s.subjectid left join tblexemptfromlp m on a.subjectId = m.subjectid join tblidaratextbooks j on a.textbookId = j.itextbookid join tblidarachapters k on a.chapterId = k.ichapterid left join (select * from tbllessonplan group by textbookid,chapterid,teacheritsid,academicyear) l on a.textbookId = l.textbookId and a.chapterId = l.chapterId and a.itsId = l.teacherItsid and a.academicYear = l.academicYear where  a.itsId = " . $teacherid . " and STR_TO_DATE(a.date, '%d-%m-%Y') between '" . $startdate . "' and '" . $endate . "' order by STR_TO_DATE(a.date, '%d-%m-%Y'),a.periodno";
        $logbookdata = $this->db->query($sqlquery2)->result();
        if ($this->itsId == 40492541) {
            // echo $this->db->last_query();
        }
        $data['logbookdata'] = $logbookdata;
        $this->load->view('logbook/getprintlog', $data);
    }

    public function coursecompletion()
    {

        $data['schoolid'] = $this->schoolId = $this->session->userdata('schoolId');
        $teacherid = $this->session->userdata('userid');
        $this->academicYear = $this->session->userdata('iyearid');
        if ($this->input->post('fetchdata')) {
            if ($this->session->userdata('roleid') != 2 && $this->session->userdata('roleid') != 3) {
                $sqlquery = "SELECT main.*
FROM (
    SELECT 
        a.*,
        IF(b.chaptersdone IS NULL, 0, b.chaptersdone) AS chaptersdone,
        IF(c.chapters IS NULL, 0, c.chapters) AS chapters
    FROM (
        SELECT 
            s.divisionid,
            s.classname className,
            s.divisionname divisionName,
            c.corder,
            t.yearid academicyear,
            s.subjectid subjectId,
            s.classid
        FROM tblmapsubjects s
        join tblmapteachers t on s.msid = t.msid
        join tblclass c on s.classid = c.classId
        WHERE s.instituteid IN (" . $this->schoolId . ")
          AND t.yearid = " . $this->academicYear . "
          AND t.teacherid = " . $teacherid . "
    ) a
    LEFT JOIN (
        SELECT 
            COUNT(*) AS chaptersdone,
            SUM(periods) AS periods,
            subjectid,
            classid,
            divisionid
        FROM (
            SELECT 
                COUNT(*) AS periods,
                subjectid,
                classid,
                chapterid,
                divisionid
            FROM tbllogbook
            GROUP BY chapterid, subjectid, divisionid

            UNION

            SELECT 
                SUM(periods) AS periods,
                subjectid,
                classid,
                chapterid,
                divisionid
            FROM tblmanualcompletecourse
            GROUP BY chapterid, subjectid, divisionid
        ) chs
        GROUP BY subjectid, divisionid
    ) b 
        ON a.divisionid = b.divisionid
       AND a.subjectid = b.subjectid
       AND a.classid = b.classid
    LEFT JOIN (
        SELECT 
            COUNT(*) AS chapters,
            tblidaratextbooks.subjectid,
            tblidaratextbooks.classid,
            tblidarachapters.ichapterid
        FROM tblidarachapters
        join tblidaratextbooks on tblidarachapters.ibookid = tblidaratextbooks.itextbookid
        GROUP BY tblidaratextbooks.subjectid, tblidaratextbooks.classid
    ) c 
        ON a.subjectid = c.subjectid
       AND c.classid = a.classid
       ORDER BY corder, divisionid, subjectid
) main;";
            } else {
                $sqlquery = "SELECT main.*
FROM (
    SELECT 
        a.*,
        IF(b.chaptersdone IS NULL, 0, b.chaptersdone) AS chaptersdone,
        IF(c.chapters IS NULL, 0, c.chapters) AS chapters
    FROM (
        SELECT 
            s.divisionid,
            s.classname className,
            s.divisionname divisionName,
            c.corder,
            t.yearid academicyear,
            s.subjectid subjectId,
            s.classid
        FROM tblmapsubjects s
        join tblmapteachers t on s.msid = t.msid
        join tblclass c on s.classid = c.classId
        WHERE s.instituteid IN (" . $this->schoolId . ")
          AND t.yearid = " . $this->academicYear . "
    ) a
    LEFT JOIN (
        SELECT 
            COUNT(*) AS chaptersdone,
            SUM(periods) AS periods,
            subjectid,
            classid,
            divisionid
        FROM (
            SELECT 
                COUNT(*) AS periods,
                subjectid,
                classid,
                chapterid,
                divisionid
            FROM tbllogbook
            GROUP BY chapterid, subjectid, divisionid

            UNION

            SELECT 
                SUM(periods) AS periods,
                subjectid,
                classid,
                chapterid,
                divisionid
            FROM tblmanualcompletecourse
            GROUP BY chapterid, subjectid, divisionid
        ) chs
        GROUP BY subjectid, divisionid
    ) b 
        ON a.divisionid = b.divisionid
       AND a.subjectid = b.subjectid
       AND a.classid = b.classid
    LEFT JOIN (
        SELECT 
            COUNT(*) AS chapters,
            tblidaratextbooks.subjectid,
            tblidaratextbooks.classid,
            tblidarachapters.ichapterid
        FROM tblidarachapters
        join tblidaratextbooks on tblidarachapters.ibookid = tblidaratextbooks.itextbookid
        GROUP BY tblidaratextbooks.subjectid, tblidaratextbooks.classid
    ) c 
        ON a.subjectid = c.subjectid
       AND c.classid = a.classid
       ORDER BY corder, divisionid, subjectid
) main;";
            }

            $sqlquery2 = "select tblidaratextbooks.subjectid, tblsubjects.subjectname from tblidaratextbooks join tblsubjects on tblidaratextbooks.subjectid = tblsubjects.subjectid group by subjectid";
            $sqlquery3 = "SELECT s.classid,s.classname className,s.divisionname divisionName,c.corder,s.divisionid,t.yearid academicyear FROM tblmapsubjects s join tblmapteachers t on s.msid = t.msid join tblclass c on s.classid = c.classId where s.instituteid in (".$this->schoolId.") and t.yearid = ".$this->academicYear." order by c.corder,s.divisionid;";
            $data['coursedata'] = $this->db->query($sqlquery)->result();
            // echo $this->db->last_query();
            $data['idarasubjects'] = $this->db->query($sqlquery2)->result();
            $data['classdata'] = $this->db->query($sqlquery3)->result();
            $this->load->view('logbook/getcoursecompletion', $data);
        } else {
            $data['MenuTitle'] = _l('lessonplanner');
            $data['SubmenuTitle'] = _l('coursecompletion');
            $data['title'] = "Course Completion";
            $data['page'] = 'logbook/coursecompletion';
            $this->load->view('includes/template', $data);
        }
    }

    public function coursecompletiondetail()
    {
        $subjectid =  $this->input->post('subjectid');
        $classid = $this->input->post('classid');
        $academicyear = $this->input->post('academicyear');
        $divisionid = $this->input->post('divisionid');
        $sqlquery = "
        SELECT 
    a.*,
    a.ichapterid chapterId,
    a.ichaptername chapterName,
    c.periods,
    c.divisionid,
    c.startdate,
    c.endate,
    s.subjectname,
    ad.divisionname divisionName,
    ad.classname className,
    c.itsids,
    c.remarks,
    ".$academicyear." academicYear
FROM (
    SELECT c.*,t.subjectid subjectId,t.classid classId
    FROM tblidarachapters c
    join tblidaratextbooks t on c.ibookid = t.itextbookid
    WHERE t.subjectid = ".$subjectid." 
      AND t.classid = ".$classid." 
) a
JOIN tblsubjects s 
    ON a.subjectid = s.subjectid
LEFT JOIN (
    -- Subquery 1: periods & logbook entries
    SELECT 
        COUNT(*) AS periods,
        l.subjectid,
        l.classid,
        l.divisionid,
        l.chapterid,
        MIN(STR_TO_DATE(l.date, '%d-%m-%Y')) AS startdate,
        MAX(STR_TO_DATE(l.date, '%d-%m-%Y')) AS endate,
        GROUP_CONCAT(DISTINCT l.teacherid) AS itsids,
        '' AS remarks
    FROM tbllogbook l
    WHERE l.divisionid = ".$divisionid." and classid = ".$classid."
    GROUP BY chapterid, divisionid

    UNION

    -- Subquery 2: manual complete course entries
    SELECT 
        mn.periods,
        mn.subjectid,
        mn.classid,
        mn.divisionid,
        mn.chapterid,
        mn.startdate,
        mn.endate,
        mn.byits AS itsids,
        mn.remarks
    FROM tblmanualcompletecourse mn
    WHERE divisionid = ".$divisionid." and classid = ".$classid."
) c 
    ON a.ichapterid = c.chapterid
LEFT JOIN tblmapsubjects ad 
    ON c.divisionid = ad.divisionid and c.classid = ad.classid;
        ";
        // $sqlquery = "select a.*,b.chorder,c.periods,c.divisionid,c.startdate,c.endate,s.subjectname,d.divisionName,cl.className,c.fullnames,c.itsids,c.remarks from (select * from tblchapter ch where ch.subjectid = " . $subjectid . " and classid = " . $classid . " and academicyear = " . $academicyear . ")a join tblidarachapters b on a.ichapterid = b.ichapterid join tblsubjects s on a.subjectid = s.subjectid left join (select count(*)periods, l.subjectid,l.classid,l.divisionid,l.chapterid,min(STR_TO_DATE(l.date, '%d-%m-%Y'))startdate,max(STR_TO_DATE(l.date, '%d-%m-%Y'))endate,group_concat(distinct u.fullname)fullnames,group_concat(distinct u.itsid)itsids,'' remarks from tbllogbook l left join tblusers u on l.teacherid = u.userid where l.divisionid = " . $divisionid . " group by chapterid,divisionid union  select mn.periods, mn.subjectid,mn.classid,mn.divisionid,mn.chapterid,mn.startdate,mn.endate,u.fullname fullnames,mn.byits itsids,mn.remarks from tblmanualcompletecourse mn join tblusers u on mn.byits = u.itsid where divisionid = " . $divisionid . " )c on a.chapterid = c.chapterid left join tblassigndivisions ad on c.divisionid =ad.assigndivisionId left join tbldivision d on ad.divisionId = d.divsid join tblclass cl on a.classid = cl.classid;";
        $data['coursedetaildata'] = $this->db->query($sqlquery)->result();
        $data['divisionid'] = $divisionid;
        // echo $this->db->last_query();
        $this->load->view('logbook/coursecompletiondetail', $data);
    }

    public function manualcompletecourse()
    {
        $this->schoolId = $this->session->userdata('schoolId');
        $this->itsId = $this->session->userdata("itsId");
        $data['subjectid'] =  $this->input->post('subjectid');
        $data['classid'] = $this->input->post('classid');
        $data['academicyear'] = $this->input->post('academicyear');
        $data['divisionid'] = $this->input->post('divisionid');
        $data['chapterid'] = $this->input->post('chapterid');
        if ($this->input->post('insertmanualcompletecourse')) {
            $dataarray = array(
                'schoolid' => $this->schoolId,
                'academicyear' => $this->input->post('academicyear1'),
                'classid' => $this->input->post('classid1'),
                'divisionid' => $this->input->post('divisionid1'),
                'subjectid' => $this->input->post('subjectid1'),
                'chapterid' => $this->input->post('chapterid1'),
                'periods' => $this->input->post('periods'),
                'startdate' => $this->input->post('startdate'),
                'endate' => $this->input->post('endate'),
                'remarks' => $this->input->post('remarks'),
                'byits' => $this->itsId,
                'status' => 1
            );
            $this->db->insert('tblmanualcompletecourse', $dataarray);
            // echo $this->db->last_query();
        } else {
            $this->load->view('logbook/manualcompletecourse', $data);
        }
    }

    public function lessonplanpool($type = '', $id = '')
    {
        if ($type == '') {
            $sqlquery2 = "select s.subjectid,s.subjectname,count(tbookid.ibookid)books,sum(tbookid.chapters)chapters,sum(tbookid.lessonplans)lessonplans from (select ibookid,count(ichapterid)chapters,sum(lessonplans)lessonplans from (select ibookid,ic.ichapterid,sum(lessons)lessonplans from tblidarachapters ic 
            join tblchapter c on ic.ichapterid = c.ichapterid 
            left join (select count(lp.lessonid)lessons,chapterid from tbllessonplan lp join tbllessonfeedbaack lpf on lp.lessonid = lpf.lessonId where lpf.lprating > 3 group by chapterid) lp on c.chapterid = lp.chapterid group by ic.ichapterid)tbooks group by ibookid)tbookid join tblidaratextbooks it on tbookid.ibookid = it.itextbookid join tblsubjects s on it.subjectid = s.subjectId group by s.subjectid;";
            $data['totalsubjects'] = $this->db->query($sqlquery2)->result();
            // echo $this->db->last_query();
        }
        if ($type == 'subject') {
            $id = base64_decode($id);
            $sqlquery2 = "select it.itextbookid,it.ibookname,cl.classname,tbookid.chapters,tbookid.lessonplans from (select ibookid,count(ichapterid)chapters,sum(lessonplans)lessonplans from (select ibookid,ic.ichapterid,sum(lessons)lessonplans from tblidarachapters ic 
            join tblchapter c on ic.ichapterid = c.ichapterid 
            left join (select count(lp.lessonid)lessons,chapterid from tbllessonplan lp join tbllessonfeedbaack lpf on lp.lessonid = lpf.lessonId where lpf.lprating > 3 group by chapterid) lp on c.chapterid = lp.chapterid group by ic.ichapterid)tbooks group by ibookid)tbookid join tblidaratextbooks it on tbookid.ibookid = it.itextbookid join tblclass cl on it.classid = cl.classid where it.subjectid = " . $id;
            $data['totalbooks'] = $this->db->query($sqlquery2)->result();
            // echo $this->db->last_query();
        }
        if ($type == 'book') {
            $id = base64_decode($id);
            $sqlquery2 = "select ibookid,ic.ichapterid,ic.ichaptername,sum(lessons)lessonplans from tblidarachapters ic 
            join tblchapter c on ic.ichapterid = c.ichapterid 
            left join (select count(lp.lessonid)lessons,chapterid from tbllessonplan lp join tbllessonfeedbaack lpf on lp.lessonid = lpf.lessonId where lpf.lprating > 3 group by chapterid) lp on c.chapterid = lp.chapterid where ic.ibookid = " . $id . " group by ic.ichapterid";
            $data['totalchapters'] = $this->db->query($sqlquery2)->result();
            // echo $this->db->last_query();
        }
        if ($type == 'chapter') {
            $id = base64_decode($id);
            $sqlquery2 = "select ibookid,ic.ichapterid,ic.ichaptername,c.chapterid,lp.createdDate,lp.lessonId,lp.lprating,sch.schoolNameforIts,u.fullName from tblidarachapters ic 
            join tblchapter c on ic.ichapterid = c.ichapterid 
            join (select lp.lessonid,lp.schoolid,date(lp.createdDate)createdDate,lpf.lprating,lp.teacherId,chapterid from tbllessonplan lp join tbllessonfeedbaack lpf on lp.lessonid = lpf.lessonId where lpf.lprating > 3 group by chapterid) lp on c.chapterid = lp.chapterid join tblschools sch on sch.schoolId = lp.schoolId join tblusers u on lp.teacherId = u.userid where ic.ichapterid = " . $id;
            $data['totallessons'] = $this->db->query($sqlquery2)->result();
            // echo $this->db->last_query();
        }
        $data['MenuTitle'] = _l('lessonplanner');
        $data['SubmenuTitle'] = _l('lessonplanpool');
        $data['title'] = "Lesson Plan Pool";
        $data['page'] = 'logbook/lessonplanpool';
        $this->load->view('includes/template', $data);
    }
}


// select a.*,b.chorder,c.periods,c.divisionid,c.startdate,c.endate,s.subjectname,d.divisionName,cl.className,c.fullnames,c.itsids from (select * from tblchapter ch where ch.subjectid = 12 and classid = 9 and academicyear = 682)a join tblidarachapters b on a.ichapterid = b.ichapterid join tblsubjects s on a.subjectid = s.subjectid left join (select count(*)periods, l.subjectid,l.classid,l.divisionid,l.chapterid,min(STR_TO_DATE(l.date, '%d-%m-%Y'))startdate,max(STR_TO_DATE(l.date, '%d-%m-%Y'))endate,group_concat(distinct u.fullname)fullnames,group_concat(distinct u.itsid)itsids from tbllogbook l left join tblusers u on l.teacherid = u.userid where l.divisionid = 2491 group by l.chapterid,l.divisionid)c on a.chapterid = c.chapterid left join tblassigndivisions ad on c.divisionid =ad.assigndivisionId left join tbldivision d on ad.divisionId = d.divsid join tblclass cl on a.classid = cl.classid
// union
// select mn.chapterid,mn.schoolid,mn.academicyear,mn.subjectid,mn.classid,ch.textbookId,ch.chapterName,ch.ipAddress,ch.createdDate,ch.ichapterid,ich.chorder,mn.periods,mn.divisionid,mn.startdate,mn.endate,s.subjectname,d.divisionName,cl.className,u.fullName fullnames,mn.byits itsids from tblmanualcompletecourse mn left join tblchapter ch on mn.chapterid=ch.chapterId left join tblidarachapters ich on ch.ichapterid = ich.ichapterid join tblsubjects s on mn.subjectid = s.subjectid join tblassigndivisions ad on mn.divisionid =ad.assigndivisionId left join tbldivision d on ad.divisionId = d.divsid join tblclass cl on mn.classid = cl.classid join tblusers u on mn.byits = u.itsId where mn.subjectid = 12 and mn.classid = 9 and mn.academicyear = 682 and mn.divisionid = 2491;


//get log days and log periods
// select count(*)periods, sum(periods1),itsId from (SELECT count(*)periods1,STR_TO_DATE(date, '%d-%m-%Y')date,itsId FROM tbllogbook where STR_TO_DATE(date, '%d-%m-%Y') between '2022-09-01' and '2022-09-31' group by date,itsId,chapterId)b group by itsId;




//get lps and lps done
//select count(*)chapters,count(lessonid)lps,itsid from (select count(*),chapterid,max(lessonid)lessonid,itsid from (select * from (select a.*,b.lessonId from tbllogbook a left join tbllessonplan b on a.teacherId = b.teacherId and a.academicYear = b.academicYear and a.chapterId = b.chapterId)logbook where STR_TO_DATE(date, '%d-%m-%Y') between '2022-09-01' and '2022-09-31')a group by chapterid, itsid )b group by itsid  
