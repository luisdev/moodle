<?php
require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('faiscategorylinks.php');
require_once('faiscategoryadmin_edit_form.php');
require_once('faiscategoryadmin_links_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_capability('report/fitandproper:viewfaiscategories', get_context_instance(CONTEXT_SYSTEM));

// Print the header.
admin_externalpage_setup('fiascategoryadmin');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('faiscategoryadmin_heading', 'report_fitandproper'));

 //check if user wants to edit or delete a category
$op = optional_param('op', null,PARAM_TEXT);
$category = optional_param('category', null,PARAM_INTEGER);
$type = optional_param('type', null,PARAM_TEXT);
$save_now = optional_param('save_now', null,PARAM_INTEGER);

	
//$saved = display_category_edit_form($op,$category,$type);

/**
 * Displays a form to edit/add a FAIS category 
 */ 

if($op == 'edit' || $op == 'add')
{
	global $DB;
	
	$saved = false;
	if($op == 'add')
	{
		$edit_form = new faiscategoryadmin_edit_form(null,array('top_category'=>$category,'op'=>'add'));
		
		//save data if form submitted
		if($edit_form->is_cancelled())
		{
			redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
		}		
		if ($data = $edit_form->get_data())
		{
			if($data->parent > 0)
			{				
				$record = new stdClass();
				$record->name = $data->name;
				$record->code = $data->code;
				$record->description = $data->description;
				$record->fais_category_id = (int)$data->parent;
				$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;
				$record->timecreated = time();				
				$DB->insert_record('fais_sub_category', $record, false, false);
				
				// Log.
				add_to_log(SITEID, 'FAIS Sub Category', ": Add", "report/fitandproper/faiscategories.php",$record->name);
				
				redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
			}else
			{
				$record = new stdClass();
				$record->name = $data->name;
				$record->code = $data->code;
				$record->description = $data->description;				
				$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;
				$record->timecreated = time();				
				$DB->insert_record('fais_category', $record, false, false);
				
				// Log.
				add_to_log(SITEID, 'FAIS Category', ": Add", "report/fitandproper/faiscategories.php",$record->name);
				
				redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
			}			
		}else
		{
			echo '<div class="faiseditform">';
			$edit_form->display();
			echo '</div>';
		}
	}else
	{		
		//display category edit form
				
		if($type == 'top')
		{
			$db_table = 'fais_category';			
		}else
		{
			$db_table = 'fais_sub_category';
		}
		
		$edit_category = $DB->get_record($db_table,array('id'=>$category));
		$top_category = (isset($edit_category->fais_category_id)) ? $edit_category->fais_category_id : 0;
				
		$links_form = new faiscategoryadmin_links_form(null);
				
		$edit_form = new faiscategoryadmin_edit_form(null,array('top_category'=>$top_category,'op'=>'edit','edit_category'=>$edit_category,'type'=>$type));		
		
		if($links_form->is_cancelled())
		{
			redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
		}elseif($data = $links_form->get_data())
		{	
			if($data->type == 'top')
			{
				$db_table = 'fais_category';
				$log = 'FAIS Category';
			}else
			{
				$db_table = 'fais_sub_category';
				$log = 'FAIS Sub Category';
			}
				
			if($data->type == 'top' && $data->parent > 0)
			{
				//move top category to sub category table
				$record = new stdClass();				
				$record->name = $data->name;
				$record->code = $data->code;
				$record->fais_category_id = (int)$data->parent;
				$record->description = $data->description;				
				$record->enabled = (int)$data->enabled;
				$record->timecreated = time();
				$record->timemodified = time();
				$insert_id = $DB->insert_record('fais_sub_category', $record);
				
				if($insert_id)
				{
					$record->id = $data->category;
					$record->enabled = 0;
					$record->deleted = 1;
					$record->timemodified = time();
					$DB->update_record('fais_category', $record);
					
					// Log.
					add_to_log(SITEID, $log, ": Edit", "report/fitandproper/faiscategories.php",$record->name);
					
					redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
				}				
				
			}elseif($data->type == 'sub' && $data->parent == 0)
			{
				//move sub category to top category
				$record = new stdClass();
				
				$record->name = $data->name;
				$record->code = $data->code;
				$record->description = $data->description;				
				$record->enabled = (int)$data->enabled;
				$record->timecreated = time();
				$record->timemodified = time();				
				$insert_id = $DB->insert_record('fais_category', $record);
				
				if($insert_id)
				{
					$record->id = $data->category;
					$record->enabled = 0;
					$record->deleted = 1;
					$record->timemodified = time();
					$DB->update_record('fais_sub_category', $record);
					
					// Log.
					add_to_log(SITEID, $log, ": Edit", "report/fitandproper/faiscategories.php",$record->name);
					
					redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
				}				
			}else
			{				
				$record = new stdClass();
				$record->id = $data->category;
				$record->name = $data->name;
				$record->code = $data->code;
				$record->description = $data->description;				
				$record->enabled = (int)$data->enabled;				
				$record->timemodified = time();				
				if($db_table == 'fais_sub_category') $record->fais_category_id = $data->parent;
				$DB->update_record($db_table, $record);
				
				// Log.
				add_to_log(SITEID, $log, ": Edit", "report/fitandproper/faiscategories.php",$record->name);
				
				redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
			}	
		}
		
		if($edit_form->is_cancelled())
		{
			redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
		}elseif ($data = $edit_form->get_data())
		{
			display_category_links($data,$edit_category);			
		}else
		{
			echo '<div class="faiseditform">';
			$edit_form->display();
			echo '</div>';
		}
	}		
}elseif($op == 'delete')
{
	require_capability('report/fitandproper:deletefaiscategories', get_context_instance(CONTEXT_SYSTEM));
	
	//delete category
	$db_table = ($type == 'top') ? 'fais_category' : 'fais_sub_category';
	
	$delete_category = $DB->get_record($db_table,array('id'=>$category));
	
	$links_form = new faiscategoryadmin_links_form(null);
	if($links_form->is_cancelled())
	{
		redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
	}elseif ($data = $links_form->get_data())
	{
		$record = new stdClass();
		$record->id = $data->category;
                $record->code = $data->code;
		$record->name = $data->name;
		$record->enabled = 0;
		$record->deleted = 1;		
		$record->timemodified = time();
		
		if($data->type == 'top')
		{
			$db_table = 'fais_category';
			$log = 'FAIS Category';
		}else
		{
			$db_table = 'fais_sub_category';
			$log = 'FAIS Sub Category';
		}
		$DB->update_record($db_table, $record);
		
		// Log.
		add_to_log(SITEID, $log, ": Delete", "report/fitandproper/faiscategories.php",$record->name);
		
		redirect("$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php");
	}else
	{	
		$form_data = new stdClass();
		$form_data->category = $category;
		$form_data->op = 'delete';
		$form_data->type = $type;
		
		display_category_links($form_data,$delete_category);
	}
}

// Footer.
echo $OUTPUT->footer();