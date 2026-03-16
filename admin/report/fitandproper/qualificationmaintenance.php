<?php
/**
 * Display the list of Qualification for a user, and let admin add/edit
 * the user's md5(partyid) is required from the url "qualificationmaintenance.php?partyid=md5(partyid)"
 */

require_once(dirname(__FILE__).'/../../../config.php');

if($USER->id === 0) {
    $SESSION->wantsurl = $CFG->wwwroot . '/admin/report/fitandproper/qualificationmaintenance.php?'.$_SERVER['QUERY_STRING'];
    $authplugin = get_auth_plugin('ldap');
    if (empty($authplugin->config->ntlmsso_enabled)) {
        redirect($CFG->wwwroot . '/login/index.php');
    } else {
        redirect($CFG->wwwroot . '/auth/ldap/ntlmsso_attempt.php');
    }
}

require_once($CFG->libdir.'/adminlib.php');
//require_once('cpdactivityadmin_edit_form.php');
require_once('qualificationmaintenance_filter_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewqualificationmaintenance', get_context_instance(CONTEXT_SYSTEM));

$partyid = required_param('partyid',PARAM_TEXT);
$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);

$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationmaintenance.php";
$url_manager = "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationmanager.php";

// Print the header.
admin_externalpage_setup('qualificationmaintenance');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('qualificationmaintenance_heading', 'report_fitandproper'));

$display = false;
//echo $OUTPUT->notification('test');

/*
 * Check if the user exist in Moodle and get user details
 */
$user_details = $DB->get_record_sql("
                SELECT * FROM mdl_user WHERE id = (SELECT TOP 1 userid FROM mdl_user_info_data
                JOIN mdl_user_info_field ON mdl_user_info_field.id=mdl_user_info_data.fieldid
                WHERE SUBSTRING(master.dbo.fn_varbintohexstr(HashBytes('MD5',CONVERT(varchar,data))), 3, 32) = '$partyid' AND shortname = 'partyid')
            ");

if(isset($user_details->id))
{
	$display = true;
}else
{
	echo $OUTPUT->notification(get_string('qualificationmaintenance_usernotfound', 'report_fitandproper'));	
}

if($display)
{
	/*
	 * Display filter
	 */
	$filter_form = new qualificationmaintenance_filter_form(null,array('partyid'=>$partyid));
	echo $OUTPUT->box_start('filterlist');
	echo '<fieldset class="filterset">';
	echo '<legend>'.get_string('qualificationmaintenance_filter_head', 'report_fitandproper').'</legend>';
	echo '<div>';
	$filter_form->display();
	echo '</div>';
	echo '</fieldset>';
	echo $OUTPUT->box_end();
	
	/*
	 * Get list of institutions from database and apply filters if neccesary
	 */
	if($fdata = $filter_form->get_data())
	{		
		if(isset($fdata->enabled))
		{
			$where= '';
			$params = array();
			$where = 'completed >= ? AND completed <= ? and moodle_user_id = ?';
			$params = array($fdata->date_from,$fdata->date_to,$user_details->id);
			$where .= ' AND deleted = 0';			
			$qualifications = $DB->get_records_select('user_qualification',$where,$params,'completed DESC');			
		}else
		{
			//no filter selected so get all records
			$qualifications = $DB->get_records('user_qualification',array('deleted'=>0,'moodle_user_id'=>$user_details->id),'completed DESC');
		}		
	}
	else
	{
		//no filter selected so get all records
		$qualifications = $DB->get_records('user_qualification',array('deleted'=>0,'moodle_user_id'=>$user_details->id),'completed DESC');
	}
	
	/*
	 * Display user qualifications list table
	 */
	 
	echo $OUTPUT->box_start('qualificationmaintenancelist');
	echo '<p>Qualifications for '.$user_details->firstname.' '.$user_details->lastname.'</p>';
        echo '<p>';
        echo '<a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/cpdactivitymaintenance.php?partyid='.$partyid.'">View user CPD</a>';
	echo '&nbsp;&nbsp;&nbsp;&nbsp;';
        echo '<a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/reexamresultsmaintenance.php?partyid='.$partyid.'">View user Regulatory Exam Results</a>';
        echo '</p>';
	echo '<p><a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/qualificationmanager.php?partyid='.$partyid.'&op=add">'.get_string('qualificationmaintenance_addnew', 'report_fitandproper').'</a>&nbsp;&nbsp;&nbsp;&nbsp;</p>';
	
	$table = new html_table();
	$table->attributes = array('align'=>'center');
	$table->head = array(get_string('qualificationmaintenance_tableheadcode', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheaddesc', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheadcompleted', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheadinstitution', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheadnqf', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheadedit', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheaddelete', 'report_fitandproper'),
		get_string('qualificationmaintenance_tableheadproof', 'report_fitandproper'));
	
	$r = array();
	
	$context = get_system_context();
	$fs = get_file_storage();

	if(isset($qualifications) && count($qualifications) > 0)
	{		
		foreach($qualifications as $q)
		{
			//get the qualification details
			$q_details = $DB->get_record('qualification',array('id'=>$q->qualification_id),'qualification_number,title,qualification_level');
			//get institution details
			$i_details = $DB->get_record('institution',array('id'=>$q->institution_id),'name');
			
			$edit = '<a href="'.$url_manager.'?partyid='.$partyid.'&op=edit&id='.$q->id.'" ><img src="pix/edit.gif" /></a>';
			$delete = '<a href="'.$url_manager.'?partyid='.$partyid.'&op=delete&id='.$q->id.'" onClick="return confirm(\'Are you sure you want to delete this qualification?\');"><img src="pix/delete.gif" /></a>';
			
			//check if file is there
			if($q->qualification_file != null)
			{
				$viewproof = '<a href="'.$CFG->wwwroot.'/pluginfile.php/'.$context->id.'/report_fitandproper/user_qualification/'.$q->id.'/'.$q->qualification_file.'">View</a>';
			}else
			{
				$viewproof = 'None';
			}
			
			@$row = new html_table_row(array($q_details->qualification_number,$q_details->title,date('Y-m-d',$q->completed),$i_details->name,$q_details->qualification_level,$edit,$delete,$viewproof));
			if($q->enabled == 0 || $q_details == false) $row->attributes = array('class'=>'faiscategorydisabled');
			$table->data[] = $row;
			//$table->data[] = array($i->code,$i->name,$edit,$delete);
		}
	}
	else
	{		
		$table->data[] = array(get_string('qualificationmaintenance_tablenorows', 'report_fitandproper'));
	} 
	echo html_writer::table($table);
		
	echo '<p><a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/qualificationmanager.php?partyid='.$partyid.'&op=add">'.get_string('qualificationmaintenance_addnew', 'report_fitandproper').'</a></p>';
	echo $OUTPUT->box_end();
}

// Footer.
echo $OUTPUT->footer();