<?php
/**
 * Display the list of Re Exam Results for a user, and let admin add/edit
 * the user's md5(partyid) is required from the url "reexamresultsmaintenance.php?partyid=md5(partyid)"
 */
require_once(dirname(__FILE__).'/../../../config.php');

if($USER->id === 0) {
    $SESSION->wantsurl = $CFG->wwwroot . '/admin/report/fitandproper/reexamresultsmaintenance.php?'.$_SERVER['QUERY_STRING'];
    $authplugin = get_auth_plugin('ldap');
    if (empty($authplugin->config->ntlmsso_enabled)) {
        redirect($CFG->wwwroot . '/login/index.php');
    } else {
        redirect($CFG->wwwroot . '/auth/ldap/ntlmsso_attempt.php');
    }
}

require_once($CFG->libdir.'/adminlib.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_capability('report/fitandproper:viewreexamresultsmaintenance', get_context_instance(CONTEXT_SYSTEM));

$partyid = required_param('partyid',PARAM_TEXT);

$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamresultsmaintenance.php";
$url_manager = "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamresultsmanager.php";


admin_externalpage_setup('reexamresultsmaintenance');

// Print the header.
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('reexamresultsmaintenance_heading', 'report_fitandproper'));

require_login();

/*
 * Check if the user exist in Moodle and get user details
 */
$user_details = $DB->get_record_sql("
                SELECT * FROM mdl_user WHERE id = (SELECT TOP 1 userid FROM mdl_user_info_data
                JOIN mdl_user_info_field ON mdl_user_info_field.id=mdl_user_info_data.fieldid
                WHERE SUBSTRING(master.dbo.fn_varbintohexstr(HashBytes('MD5',CONVERT(varchar,data))), 3, 32) = '$partyid' AND shortname = 'partyid')
            ");

$display = false;

if(isset($user_details->id)) {
	$display = true;
}else{
	echo $OUTPUT->notification(get_string('reexamresultsmaintenance_usernotfound', 'report_fitandproper'));
}


if($display) {
	
	/*
	 * Display list of reexam results
	 */
        $reexamresults = $DB->get_records_sql("SELECT r.id,r.re_level_id,l.name as level_name,e.exam_number,r.result,e.name as exam_name
                                                    FROM {re_exam_result} r
                                                    INNER JOIN {re_level} l ON (r.re_level_id = l.id)
                                                    INNER JOIN {re_exam} e ON (r.re_exam_id = e.id)
                                                    WHERE r.deleted = 0 AND r.moodle_user_id = ?
                                                    ORDER BY l.name,e.exam_number",array($user_details->id));
	echo $OUTPUT->box_start('reexamresultsmaintenancelist');
	echo '<p>Re Exam Results for '.$user_details->firstname.' '.$user_details->lastname.'</p>';
        echo '<p>';
	echo '<a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/cpdactivitymaintenance.php?partyid='.$partyid.'">View user CPD</a>';
        echo '&nbsp;&nbsp;&nbsp;&nbsp;';
        echo '<a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/qualificationmaintenance.php?partyid='.$partyid.'">View user Qualification</a>';
        echo '</p>';
	echo '<p><a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/reexamresultsmanager.php?partyid='.$partyid.'&op=add">'.get_string('reexamresultsmaintenance_addnew', 'report_fitandproper').'</a></p>';
        
        //Display reexam results in table
	$table = new html_table();
	$table->attributes = array('align'=>'center');
	$table->head = array(get_string('reexamresultsmaintenance_tableheadreexamnumber', 'report_fitandproper'),
		get_string('reexamresultsmaintenance_tableheadreexamlevel', 'report_fitandproper'),
		get_string('reexamresultsmaintenance_tableheadreexamname', 'report_fitandproper'),
		get_string('reexamresultsmaintenance_tableheadresult', 'report_fitandproper'),
		get_string('reexamresultsmaintenance_tableheadedit', 'report_fitandproper'),
		get_string('reexamresultsmaintenance_tableheaddelete', 'report_fitandproper'));

	if(count($reexamresults) > 0) {
		foreach($reexamresults as $r) {
                    $edit = '<a href="'.$url_manager.'?partyid='.$partyid.'&op=edit&id='.$r->id.'" ><img src="pix/edit.gif" /></a>';
                    $delete = '<a href="'.$url_manager.'?partyid='.$partyid.'&op=delete&id='.$r->id.'" onClick="return confirm(\'Are you sure you want to delete this report?\');"><img src="pix/delete.gif" /></a>';

                    $row = new html_table_row(array($r->exam_number,$r->level_name,$r->exam_name,$r->result,$edit,$delete));
                    $table->data[] = $row;
			
		}

	}
	else {
		$table->data[] = array(get_string('reexamresultsmaintenance_tablenorows', 'report_fitandproper'));
	} 

        echo html_writer::table($table);

	echo '<p><a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/reexamresultsmanager.php?partyid='.$partyid.'&op=add">'.get_string('reexamresultsmaintenance_addnew', 'report_fitandproper').'</a></p>';
	echo $OUTPUT->box_end();
}


// Footer.
echo $OUTPUT->footer();

?>
