<?php
/**
 * Display the list of FAIS categories and sub-categories, and let the user add/edit categories
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
//require_once('faiscategorylinks.php');
//require_once('faiscategoryadmin_edit_form.php');
//require_once('faiscategoryadmin_links_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewfaiscategories', get_context_instance(CONTEXT_SYSTEM));

// Print the header.
admin_externalpage_setup('fiascategoryadmin');

echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('faiscategoryadmin_heading', 'report_fitandproper'));

	//print into text
	echo '<p id="intro">', get_string('faiscategoryadmin_intro', 'report_fitandproper') , '</p>';

	//get all enabled FAIS categories
	$fais_categories = $DB->get_records('fais_category',array('deleted'=>0),'name');

	//display table with categories
	echo '<div class="faiscontent">';
	echo '<table align="center" id="faiscategorylist">';
	echo '<tr><th>'.get_string('faiscategoryadmin_tablehead', 'report_fitandproper').'</th><th>'.get_string('faiscategoryadmin_tableedit', 'report_fitandproper').'</th></tr>';
	
	$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategories.php";
	
	//loop through categories
	if($fais_categories)
	{
		foreach($fais_categories as $category)
		{
			$class_disabled = ($category->enabled == 0) ? ' class="faiscategorydisabled" ' : '';
			echo '<tr><td'.$class_disabled.'>'.$category->name.'</td><td>'.
				'<a class="editicon" href="'.$url.'?op=edit&category='.$category->id.'&type=top"><img src="pix/edit.gif" title="Edit" " /></a>'.
				'<a class="editicon" href="'.$url.'?op=delete&category='.$category->id.'&type=top"><img src="pix/delete.gif" title="Delete" onClick="return confirm(\'Are you sure you want to delete this category?\');"/></a>';
				if($category->enabled == 1) print '<a class="editicon" href="'.$url.'?op=add&category='.$category->id.'"><img src="pix/add.gif" title="Add" /></a></td></tr>';
			
			//get the top category's sub categories
			$fais_sub_categories = $DB->get_records('fais_sub_category',array('fais_category_id'=>$category->id,'deleted'=>0),'name');
			
			foreach($fais_sub_categories as $sub_category)
			{
				$class_disabled = ($sub_category->enabled == 0) ? 'faiscategorydisabled' : '';
				echo '<tr><td class="subcatlist '.$class_disabled.'">'.$sub_category->name.'</td><td>'.
					'<a class="editicon" href="'.$url.'?op=edit&category='.$sub_category->id.'&type=sub"><img src="pix/edit.gif" title="Edit" /></a>'.
					'<a class="editicon" href="'.$url.'?op=delete&category='.$sub_category->id.'&type=sub"><img src="pix/delete.gif" title="Delete" onClick="return confirm(\'Are you sure you want to delete this category?\');"/></a></td></tr>';
			}	
		}
	}else
	{
		echo '<tr><td>'.get_string('faiscategoryadmin_nodisplay', 'report_fitandproper').'</td></tr>';
	}

	echo '</table>';	
	echo '</div>';
	
	//add new category button
	echo '<div id="faisaddcat">';
	echo '<form action="'.$url.'?op=add&type=top" mothod="GET">';
	echo '<input type="hidden" name="op" value="add" />';
	echo '<input type="hidden" name="type" value="top" />';
	echo '<input type="submit" value="Add FAIS Category" />';
	echo '</form>';
	echo '</div>';	

// Footer.
echo $OUTPUT->footer();

