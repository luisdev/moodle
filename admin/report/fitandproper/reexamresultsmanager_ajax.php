<?php
/**
 * Handles the AJAX call from the Re Exam Result Manager Add/Edit form, to get exams from a selected level
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewreexamresultsmanager', get_context_instance(CONTEXT_SYSTEM));

$lid = (int)$_GET['lid'];
if($lid > 0) {

    $exams = $DB->get_records('re_exam',array('enabled'=>1,'deleted'=>0,'re_level_id'=>$lid),'name','id,name');
    $count = count($exams);

    $return = array();
    if($count > 0) {
        $return['count'] = $count;
        foreach($exams as $e) {
            $return['exams'][$e->id] = $e->name;
        }
        print json_encode($return);
    } else {
        print json_encode(array('count'=>0));
    }

}
?>