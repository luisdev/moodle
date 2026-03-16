<?php
/**
 * Display the list of RE Exam levels and RE Exams, and let the user add/edit exams
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('reexamadmin_level_edit_form.php');
require_once('reexamadmin_level_links_form.php');
require_once('reexamadmin_exam_edit_form.php');
require_once('reexamadmin_exam_links_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewreexams', get_context_instance(CONTEXT_SYSTEM));

// Print the header.
admin_externalpage_setup('reexamadmin');

$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);
$type = optional_param('type', null,PARAM_TEXT);
$step = optional_param('step', null,PARAM_INTEGER);

$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamadmin.php";

echo $OUTPUT->header();	
echo $OUTPUT->heading(get_string('reexamadmin_heading', 'report_fitandproper'));

/*
 * Check if user requested an add or edit re exam or level
 */
$display = true;
if($op == 'add' || $op == 'edit' || $op == 'delete')
{
	
	if($type == 'top')
	{
		// Include the required JavaScript.
		$jsmodule = array(
                'name' => 'report_fitandproper',
                'fullpath' => '/admin/report/fitandproper/module.js',
                'requires' => array("overlay", "anim", "plugin")); //on this line you are loading three other YUI modules
		$PAGE->requires->js_init_call('M.report_fitandproper.init',null,false,$jsmodule);
	
		$edit_form = new reexamadmin_level_edit_form(null,array('op'=>$op,'id'=>$id,'type'=>$type));
		$data = $edit_form->get_data();
	
		if($edit_form->is_cancelled())
		{
			redirect($url);
		}elseif($data || $step == 2 || $op == 'delete')
		{
			if($op == 'add')
			{
				$record = new stdClass();								
				$record->name = $data->name;				
				$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;			
				$record->timemodified = time();
				$record->timecreated = time();
				$ins_id = $DB->insert_record('re_level', $record, true, false);
				
				if(isset($_POST['subcategory']))
				{
					foreach($_POST['subcategory'] as $catid)
					{
						$cat_record = new stdClass();
						$cat_record->re_level_id = $ins_id;
						$cat_record->fais_sub_category_id = $catid;
						$DB->insert_record('re_level_fais_sub_cat', $cat_record, false, false);
					}
				}
				
				// Log.
				add_to_log(SITEID, 'RE Level', ": Add", "report/fitandproper/releveladmin.php",$record->name);
				redirect($url);
			}			
			if($op == 'edit' || $op == 'delete')
			{
				$links_form = new reexamadmin_level_links_form(null,array('edit_form'=>$data,'id'=>$id,'op'=>$op,'type'=>$type));
				
				if($links_form->is_cancelled())
				{				
					redirect($url);
				}		
				if($ldata = $links_form->get_data())
				{
					if($op == 'edit')
					{
						$record = new stdClass();
						$record->id = $id;							
						$record->name = $ldata->name;				
						$record->enabled = (isset($ldata->enabled)) ? (int)$ldata->enabled : 0;			
						$record->timemodified = time();
						$DB->update_record('re_level', $record, false);
						
						$DB->delete_records('re_level_fais_sub_cat',array('re_level_id'=>$record->id));
						if(isset($_POST['subcategory']))
						{
							foreach($_POST['subcategory'] as $catid)
							{
								$cat_record = new stdClass();
								$cat_record->re_level_id = $id;
								$cat_record->fais_sub_category_id = $catid;
								$DB->insert_record('re_level_fais_sub_cat', $cat_record, false, false);
							}
						}
						
						// Log.
						add_to_log(SITEID, 'RE Level', ": Edit", "report/fitandproper/releveladmin.php",$record->name);
						redirect($url);
					}elseif($op == 'delete')
					{
                                                require_capability('report/fitandproper:deletereexams', get_context_instance(CONTEXT_SYSTEM));
						$record = new stdClass();
						$record->id = $id;
						$record->enabled = 0;
						$record->deleted = 1;
						$record->timemodified = time();
						$DB->update_record('re_level', $record, false);
						
						if($ldata->replace_level == '0')
						{
							$DB->set_field('re_exam', 'deleted', 1, array('re_level_id'=>$ldata->id));
							$DB->set_field('re_exam_result', 'deleted', 1, array('re_level_id'=>$ldata->id));
						}else
						{
							$DB->set_field('re_exam', 're_level_id', $ldata->replace_level, array('re_level_id'=>$ldata->id));
							$DB->set_field('re_exam_result', 're_level_id', $ldata->replace_level, array('re_level_id'=>$ldata->id));
						}
						
						// Log.
						$re_name = $DB->get_record('re_level',array('id'=>$id));
						add_to_log(SITEID, 'RE Level', ": Delete", "report/fitandproper/releveladmin.php",$re_name->name);
						redirect($url);
					}
				}else
				{
					display_relevel_links($id);
				
					$links_form->display();
				}
			}						
		}else
		{
			$edit_form->display();
		}
		$display = false;
	}else
	{
		$edit_form = new reexamadmin_exam_edit_form(null,array('op'=>$op,'id'=>$id,'type'=>$type));
		$data = $edit_form->get_data();
	
		if($edit_form->is_cancelled())
		{
			redirect($url);
		}elseif($data || $step == 2 || $op == 'delete')
		{
			if($op == 'add')
			{
				$record = new stdClass();								
				$record->re_level_id = $data->level;
				$record->name = $data->name;
				$record->exam_number = $data->number;
				$record->pass_mark = $data->pass;	
				$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;			
				$record->timemodified = time();
				$record->timecreated = time();
				$ins_id = $DB->insert_record('re_exam', $record, true, false);
				
				// Log.
				add_to_log(SITEID, 'RE Exam', ": Add", "report/fitandproper/releveladmin.php",$record->name);
				redirect($url);
			}
			if($op == 'edit' || $op == 'delete')
			{
				$links_form = new reexamadmin_exam_links_form(null,array('edit_form'=>$data,'id'=>$id,'op'=>$op,'type'=>$type));
				
				if($links_form->is_cancelled())
				{				
					redirect($url);
				}		
				if($ldata = $links_form->get_data())
				{
					if($op == 'edit')
					{
						$record = new stdClass();
						$record->id = $id;					
						$record->re_level_id = $ldata->level;
						$record->name = $ldata->name;
						$record->exam_number = $ldata->number;
						$record->pass_mark = $ldata->pass;	
						$record->enabled = (isset($ldata->enabled)) ? (int)$ldata->enabled : 0;			
						$record->timemodified = time();					
						$DB->update_record('re_exam', $record);
						
						// Log.
						add_to_log(SITEID, 'RE Exam', ": Edit", "report/fitandproper/releveladmin.php",$record->name);
						redirect($url);
					}elseif($op == 'delete')
					{
                                                require_capability('report/fitandproper:deletereexams', get_context_instance(CONTEXT_SYSTEM));
						$record = new stdClass();
						$record->id = $ldata->id;
						$record->enabled = 0;
						$record->deleted = 1;
						$record->timemodified = time();
						$DB->update_record('re_exam', $record);
						
						// Log.
						$re_name = $DB->get_record('re_exam',array('id'=>$ldata->id));
						add_to_log(SITEID, 'RE Exam', ": Delete", "report/fitandproper/releveladmin.php",$re_name->name);
						redirect($url);
					}
				}else
				{
					display_reexam_links($id);
				
					$links_form->display();
				}
			}
		}else
		{
			$edit_form->display();
		}
		$display = false;
	}
}

if($display)
{
			
		//add new exam button
		echo '<div id="reexamadd">';
		echo '<div id="frmreexamadd">';	
		echo '<form action="'.$url.'?op=add&type=top" mothod="GET">';
		echo '<input type="hidden" name="op" value="add" />';
		echo '<input type="hidden" name="type" value="top" />';
		echo '<input type="submit" value="Add a New RE Level" />';
		echo '</form>';
		echo '</div>';
		echo '<div id="frmreexamadd" style="margin-bottom:20px">';
		echo '<form action="'.$url.'?op=add&type=sub" mothod="GET">';
		echo '<input type="hidden" name="op" value="add" />';
		echo '<input type="hidden" name="type" value="sub" />';
		echo '<input type="submit" value="Add a New RE Exam" />';
		echo '</form>';
		echo '</div>';
		echo '</div>';
		echo '<div style="clear:both;margin-bottom:20px"></div>';
		
		
		//get all enabled RE Exam levels
		$re_exam_levels = $DB->get_records('re_level',array('deleted'=>0),'name');
	
		//display table with exams
		echo '<div class="faiscontent">';
		echo '<table align="center" id="faiscategorylist">';
		echo '<tr><th>'.get_string('reexamadmin_tablehead', 'report_fitandproper').'</th><th>'.get_string('reexamadmin_tableedit', 'report_fitandproper').'</th></tr>';
			
		//loop through categories
		if($re_exam_levels)
		{
			foreach($re_exam_levels as $level)
			{
				$class_disabled = ($level->enabled == 0) ? ' class="faiscategorydisabled" ' : '';
				echo '<tr><td'.$class_disabled.'>'.$level->name.'</td><td>'.
					'<a class="editicon" href="'.$url.'?op=edit&id='.$level->id.'&type=top"><img src="pix/edit.gif" title="Edit" " /></a>'.
					'<a class="editicon" href="'.$url.'?op=delete&id='.$level->id.'&type=top"><img src="pix/delete.gif" title="Delete" onClick="return confirm(\'Are you sure you want to delete this level?\');"/></a>';
					//if($level->enabled == 1) print '<a class="editicon" href="'.$url.'?op=add&id='.$level->id.'"><img src="pix/add.gif" title="Add" /></a></td></tr>';
				
				//get the level's exams
				$re_exams = $DB->get_records('re_exam',array('re_level_id'=>$level->id,'deleted'=>0),'name');
				
				foreach($re_exams as $exam)
				{
					$class_disabled = ($exam->enabled == 0) ? 'faiscategorydisabled' : '';
					echo '<tr><td class="subcatlist '.$class_disabled.'">'.$exam->name.'</td><td>'.
						'<a class="editicon" href="'.$url.'?op=edit&id='.$exam->id.'&type=sub"><img src="pix/edit.gif" title="Edit" /></a>'.
						'<a class="editicon" href="'.$url.'?op=delete&id='.$exam->id.'&type=sub"><img src="pix/delete.gif" title="Delete" onClick="return confirm(\'Are you sure you want to delete this exam?\');"/></a></td></tr>';
				}	
			}
		}else
		{
			echo '<tr><td>'.get_string('reexamadmin_nodisplay', 'report_fitandproper').'</td></tr>';
		}
	
		echo '</table>';	
		echo '</div>';
		
		//add new exam button
		echo '<div id="reexamadd">';
		echo '<div id="frmreexamadd">';	
		echo '<form action="'.$url.'?op=add&type=top" mothod="GET">';
		echo '<input type="hidden" name="op" value="add" />';
		echo '<input type="hidden" name="type" value="top" />';
		echo '<input type="submit" value="Add a New RE Level" />';
		echo '</form>';
		echo '</div>';
		echo '<div id="frmreexamadd">';
		echo '<form action="'.$url.'?op=add&type=sub" mothod="GET">';
		echo '<input type="hidden" name="op" value="add" />';
		echo '<input type="hidden" name="type" value="sub" />';
		echo '<input type="submit" value="Add a New RE Exam" />';
		echo '</form>';
		echo '</div>';
		echo '</div>';
		echo '<div style="clear:both"></div>';	
		
}
// Footer.
echo $OUTPUT->footer();

/**
 * Function to display a report of all the RE Exams linked to a RE Level
 * @param $re_level integer ID of the RE Level being edited or deleted 
 */
function display_relevel_links($re_level)
{
	global $DB;
	
	$re_level_details = $DB->get_record('re_level',array('id'=>$re_level));
	
	$re_exams = $DB->get_records('re_exam',array('re_level_id'=>$re_level,'deleted'=>0));
	
	/*
	 * Display the table
	 */
	echo '<h3>'.get_string('reexamadmin_report_heading', 'report_fitandproper').' '.$re_level_details->name.'</h3>';	
	$table = new html_table();
	//$table->attributes = array('class'=>'center');
	$table->head = array(get_string('reexamadmin_report_exam_name', 'report_fitandproper'),get_string('reexamadmin_report_exam_code', 'report_fitandproper'),get_string('reexamadmin_report_grades_uploaded', 'report_fitandproper'));
	
	if($re_exams)
	{
		foreach($re_exams as $exam)
		{
			/*
			 * Get exam results for exam  
			 */
			$r_count = $DB->count_records('re_exam_result',array('re_exam_id'=>$exam->id,'deleted'=>0));
			
			$row = array($exam->name,$exam->exam_number,$r_count);
			$table->data[] = $row;			
		}
	}else
	{
		$row = array(get_string('reexamadmin_report_no_exams', 'report_fitandproper'));
		$table->data[] = $row;		
	}
	echo html_writer::table($table);
}

/**
 * Function to display a report of all the Users linked to a RE Exam
 * @param $re_exam integer ID of the RE Exam being edited or deleted 
 */
function display_reexam_links($re_exam)
{
	global $DB;
	
	$re_exam_details = $DB->get_record('re_exam',array('id'=>$re_exam));
	
	$re_exam_users = $DB->get_records('re_exam_result',array('re_exam_id'=>$re_exam,'deleted'=>0));
	
	/*
	 * Display the table
	 */
	echo '<h3>'.get_string('reexamadmin_report_exam_heading', 'report_fitandproper').' '.$re_exam_details->name.'</h3>';	
	$table = new html_table();
	//$table->attributes = array('class'=>'center');
	$table->head = array(get_string('reexamadmin_report_exam_user', 'report_fitandproper'),get_string('reexamadmin_report_exam_grade', 'report_fitandproper'));
	
	if($re_exam_users)
	{
		foreach($re_exam_users as $exam)
		{
			
			$row = array($exam->title.' '.$exam->initials.' '.$exam->surname,$exam->result);
			$table->data[] = $row;		
		}
	}else
	{
		$row = array(get_string('reexamadmin_report_no_exam_user', 'report_fitandproper'));
		$table->data[] = $row;		
	}
	echo html_writer::table($table);
}