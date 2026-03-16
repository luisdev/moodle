<?php
/**
 * Display the list of CPD Activities, and let the user add/edit activity
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('cpdactivityadmin_edit_form.php');
require_once('cpdactivityadmin_links_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewcpdactivities', get_context_instance(CONTEXT_SYSTEM));

$filter_code = optional_param('filter_code', null,PARAM_INTEGER);
$filter_name = optional_param('filter_name', null,PARAM_INTEGER);
$filter_type = optional_param('filter_type', null,PARAM_INTEGER);
$filter_code_text = optional_param('filter_code_text', null,PARAM_TEXT);
$filter_name_text = optional_param('filter_name_text', null,PARAM_TEXT);
$filter_type_text = optional_param('filter_type_text', null,PARAM_TEXT);
$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);
$step = optional_param('step', null,PARAM_INTEGER);
$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/cpdactivityadmin.php";

/*
 * Check if there is Activity types in db, else create them
 */
$type_count = $DB->count_records('cpd_activity_type');
if($type_count == 0)
{
	$atype = new stdClass();
	$atype->name = 'Seminar';
	$DB->insert_record('cpd_activity_type',$atype,false);
	$atype->name = 'Workshop';
	$DB->insert_record('cpd_activity_type',$atype,false);
	$atype->name = 'Industry Course';
	$DB->insert_record('cpd_activity_type',$atype,false);
	$atype->name = 'Conference';
	$DB->insert_record('cpd_activity_type',$atype,false);
	$atype->name = 'Other';
	$DB->insert_record('cpd_activity_type',$atype,false);
}

// Print the header.
admin_externalpage_setup('cpdactivityadmin');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('cpdactivityadmin_heading', 'report_fitandproper'));

/*
 * Check if user requested an add or edit activity
 */
$display = true;
if($op == 'add' || $op == 'edit')
{
	// Include the required JavaScript.
	$jsmodule = array(
                'name' => 'report_fitandproper',
                'fullpath' => '/admin/report/fitandproper/module.js',
                'requires' => array("overlay", "anim", "plugin")); //on this line you are loading three other YUI modules
	$PAGE->requires->js_init_call('M.report_fitandproper.init',null,false,$jsmodule);
	
	$edit_form = new cpdactivityadmin_edit_form(null,array('op'=>$op,'id'=>$id));
	$data = $edit_form->get_data();
	
	if($edit_form->is_cancelled())
	{
		redirect($url);
	}		
	if($data || $step == 2)
	{				
		/*
		 * Check if user is doing an edit and display the links report
		 */			
		if($op == 'edit')
		{
			$links_form = new cpdactivityadmin_links_form(null,array('edit_form'=>$data));
			
			if($links_form->is_cancelled())
			{				
				redirect($url);
			}		
			if($ldata = $links_form->get_data())
			{								
				//edit
				//create institution object		
				$record = new stdClass();
				if($ldata->id != null && $ldata->id > 0)
				{
					$record->id = $ldata->id;
				}
				$record->cpd_activity_type_id = $ldata->type;
				$record->name = $ldata->name;
				$record->code = $ldata->code;
				$record->hours = $ldata->hours;
				$record->enabled = (isset($ldata->enabled)) ? (int)$ldata->enabled : 0;			
				$record->timemodified = time();
				$DB->update_record('cpd_activity', $record, false, false);
				
				//insert categories
				$DB->delete_records('cpd_activity_fais_sub_cat',array('cpd_activity_id'=>$record->id));
				
				if(isset($_POST['subcategory']))
				{
					foreach($_POST['subcategory'] as $catid)
					{
						$cat_record = new stdClass();
						$cat_record->cpd_activity_id = $record->id;
						$cat_record->fais_sub_category_id = $catid;
						$DB->insert_record('cpd_activity_fais_sub_cat', $cat_record, false, false);
					}
				}
				
				// Log.
				add_to_log(SITEID, 'CPD Activity', ": Edit", "report/fitandproper/cpdactivityadmin.php",$record->name);
				redirect($url);
			}else
			{
				display_cpdactivity_links($data->id);
				
				$links_form->display();
			}
		}
				
		/*
		 * Add a new institution to the database
		 */
		if($op == 'add')
		{
			//save
			//create activity object			
			$record = new stdClass();
			if($data->id != null && $data->id > 0)
			{
				$record->id = $data->id;
			}
			$record->cpd_activity_type_id = $data->type;
			$record->name = $data->name;
			$record->code = $data->code;
			$record->hours = $data->hours;
			$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;		
			$record->timecreated = time();
			$ins_id = $DB->insert_record('cpd_activity', $record, true, false);
			
			//insert categories
			if(isset($_POST['subcategory']))
			{
				foreach($_POST['subcategory'] as $catid)
				{
					$cat_record = new stdClass();
					$cat_record->cpd_activity_id = $ins_id;
					$cat_record->fais_sub_category_id = $catid;
					$DB->insert_record('cpd_activity_fais_sub_cat', $cat_record, false, false);
				}
			}
			
			// Log.
			add_to_log(SITEID, 'CPD Activity', ": Add", "report/fitandproper/cpdactivityadmin.php",$record->name);
			
			redirect($url);
		}
	}else
	{				
		$edit_form->display();
	}
	$display = false;
}
elseif($op == 'delete')
{
	/*
	 * Handle the deletion of CPD Activities
	 */
        require_capability('report/fitandproper:deletecpdactivities', get_context_instance(CONTEXT_SYSTEM));
         
	$data = $DB->get_record('cpd_activity',array('id'=>$id,'deleted'=>0));
	$data->type = 0;
        
	$data->op = 'delete';
	$links_form = new cpdactivityadmin_links_form(null,array('edit_form'=>$data));
			
	if($links_form->is_cancelled())
	{				
		redirect($url);
	}		
	if($ldata = $links_form->get_data())
	{
		/*
		 * Do the deletion 
		 */
		$DB->set_field('user_cpd_activity', 'deleted', 1, array('cpd_activity_id'=>$ldata->id));
		
		$record = new stdClass();
		$record->id = $ldata->id;
		$record->deleted = 1;
		$record->timemodified = time();
		$DB->update_record('cpd_activity', $record, false, false);
		
		// Log.
		add_to_log(SITEID, 'CPD Activity', ": Delete", "report/fitandproper/cpdactivityadmin.php",$data->name);
			
		redirect($url);		
	}else
	{
		display_cpdactivity_links($data->id);
		$links_form->display();
	}
	$display = false;
}
//echo $OUTPUT->notification('test');

if($display)
{
	/*
	 * Display filter
	 */
	
	$filteroptions = array(
		1=>'contains',
		2=>'doesn\'t contain',
		3=>'is equal to',
		4=>'starts with',
		5=>'ends with',
		6=>'is empty');
	echo $OUTPUT->box_start('filterlist');
	echo '<fieldset class="filterset">';
	echo '<legend>'.get_string('cpdactivityadmin_filterhead', 'report_fitandproper').'</legend>';
	echo '<div>';
	echo '<form action="'.$url.'" method="POST">';
	echo '<table>';
	echo '<tr><td>Activity Type</td><td>'.html_writer::select($filteroptions, 'filter_type', $filter_type,'').'</td><td><input type="text" name="filter_type_text" value="'.$filter_type_text.'" /></td></tr>';
	echo '<tr><td>Activity Code</td><td>'.html_writer::select($filteroptions, 'filter_code', $filter_code,'').'</td><td><input type="text" name="filter_code_text" value="'.$filter_code_text.'" /></td></tr>';
	echo '<tr><td>Activity Name</td><td>'.html_writer::select($filteroptions, 'filter_name', $filter_name,'').'</td><td><input type="text" name="filter_name_text" value="'.$filter_name_text.'" /></td></tr>';
	echo '</table>';
	echo '<input type="submit" value="Apply Filter" name="add_filter" />';
	echo '</form>';
	echo '</div>';
	echo '</fieldset>';
	echo $OUTPUT->box_end();
	
	/*
	 * Get list of institutions from database and apply filters if neccesary
	 */
	if($filter_code_text != null || $filter_name_text != null || $filter_code == 6 || $filter_name == 6 || $filter_type_text != null || $filter_type == 6)
	{
		$where= '';
		$params = array();
		if($filter_type_text != null || $filter_type == 6)
		{
			$tparams = array();
			switch($filter_type)
			{				
				case 1 : $twhere = 'name LIKE ?';
					$tparams[] = '%'.$filter_type_text.'%';
					break;
				case 2 : $twhere = 'name NOT LIKE ?';
					$tparams[] = '%'.$filter_code_text.'%'; 
					break;
				case 3 : $twhere = 'name = ?';
					$tparams[] = $filter_code_text; 
					break;
				case 4 : $twhere = 'name LIKE ?';
					$tparams[] = $filter_code_text.'%'; 
					break;
				case 5 : $twhere = 'name LIKE ?';
					$tparams[] = '%'.$filter_code_text; 
					break;
				case 6 : $twhere = 'name IS NULL OR name = ""'; 
					break;
			}
			$a_types = $DB->get_records_select('cpd_activity_type',$twhere,$tparams,'name');
			$tids = '';
			if(count($a_types) > 0)
			{
				foreach($a_types as $t)
				{
					$tids .= "{$t->id},";
				}				
			}else
			{
				$tids = '0';
			}
			$tids = rtrim($tids,',');
			$where = "cpd_activity_type_id in ($tids)";						
		}
		if($filter_code_text != null || $filter_code == 6)
		{
			if($filter_code_text != null) $where .= ' AND ';
			switch($filter_code)
			{
				case 1 : $where .= 'code LIKE ?';
					$params[] = '%'.$filter_code_text.'%';
					break;
				case 2 : $where .= 'code NOT LIKE ?';
					$params[] = '%'.$filter_code_text.'%'; 
					break;
				case 3 : $where .= 'code = ?';
					$params[] = $filter_code_text; 
					break;
				case 4 : $where .= 'code LIKE ?';
					$params[] = $filter_code_text.'%'; 
					break;
				case 5 : $where .= 'code LIKE ?';
					$params[] = '%'.$filter_code_text; 
					break;
				case 6 : $where .= 'code IS NULL OR code = ""'; 
					break;
			}		
		}
		if($filter_name_text != null || $filter_name == 6)
		{
			if($filter_code_text != null) $where .= ' AND ';
			switch($filter_name)
			{
				case 1 : $where .= 'name LIKE ?';
					$params[] = '%'.$filter_name_text.'%';
					break;
				case 2 : $where .= 'name NOT LIKE ?';
					$params[] = '%'.$filter_name_text.'%';
					break;
				case 3 : $where .= 'name = ?';
					$params[] = $filter_name_text;
					break;
				case 4 : $where .= 'name LIKE ?';
					$params[] = $filter_name_text.'%'; 
					break;
				case 5 : $where .= 'name LIKE ?';
					$params[] = '%'.$filter_name_text; 
					break;
				case 6 : $where .= 'name IS NULL OR code = ""';				 
					break;
			}		
		}
		$where .= ' AND deleted = 0';
				
		$activities = $DB->get_records_select('cpd_activity',$where,$params,'name');		
	}
	else
	{
		//no filter selected so get all records
		$activities = $DB->get_records('cpd_activity',array('deleted'=>0),'name');
	}
	
	/*
	 * Display intitions list table
	 */
	echo $OUTPUT->box_start('cpdactivitylist');
	echo '<p><a href="'.$url.'?op=add">'.get_string('cpdactivityadmin_addnew', 'report_fitandproper').'</a></p>';
	
	$table = new html_table();
	$table->attributes = array('align'=>'center');
	$table->head = array(get_string('cpdactivityadmin_tableheadtype', 'report_fitandproper'),get_string('cpdactivityadmin_tableheadcode', 'report_fitandproper'),get_string('cpdactivityadmin_tableheadname', 'report_fitandproper'),'','');
	
	$r = array();
	
	if(count($activities) > 0)
	{		
		foreach($activities as $a)
		{		
			$type = $DB->get_record('cpd_activity_type',array('id'=>$a->cpd_activity_type_id));	
			$edit = html_writer::link($url.'?op=edit&id='.$a->id,get_string('cpdactivityadmin_tableedit', 'report_fitandproper'));
			$delete = html_writer::link($url.'?op=delete&id='.$a->id,get_string('cpdactivityadmin_tabledelete', 'report_fitandproper'));
			$row = new html_table_row(array($type->name,$a->code,$a->name,$edit,$delete));
			if($a->enabled == 0) $row->attributes = array('class'=>'faiscategorydisabled');
			$table->data[] = $row;
			//$table->data[] = array($i->code,$i->name,$edit,$delete);
		}
	}
	else
	{	
                $empty = new html_table_cell(get_string('cpdactivityadmin_tablenorows', 'report_fitandproper'));
                $empty->colspan = '5';
                $row = new html_table_row(array($empty));
		$table->data[] = $row;
	} 
	echo html_writer::table($table);
		
	echo '<p><a href="'.$url.'?op=add">'.get_string('cpdactivityadmin_addnew', 'report_fitandproper').'</a></p>';
	echo $OUTPUT->box_end();
}

// Footer.
echo $OUTPUT->footer();

/**
 * Function to display a report of all the users linked to an activity
 * @param integer ID of the activity being edited or deleted 
 */
function display_cpdactivity_links($activity_id)
{
	global $DB;
	
	$activity = $DB->get_record('cpd_activity',array('id'=>$activity_id));
	
	/*
	 * Get all cpd activities
	 */
	$activities = $DB->get_records_sql('SELECT moodle_user_id,timecreated FROM {user_cpd_activity} WHERE cpd_activity_id = ? AND deleted = 0',array($activity_id));
	
	/*
	 * Put all the qualifications and activities in one array for processing
	 */
	$links = array();
	
	foreach($activities as $a)
	{		
		$links[$a->moodle_user_id] = date('Y-m-d',$a->timecreated);
	}
	
	/*
	 * Display the table
	 */
	echo '<h3>'.get_string('cpdactivityadmin_report_heading', 'report_fitandproper').' '.$activity->name.'</h3>';	
	$table = new html_table();
	//$table->attributes = array('class'=>'center');
	$table->head = array(get_string('cpdactivityadmin_report_user_title', 'report_fitandproper'),get_string('cpdactivityadmin_report_time_title', 'report_fitandproper'));
	
	if($links)
	{
		foreach($links as $user=>$l)
		{
			//get user name
			$username = $DB->get_record('user',array('id'=>$user),'firstname,lastname');
			$row = array($username->firstname.' '.$username->lastname,$l);
			$table->data[] = $row;			
		}
	}else
	{
		$row = array(get_string('cpdactivityadmin_report_no_users', 'report_fitandproper'));
		$table->data[] = $row;		
	}
	echo html_writer::table($table);
}