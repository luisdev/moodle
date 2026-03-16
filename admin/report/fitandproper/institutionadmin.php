<?php
/**
 * Display the list of Institutions, and let the user add/edit categories
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
//require_once('faiscategorylinks.php');
require_once('institutionadmin_edit_form.php');
require_once('institutionadmin_links_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewinstitutions', get_context_instance(CONTEXT_SYSTEM));

$filter_code = optional_param('filter_code', null,PARAM_INTEGER);
$filter_name = optional_param('filter_name', null,PARAM_INTEGER);
$filter_code_text = optional_param('filter_code_text', null,PARAM_TEXT);
$filter_name_text = optional_param('filter_name_text', null,PARAM_TEXT);
$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);
$step = optional_param('step', null,PARAM_INTEGER);
$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/institutionadmin.php";

// Print the header.
admin_externalpage_setup('institutionadmin');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('institutionadmin_heading', 'report_fitandproper'));

/*
 * Check if user requested an add or edit institution
 */
$display = true;
if($op == 'add' || $op == 'edit')
{
	$edit_form = new institutionadmin_edit_form(null,array('op'=>$op,'id'=>$id));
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
			$links_form = new institutionadmin_links_form(null,array('edit_form'=>$data));
			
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
				$record->name = $ldata->name;
				$record->code = $ldata->code;				
				$record->enabled = (isset($ldata->enabled)) ? (int)$ldata->enabled : 0;
				$record->timemodified = time();
				$DB->update_record('institution', $record, false, false);
				
				// Log.
				add_to_log(SITEID, 'Institution', ": Edit", "report/fitandproper/institutionadmin.php",$record->name);
				redirect($url);
			}else
			{
				display_institution_links($data->id);
				
				$links_form->display();
			}
		}
				
		/*
		 * Add a new institution to the database
		 */
		if($op == 'add')
		{
			//save
			//create institution object		
			$record = new stdClass();
			if($data->id != null && $data->id > 0)
			{
				$record->id = $data->id;
			}
			$record->name = $data->name;
			$record->code = $data->code;				
			$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;		
			$record->timecreated = time();
			$DB->insert_record('institution', $record, false, false);
			
			// Log.
			add_to_log(SITEID, 'Institution', ": Add", "report/fitandproper/institutionadmin.php",$record->name);
			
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
	 * Handle the deletion of institutions
	 */
         require_capability('report/fitandproper:deleteinstitutions', get_context_instance(CONTEXT_SYSTEM));
    
	$data = $DB->get_record('institution',array('id'=>$id,'deleted'=>0));
	
	$data->op = 'delete';
	$links_form = new institutionadmin_links_form(null,array('edit_form'=>$data));
			
	if($links_form->is_cancelled())
	{				
		redirect($url);
	}		
	if($ldata = $links_form->get_data())
	{
		/*
		 * Do the deletion and institution replacements on linked CPD activities and Qualifications
		 */
		if($ldata->replace_institution > 0)
		{
			$DB->set_field('user_cpd_activity', 'institution_id', $ldata->replace_institution, array('institution_id'=>$ldata->id));
			$DB->set_field('user_qualification', 'institution_id', $ldata->replace_institution, array('institution_id'=>$ldata->id));
		}else
		{
			$DB->set_field('user_cpd_activity', 'deleted', 1, array('institution_id'=>$ldata->id));
			$DB->set_field('user_qualification', 'deleted', 1, array('institution_id'=>$ldata->id));
		}
		$record = new stdClass();
		$record->id = $ldata->id;
		$record->deleted = 1;
		$record->timemodified = time();
		$DB->update_record('institution', $record, false, false);
		
		// Log.
		add_to_log(SITEID, 'Institution', ": Delete", "report/fitandproper/institutionadmin.php",$ldata->name);
			
		redirect($url);		
	}else
	{
		display_institution_links($data->id);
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
	echo '<legend>'.get_string('institutionadmin_filterhead', 'report_fitandproper').'</legend>';
	echo '<div>';
	echo '<form action="'.$url.'" method="POST">';
	echo '<table>';
	echo '<tr><td>Institution Code</td><td>'.html_writer::select($filteroptions, 'filter_code', $filter_code,'').'</td><td><input type="text" name="filter_code_text" value="'.$filter_code_text.'" /></td></tr>';
	echo '<tr><td>Institution Name</td><td>'.html_writer::select($filteroptions, 'filter_name', $filter_name,'').'</td><td><input type="text" name="filter_name_text" value="'.$filter_name_text.'" /></td></tr>';
	echo '</table>';
	echo '<input type="submit" value="Apply Filter" name="add_filter" />';
	echo '</form>';
	echo '</div>';
	echo '</fieldset>';
	echo $OUTPUT->box_end();
	
	/*
	 * Get list of institutions from database and apply filters if neccesary
	 */
	if($filter_code_text != null || $filter_name_text != null || $filter_code == 6 || $filter_name == 6)
	{
		$where= '';
		$params = array();
		if($filter_code_text != null || $filter_code == 6)
		{
			switch($filter_code)
			{
				case 1 : $where = 'code LIKE ?';
					$params[] = '%'.$filter_code_text.'%';
					break;
				case 2 : $where = 'code NOT LIKE ?';
					$params[] = '%'.$filter_code_text.'%'; 
					break;
				case 3 : $where = 'code = ?';
					$params[] = $filter_code_text; 
					break;
				case 4 : $where = 'code LIKE ?';
					$params[] = $filter_code_text.'%'; 
					break;
				case 5 : $where = 'code LIKE ?';
					$params[] = '%'.$filter_code_text; 
					break;
				case 6 : $where = 'code IS NULL OR code = ""'; 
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
		$institutions = $DB->get_records_select('institution',$where,$params,'name');
	}
	else
	{
		//no filter selected so get all records
		$institutions = $DB->get_records('institution',array('deleted'=>0),'name');
	}
	
	/*
	 * Display intitions list table
	 */
	echo $OUTPUT->box_start('institutionlist');
	echo '<p><a href="'.$url.'?op=add">'.get_string('institutionadmin_addnew', 'report_fitandproper').'</a></p>';
	
	$table = new html_table();
	$table->attributes = array('align'=>'center');
	$table->head = array(get_string('institutionadmin_tableheadcode', 'report_fitandproper'),get_string('institutionadmin_tableheadname', 'report_fitandproper'),'','');
	
	$r = array();
	
	if(count($institutions) > 0)
	{		
		foreach($institutions as $i)
		{			
			$edit = html_writer::link($url.'?op=edit&id='.$i->id,get_string('institutionadmin_tableedit', 'report_fitandproper'));
			$delete = html_writer::link($url.'?op=delete&id='.$i->id,get_string('institutionadmin_tabledelete', 'report_fitandproper'));
			$row = new html_table_row(array($i->code,$i->name,$edit,$delete));
			if($i->enabled == 0) $row->attributes = array('class'=>'faiscategorydisabled');
			$table->data[] = $row;
			//$table->data[] = array($i->code,$i->name,$edit,$delete);
		}
	}
	else
	{	
            $empty = new html_table_cell(get_string('institutionadmin_tablenorows', 'report_fitandproper'));
            $empty->colspan = '5';
            $row = new html_table_row(array($empty));
            $table->data[] = $row;   
            
	} 
	echo html_writer::table($table);
		
	echo '<p><a href="'.$url.'?op=add">'.get_string('institutionadmin_addnew', 'report_fitandproper').'</a></p>';
	echo $OUTPUT->box_end();
}

// Footer.
echo $OUTPUT->footer();

/**
 * Function to display a report of all the users linked to a institution 
 * @param integer ID of the institution being edited or deleted 
 */
function display_institution_links($institution_id)
{
	global $DB;

	/*
	 * Get the current institution
	 */
	$intitution = $DB->get_record('institution',array('id'=>$institution_id));
	
	/*
	 * Get all qualifications
	 */
	$qualifications = $DB->get_records_sql('SELECT moodle_user_id,COUNT(id) as total FROM {user_qualification} WHERE institution_id = ? AND deleted = 0 GROUP BY moodle_user_id',array($institution_id));
	
	/*
	 * Get all cpd activities
	 */
	$activities = $DB->get_records_sql('SELECT moodle_user_id,COUNT(id) as total FROM {user_cpd_activity} WHERE institution_id = ? AND deleted = 0 GROUP BY moodle_user_id',array($institution_id));
	
	/*
	 * Put all the qualifications and activities in one array for processing
	 */
	$links = array();
	foreach($qualifications as $q)
	{				
		@$links[$q->moodle_user_id]['qualifications'] = $links[$q->moodle_user_id]['qualifications'] + $q->total;
	}
	
	foreach($activities as $a)
	{		
		@$links[$a->moodle_user_id]['activities'] = $links[$a->moodle_user_id]['activities'] + $a->total;
	}
	
	/*
	 * Display the table
	 */
	echo '<h3>Users currently linked to '.$intitution->code.' ('.$intitution->name.') </h3>';
	echo '<table class="reportlist">';
	echo '<tr><th>'.get_string('institutionadmin_report_user_title', 'report_fitandproper').'</th><th class="leftborder">'.get_string('institutionadmin_report_quali_title', 'report_fitandproper').'</th><th class="leftborder">'.get_string('institutionadmin_report_cpd_title', 'report_fitandproper').'</th></tr>';
	
	if($links)
	{
		foreach($links as $user=>$l)
		{
			//get user name
			$username = $DB->get_record('user',array('id'=>$user),'firstname,lastname');
			
			$q = (isset($l['qualifications'])) ? $l['qualifications'] : 0;
			$a = (isset($l['activities'])) ? $l['activities'] : 0;
			echo '<tr><td>'.$username->firstname.' '.$username->lastname.'</td><td class="leftborder">'.$q.'</td><td class="leftborder">'.$a.'</td></tr>';
		}
	}else
	{
		echo '<tr><td colspan=3>'.get_string('faiscategoryadmin_report_no_users', 'report_fitandproper').'</td></tr>';
	}
	
	echo '</table>';
}