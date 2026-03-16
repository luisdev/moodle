<?php
/**
 * Display the list of CPD Activities for a user, and let admin add/edit
 * the user's md5(partyid) is required from the url "cpdactivitymaintenance.php?partyid=md5(partyid)"
 */

require_once(dirname(__FILE__).'/../../../config.php');

if($USER->id === 0) {
    $SESSION->wantsurl = $CFG->wwwroot . '/admin/report/fitandproper/cpdactivitymaintenance.php?'.$_SERVER['QUERY_STRING'];
    $authplugin = get_auth_plugin('ldap');
    if (empty($authplugin->config->ntlmsso_enabled)) {
        redirect($CFG->wwwroot . '/login/index.php');
    } else {
        redirect($CFG->wwwroot . '/auth/ldap/ntlmsso_attempt.php');
    }
}

require_once($CFG->libdir.'/adminlib.php');
require_once('cpdactivitymaintenance_filter_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}


require_login();

require_capability('report/fitandproper:viewcpdactivitymaintenance', get_context_instance(CONTEXT_SYSTEM));

$partyid = required_param('partyid',PARAM_TEXT);
$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);

$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/cpdactivitymaintenance.php";
$url_manager = "$CFG->wwwroot/$CFG->admin/report/fitandproper/cpdactivitymanager.php";

// Print the header.
admin_externalpage_setup('cpdactivitymaintenance');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('cpdactivitymaintenance_heading', 'report_fitandproper'));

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
	echo $OUTPUT->notification(get_string('cpdactivitymaintenance_usernotfound', 'report_fitandproper'));	
}

if($display)
{
	/*
	 * Display filter
	 */
	$filter_form = new cpdactivitymaintenance_filter_form(null,array('partyid'=>$partyid));
	echo $OUTPUT->box_start('filterlist');
	echo '<fieldset class="filterset">';
	echo '<legend>'.get_string('cpdactivitymaintenance_filter_head', 'report_fitandproper').'</legend>';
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
			$activities = $DB->get_records_select('user_cpd_activity',$where,$params,'completed DESC');			
		}else
		{
			//no filter selected so get all records
			$activities = $DB->get_records('user_cpd_activity',array('deleted'=>0,'moodle_user_id'=>$user_details->id),'completed DESC');
		}		
	}
	else
	{
		//no filter selected so get all records
		$activities = $DB->get_records('user_cpd_activity',array('deleted'=>0,'moodle_user_id'=>$user_details->id),'completed DESC');
	}
	
	/*
	 * Display intitions list table
	 */
	 
	echo $OUTPUT->box_start('cpdactivitymaintenancelist');
	echo '<p>CPD Activities for '.$user_details->firstname.' '.$user_details->lastname.'</p>';
	echo '<p>';
        echo '<a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/reexamresultsmaintenance.php?partyid='.$partyid.'">View user Regulatory Exam Results</a>';
        echo '&nbsp;&nbsp;&nbsp;&nbsp;';
        echo '<a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/qualificationmaintenance.php?partyid='.$partyid.'">View user Qualification</a>';
        echo '</p>';
        echo '<p><a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/cpdactivitymanager.php?partyid='.$partyid.'&op=add">'.get_string('cpdactivitymaintenance_addnew', 'report_fitandproper').'</a></p>';
        

	$table = new html_table();
	$table->attributes = array('align'=>'center');
	$table->head = array(get_string('cpdactivitymaintenance_tableheadcode', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheaddesc', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheadcompleted', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheadinstitution', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheadhours', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheadcategories', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheadedit', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheaddelete', 'report_fitandproper'),
		get_string('cpdactivitymaintenance_tableheadproof', 'report_fitandproper'));
	
	$r = array();
		
	$context = get_system_context();
	$fs = get_file_storage();

	if(isset($activities) && count($activities) > 0)
	{		
		foreach($activities as $a)
		{
			//get the cpd activity details
			$a_details = $DB->get_record('cpd_activity',array('id'=>$a->cpd_activity_id),'id,code,name,hours');
			//get institution details
			$i_details = $DB->get_record('institution',array('id'=>$a->institution_id),'name');
			//get sub category ids
			$sub_cats = $DB->get_records_sql('SELECT ac.id,c.code,c.name FROM {cpd_activity_fais_sub_cat} ac INNER JOIN {fais_sub_category} c ON (ac.fais_sub_category_id = c.id) WHERE ac.cpd_activity_id = ?',array($a_details->id));
			$subcatids = '';
//                        var_dump($sub_cats);
                        $i = 1;
			foreach($sub_cats as $sid=>$sdata)
			{
                            $subcatids .= $i < count($sub_cats) ? "$sdata->code. $sdata->name <br />" : "$sdata->code. $sdata->name";
			}
			$subcatids = rtrim($subcatids,', ');
			
			$edit = '<a href="'.$url_manager.'?partyid='.$partyid.'&op=edit&id='.$a->id.'" ><img src="pix/edit.gif" /></a>';
			$delete = '<a href="'.$url_manager.'?partyid='.$partyid.'&op=delete&id='.$a->id.'" onClick="return confirm(\'Are you sure you want to delete this activity?\');"><img src="pix/delete.gif" /></a>';
						
			//check if file is there
			if($a->attendance_file != null)
			{
				$viewproof = '<a href="'.$CFG->wwwroot.'/pluginfile.php/'.$context->id.'/report_fitandproper/user_cpdactivity/'.$a->id.'/'.$a->attendance_file.'">View</a>';
			}else
			{
				$viewproof = 'None';
			}
			$row = new html_table_row(array($a_details->code,$a_details->name,date('Y-m-d',$a->completed),$i_details->name,$a_details->hours,$subcatids,$edit,$delete,$viewproof));
			if($a->enabled == 0) $row->attributes = array('class'=>'faiscategorydisabled');
			$table->data[] = $row;
			//$table->data[] = array($i->code,$i->name,$edit,$delete);
		}
	}
	else
	{		
		$table->data[] = array(get_string('cpdactivitymaintenance_tablenorows', 'report_fitandproper'));
	} 
	echo html_writer::table($table);
		
	echo '<p><a href="'.$CFG->wwwroot.'/'.$CFG->admin.'/report/fitandproper/cpdactivitymanager.php?partyid='.$partyid.'&op=add">'.get_string('cpdactivitymaintenance_addnew', 'report_fitandproper').'</a></p>';
	echo $OUTPUT->box_end();
}

// Footer.
echo $OUTPUT->footer();