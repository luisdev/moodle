<?php
/**
 * Display a report of all the content link to a category that is being updated
 * @param object $form_data The data from the edit form
 * @param object $edit_category The data from the category being edited/deleted
 */
 
function display_category_links($form_data,$edit_category)
{
	global $DB;
		
	//get category name when it is deleted
	if($form_data->op == 'delete')
	{
		$form_data->name = $edit_category->name;
	}
	
	if($form_data->type == 'top')
	{
		$sub = $DB->get_records('fais_sub_category',array('fais_category_id'=>$form_data->category,'deleted'=>0));		
				
		$cpd_activities = array();
		$qualifications = array();
		$re_levels = array();
		
		foreach($sub as $s)
		{
			//check links for the sub category			
			$cpd_activities += check_cpd_activities_links($s->id);			
			$re_levels += check_relevels_links($s->id);
		}
		
		//get categories
		$qualifications += check_qualifications_links($form_data->category);
		
		display_links_table($edit_category,$cpd_activities,$qualifications,$re_levels,$sub);
		
		//check if they are trying to move a top category to a sub category
		if((isset($form_data->parent) && $form_data->parent > 0) || $form_data->op == 'delete')
		{
			if(count($sub) > 0 || count($cpd_activities) > 0 || count($qualifications) > 0 || count($re_levels) > 0)
			{
				$can_save = false;				
			}else
			{
				$can_save = true;
			}					
		}else
		{
			$can_save = true;
		}
		
		$form = new faiscategoryadmin_links_form(null,array('edit_form'=>$form_data,'can_save'=>$can_save));
		
		if($data = $form->get_data())
		{
		}else
		{
			$form->display();
		}		
	}else
	{
		$cpd_activities = array();
		$qualifications = array();
		$re_levels = array();
		
		//check links for the sub category
		$cpd_activities = check_cpd_activities_links($edit_category->id);			
		//$qualifications = check_qualifications_links($edit_category->id);
		$re_levels = check_relevels_links($edit_category->id);
		
		display_links_table($edit_category,$cpd_activities,$qualifications,$re_levels);
		
		//check if they are trying to move a sub category to a top category
		if((isset($form_data->parent) && $form_data->parent == 0) || $form_data->op == 'delete')
		{
			if(count($cpd_activities) > 0 || count($qualifications) > 0 || count($re_levels) > 0)
			{
				$can_save = false;				
			}else
			{
				$can_save = true;
			}					
		}else
		{
			$can_save = true;
		}
		
		$form = new faiscategoryadmin_links_form(null,array('edit_form'=>$form_data,'can_save'=>$can_save));
		
		if($data = $form->get_data())
		{
		}else
		{
			$form->display();
		}
	}
}

/**
 * Display the links table
 * @param object $category The FAIS category
 * @param array Array of CPD Activities
 * @param array Array of Qualifications
 * @param array Array of RE Levels
 * @param array Array of Sub categories
 */
function display_links_table($category,$cpd_activities,$qualifications,$re_levels,$sub_categories = null)
{
	echo '<div id="faiseditreport">';
	if(isset($sub_categories))
	{	
		echo '<table class="reportlist">';
		echo '<tr><th>'.get_string('faiscategoryadmin_report_subcategory_title', 'report_fitandproper').' '.$category->name.':'.'</th></tr>';
		
		if($sub_categories)
		{
			foreach($sub_categories as $s)
			{		
				echo '<tr><td>'.$s->name.'</td></tr>';
			}
		}else
		{
			echo '<tr><td>'.get_string('faiscategoryadmin_report_no_subcategory', 'report_fitandproper').'</td></tr>';
		}
		echo '</table>';
	}
	
	//display linked cpd activities
	echo '<table class="reportlist">';
    echo '<tr><th>'.get_string('faiscategoryadmin_report_cpdactivity_title', 'report_fitandproper').' '.$category->name.':'.'</th><th class="leftborder">'.get_string('faiscategoryadmin_report_users', 'report_fitandproper').'</th></tr>';	
	
	if($cpd_activities)
	{
		foreach($cpd_activities as $c)
		{
			echo '<tr><td>'.$c->name.' ('.$c->code.')</td><td class="leftborder">'.get_linked_count('cpd_activity',$c->id).'</td></tr>';
		}
	}else
	{
		echo '<tr><td>'.get_string('faiscategoryadmin_report_no_cpdactivity', 'report_fitandproper').'</td></tr>';
	}
	echo '</table>';
	
	//display linked qualifications
	echo '<table class="reportlist">';
	echo '<tr><th>'.get_string('faiscategoryadmin_report_qualifications_title', 'report_fitandproper').' '.$category->name.':'.'</th><th class="leftborder">'.get_string('faiscategoryadmin_report_users', 'report_fitandproper').'</th></tr>';
	
	if($qualifications)
	{
		foreach($qualifications as $q)
		{
			echo '<tr><td>'.$q->qualification_number.' ('.$q->title.')</td><td class="leftborder">'.get_linked_count('qualification',$q->id).'</td></tr>';
		}		
	}else
	{
		echo '<tr><td>'.get_string('faiscategoryadmin_report_no_qualification', 'report_fitandproper').'</td></tr>';
	}
	echo '</table>';
	
	//display linked re_levels
	echo '<table class="reportlist">';
	echo '<tr><th>'.get_string('faiscategoryadmin_report_relevels_title', 'report_fitandproper').' '.$category->name.':'.'</th><th class="leftborder">'.get_string('faiscategoryadmin_report_reexams', 'report_fitandproper').'</th></tr>';
	if($re_levels)
	{
		foreach($re_levels as $r)
		{
			echo '<tr><td>'.$r->name.'</td><td class="leftborder">'.get_linked_count('re_level',$r->id).'</td></tr>';
		}
	}else
	{
		echo '<tr><td>'.get_string('faiscategoryadmin_report_no_relevel', 'report_fitandproper').'</td></tr>';
	}
	echo '</table>';
	
	echo '</div>';
}

/**
 * Get a list of CPD Activities that links to a FAIS sub category
 * @param integer $id The id of the FAIS sub category
 * @return array Array of CPD Activities
 */
function check_cpd_activities_links($id)
{
	global $DB;
	
	$records = $DB->get_records_sql('SELECT c.* FROM {cpd_activity_fais_sub_cat} cs INNER JOIN {cpd_activity} c ON (cs.cpd_activity_id = c.id) WHERE cs.fais_sub_category_id = ? and c.deleted = ?',array($id,0));
		
	return $records;
}

/**
 * Get a list of Qualifications that links to a FAIS sub category
 * @param integer $id The id of the FAIS sub category
 * @return array Array of Qualifications
 */
function check_qualifications_links($id)
{
	global $DB;
	
	$records = $DB->get_records_sql('SELECT q.* FROM {qualification} q INNER JOIN {fais_category} fc ON (q.fais_category_id = fc.id) WHERE fc.id = ? and q.deleted = ?',array($id,0));
	
	return $records;
}

/**
 * Get a list of RE Levels that links to a FAIS sub category
 * @param integer $id The id of the FAIS sub category
 * @return array Array of RE Levels
 */
function check_relevels_links($id)
{
	global $DB;
	
	$records = $DB->get_records_sql('SELECT r.* FROM {re_level_fais_sub_cat} rs INNER JOIN {re_level} r ON (rs.re_level_id = r.id) WHERE rs.fais_sub_category_id = ? and r.deleted = ?',array($id,0));
	
	return $records;
}

/**
 * Get total number of users/exams linked to a CPD Activity/Qualification/RE Level
 * @param string $type The type of link cpd_activity/qualification/re_level
 * @param integer $id The id of the CPD Activity/Qualification/RE Level
 * @return integer The total count of linked types
 */
function get_linked_count($type,$id)
{
	global $DB;
	
	if($type == 're_level')
	{
		$users = $DB->get_record_sql('SELECT COUNT(id) as total FROM {re_exam} WHERE re_level_id = ? AND deleted = 0',array($id));
	}else
	{
		$users = $DB->get_record_sql('SELECT COUNT(id) as total FROM {user_'.$type.'} WHERE '.$type.'_id = ? AND deleted = 0',array($id));
	}
	
	return $users->total;
}