<?php
/**
 * Handles the AJAX call from the CPD Activity Add/Edit form, to get the sub categories from a selected top category
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewcpdactivities', get_context_instance(CONTEXT_SYSTEM));

$cid = (int)$_GET['cid'];

if($cid > 0)
{
	$categories = $DB->get_records('fais_sub_category',array('fais_category_id'=>$cid,'enabled'=>1,'deleted'=>0),'name','id,name');
	$count = count($categories); 
	if($count > 0)
	{
		$return = array('categories'=>$categories,'count'=>$count);
		print json_encode($return);
	}else
	{
		print json_encode(array('count'=>0));
	}
}
?>