<?php
/**
 * Handles the AJAX call from the CPD Activity Manager Add/Edit form, to get the category/sub categories/hors from a selected CPD Activity
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewcpdactivitymanager', get_context_instance(CONTEXT_SYSTEM));

$aid = (int)$_GET['aid'];

if($aid > 0)
{
	$sql = 'SELECT sc.name AS subcategory,c.name AS topcategory,a.hours FROM {cpd_activity} a INNER JOIN {cpd_activity_fais_sub_cat} ascl ON (ascl.cpd_activity_id = a.id) INNER JOIN {fais_sub_category} sc ON (ascl.fais_sub_category_id = sc.id) INNER JOIN {fais_category} c ON (sc.fais_category_id = c.id) WHERE a.id = ? AND sc.deleted != 1';
	
	$sub_cats = $DB->get_records_sql($sql,array($aid));
	$count = count($sub_cats);
	$return = array();
	if($count > 0)
	{
		$return['count'] = $count;
		foreach($sub_cats as $s)
		{
			$return['hours'] = $s->hours;
			$return['category'] = $s->topcategory;
			$return['subcategories'][] = $s->subcategory;
		}
				
		print json_encode($return);
	}else
	{
		print json_encode(array('count'=>0));
	}
}
?>