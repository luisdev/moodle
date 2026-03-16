<?php
/**
 * Display all the RE Exam results, and give the user a CSV upload facility to update results
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once($CFG->libdir.'/csvlib.class.php');
require_once 'reresultsadmin_upload_form.php';
require_once 'reresultsadmin_report_form.php';

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

$iid = optional_param('iid', null, PARAM_INT);
$level = optional_param('level', null, PARAM_INT);

require_login();

require_capability('report/fitandproper:viewreresults', get_context_instance(CONTEXT_SYSTEM));

$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/reresultsadmin.php";

// Print the header.
admin_externalpage_setup('reresultsadmin');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('reresultsadmin_heading', 'report_fitandproper'));

//$table->attributes = array('align'=>'center');
$tablehead = array(get_string('reresultsadmin_tableheadsurname', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadtitle', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadinitials', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadid', 'report_fitandproper'),
		get_string('reresultsadmin_tableheademail', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadmobile', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadstatus', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadgroup', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadvenue', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadregistration', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadevent', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadexam', 'report_fitandproper'),
		get_string('reresultsadmin_tableheadresult', 'report_fitandproper'),
		);
//var_dump($CFG);
/*
 * Handle the CSV file upload event
 */
$upload_form = new reresultsadmin_upload_form(null);

$show_report = false;
if($upload_form->is_cancelled())
{
	redirect($url);
}
elseif($data = $upload_form->get_data())
{
	$iid = csv_import_reader::get_new_iid('results');
    $cir = new csv_import_reader($iid, 'results');
        
	$content = $upload_form->get_file_content('csvfile');	
	$readcount = $cir->load_csv_content($content, 'UTF-8', 'comma');
	
	$cir->close();
	if($cir->get_error() != null)
	{
		print_error('csvloaderror', '', $url);
	}else
	{
		/*
		 * If there is no error in the CSV file, display import report
		 */
		$report = get_results_import_report($iid,$cir,$data->level);
		
		display_results_import_report($report,$tablehead,$data->level,$readcount);
				
		$links_form = new reresultsadmin_report_form(null,array('iid'=>$iid,'level'=>$data->level));
		
		$links_form->display();
	}
	$show_report = true;
}

if($iid > 0 && $show_report == false)
{
	$links_form = new reresultsadmin_report_form(null);
	
	if($links_form->is_cancelled())
	{
		redirect($url);
	}elseif($data = $links_form->get_data())
	{
		/*
		 * Report accepted and now process the import
		 */
		$cir = new csv_import_reader($iid, 'results');
		$report = get_results_import_report($iid,$cir,$data->level);
		
		do_reresults_import($report,$data->level);
		$cir->close();
		$cir->cleanup();
		
		// Log.
		add_to_log(SITEID, 'RE Exam Results', ": Upload", "report/fitandproper/reresultsadmin.php",'RE Exam Resulta');
				
		redirect($url);
	}
}

if($iid == null)
{

	$upload_form = new reresultsadmin_upload_form(null);

	$upload_form->display();

	/*
	 * Display results list table
	 */
	echo $OUTPUT->box_start('reresultslist');
	
	$results = $DB->get_records_sql('SELECT r.re_level_id,l.name,COUNT(r.id) FROM {re_exam_result} r INNER JOIN mdl_re_level l ON (r.re_level_id = l.id) WHERE r.deleted = 0 GROUP BY r.re_level_id,l.name ORDER BY l.name');
	
	$level = 0;
	$level_total = 0;
	
	if(count($results) > 0)
	{		
		foreach($results as $r)
		{
			$res = $DB->get_records('re_exam_result',array('deleted'=>0,'re_level_id'=>$r->re_level_id),'surname');
			echo '<h3>'.$r->name.' ('.count($res).') </h3>';
			
			$table = new html_table();				
			$table->head = $tablehead;
			foreach($res as $rs)
			{
				$row = new html_table_row(array($rs->surname,$rs->title,$rs->initials,$rs->id_number,$rs->email,$rs->mobile,$rs->status,
					$rs->group_referer,$rs->venue,$rs->registration_ref,$rs->event_id,$rs->exam,$rs->result));				
				$table->data[] = $row;
			}
			echo html_writer::table($table);
		}
		
	}
	else
	{	
		$table = new html_table();
		$table->head = array('');
		$row = new html_table_row(array(get_string('reresultsadmin_tablenorows', 'report_fitandproper')));
		$row->attributes = array('class'=>'10');
		$table->data[] = $row;
	} 
	
	//echo html_writer::table($table);
	
	echo $OUTPUT->box_end();
	
	/*
	 * Display the CSV upload form
	 */
}

// Footer.
echo $OUTPUT->footer();

/**
 * Function to get a report of the re exam results imports
 * @param integer $iid ID of the uploaded CSV file 
 * @param object $cir The CSV file import class
 * @param integer $level The id of the selected re level
 * @return accociative array of the report 
 */
function get_results_import_report($iid,$cir,$level)
{
	global $DB;
	
	$arr_add = array();
	$arr_update = array();
	$arr_delete = array();
	$arr_unchange = array();
	$arr_ignore = array();
	
	//get list from database;
	$results = $DB->get_records('re_exam_result',array('deleted'=>0,'re_level_id'=>$level));
	
	$cir->init();
	while ($line = $cir->next())
	{
		$exam_id = check_exam($line,$level);
		if(!$exam_id)
		{
			$arr_ignore[] = array('line'=>$line,'errors'=>'Exam name not found in this RE Level');
			continue;
		}else
		{
			$line[13] = $exam_id;
		}
		
		$user_id = check_user($line,$level);
		if(!$user_id)
		{
			$arr_ignore[] = array('line'=>$line,'errors'=>'User not found on system');
			continue;
		}else
		{
			$line[14] = $user_id;
		}
		
		if(empty($line[12]))
		{
			$arr_ignore[] = array('line'=>$line,'errors'=>'No result specified');
			continue;
		}
		
		$in_db = false;
		$x=1;		
		foreach($results as $r)
		{			
			//get the exam name
			//$exam = $DB->get_record('re_exam',array('id'=>$results->))
			
			if((strtolower($line[0]) == strtolower($r->surname)) && (strtolower($line[3]) == strtolower($r->id_number)) && (strtolower($line[11]) == strtolower($r->exam)))
			{
				$line['db_id'] = $r->id;
				$in_db = true;
				$results[$r->id]->in_csv = true;				
									
				//check if qualification is updated or changed
				$unchange = true;
											
				if(strtolower($line[1]) != strtolower($r->title)) $unchange = false;
				if(strtolower($line[2]) != strtolower($r->initials)) $unchange = false;
				if(strtolower($line[4]) != strtolower($r->email)) $unchange = false;
				if(strtolower($line[5]) != strtolower($r->mobile)) $unchange = false;
				if(strtolower($line[6]) != strtolower($r->status)) $unchange = false;
				if(strtolower($line[7]) != strtolower($r->group_referer)) $unchange = false;
				if(strtolower($line[8]) != strtolower($r->venue)) $unchange = false;
				if(strtolower($line[9]) != strtolower($r->registration_ref)) $unchange = false;
				if(strtolower($line[10]) != strtolower($r->event_id)) $unchange = false;
				if(strtolower($line[12]) != strtolower($r->result)) $unchange = false;					
										
				if($unchange)
				{						
						$arr_unchange[$line[3]] = $line;
				}else
				{
						$arr_update[$line[3]] = array('u'=>$line,'c'=>$r);						
				}
			}
			$x++;
		}
		
		//this is a new entry
		if($in_db == false)
		{	
			$arr_add[$line[3]] = $line;		
		}		
	}
	
	/*
	 * Check which entries in the database to delete
	 */
//	foreach($results as $r)
//	{
//		if(!isset($r->in_csv) || $r->in_csv == false)
//		{
//			$arr_delete[] = $r;
//		}
//	}
	
	/*
	 * return an array of the report rows within their repective actions eg.add/update/delete/unchange/ingore
	 */
	return array('add'=>$arr_add,'update'=>$arr_update,'delete'=>$arr_delete,'unchange'=>$arr_unchange,'ignore'=>$arr_ignore);
}

/**
 * Function to validate a the exam name in a CSV file
 * @param array The row array
 * @return mixed ID of exam or false if exam does not exist 
 */
function check_exam($row,$level)
{
	global $DB;
	
	$exam = $DB->get_record('re_exam',array('name'=>$row[11],'deleted'=>0));
	
	if($exam)
	{
		return $exam->id;
	}else
	{
		return false;
	}
}

/**
 * Function to check if user exist in a CSV file
 * @param array The row array
 * @param $level integer The level ID
 * @return mixed ID of user or false if exam does not exist 
 */
function check_user($row,$level)
{
	global $DB;
	
	$user = $DB->get_record_select('user','lastname = ? AND idnumber = ?',array($row[0],$row[3]));
	
	if($user)
	{
		return $user->id;
	}else
	{
		return false;
	}
}

/**
 * Function to display the re exam results imports
 * @param array The report in an array   
 */
function display_results_import_report($report,$tablehead,$level_id,$count)
{
	global $DB;
	
	$level = $DB->get_record('re_level',array('id'=>$level_id));
	
	print '<h3>'.$level->name.' RE Exam Results processed: '.$count;
	/*
	 * Display add
	 */
	echo '<h3>'.get_string('reresultsadmin_report_add', 'report_fitandproper').': '.count($report['add']).'</h3>';
	if(count($report['add']) > 0)
	{
		$table = new html_table();
		$table->head = $tablehead;
		
		foreach($report['add'] as $q)
		{
			$row = new html_table_row(array($q[0],$q[1],$q[2],$q[3],$q[4],
				$q[5],$q[6],$q[7],$q[8],$q[9],$q[10],$q[11],$q[12]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display update
	 */
	echo '<h3>'.get_string('reresultsadmin_report_update', 'report_fitandproper').': '.count($report['update']).'</h3>';
	if(count($report['update']) > 0)
	{
		$table = new html_table();
		
		$head = array('');
		$head = array_merge($head,$tablehead);		
		$table->head = $head;
		
		foreach($report['update'] as $q)
		{
			$row = new html_table_row(array(get_string('reresultsadmin_report_update_current', 'report_fitandproper'),$q['c']->surname,$q['c']->title,$q['c']->initials,$q['c']->id_number,$q['c']->email,
				$q['c']->mobile,$q['c']->status,$q['c']->group_referer,$q['c']->venue,$q['c']->registration_ref,$q['c']->event_id,$q['c']->exam,$q['c']->result));
			$table->data[] = $row;
			
			$row = new html_table_row(array(get_string('reresultsadmin_report_update_update', 'report_fitandproper'),$q['u'][0],$q['u'][1],$q['u'][2],$q['u'][3],$q['u'][4],
				$q['u'][5],$q['u'][6],$q['u'][7],$q['u'][8],$q['u'][9],$q['u'][10],$q['u'][11],$q['u'][12]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display delete
	 * delete is a class object
	 */
	echo '<h3>'.get_string('reresultsadmin_report_delete', 'report_fitandproper').': '.count($report['delete']).'</h3>';
	if(count($report['delete']) > 0)
	{
		$table = new html_table();
		$table->head = $tablehead;
		
		foreach($report['delete'] as $q)
		{			
			$row = new html_table_row(array($q->surname,$q->title,$q->initials,$q->id_number,$q->email,
			$q->mobile,$q->status,$q->group_referer,$q->venue,$q->registration_ref,$q->event_id,$q->exam,$q->result));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display unchanged
	 */
	echo '<h3>'.get_string('reresultsadmin_report_unchange', 'report_fitandproper').': '.count($report['unchange']).'</h3>';
	if(count($report['unchange']) > 0)
	{
		$table = new html_table();
		$table->head = $tablehead;
		
		foreach($report['unchange'] as $q)
		{
			$row = new html_table_row(array($q[0],$q[1],$q[2],$q[3],$q[4],
				$q[5],$q[6],$q[7],$q[8],$q[9],$q[10],$q[11],$q[12]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display ignored
	 */
	echo '<h3>'.get_string('reresultsadmin_report_ignore', 'report_fitandproper').': '.count($report['ignore']).'</h3>';
	if(count($report['ignore']) > 0)
	{
		$head = array(get_string('reresultsadmin_report_ignore_error', 'report_fitandproper'));
		$head = array_merge($head,$tablehead);
		$table = new html_table();
		$table->head = $head;
		
		foreach($report['ignore'] as $q)
		{
			$errors = $q['errors'];
						
			$row = new html_table_row(array($errors,$q['line'][0],$q['line'][1],$q['line'][2],$q['line'][3],$q['line'][4],
				$q['line'][5],$q['line'][6],$q['line'][7],$q['line'][8],$q['line'][9],$q['line'][10],$q['line'][11],$q['line'][12]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
}

/**
 * Function that does the actual import to database
 * @param array The report data in an array
 * @param integer The id of the selected re level   
 */
function do_reresults_import($report,$level)
{
	global $DB;	
	
	/*
	 * Proccess the added qualifications
	 */
	foreach($report['add'] as $r)
	{
		$record = new stdClass();
		$record->surname = $r[0];
		$record->title = $r[1];
		$record->initials = $r[2];
		$record->id_number = $r[3];
		$record->email = $r[4];
		$record->mobile = $r[5];
		$record->status = $r[6];
		$record->group_referer = $r[7];
		$record->venue = $r[8];
		$record->registration_ref = $r[9];
		$record->event_id = $r[10];
		$record->exam = $r[11];
		$record->result = $r[12];
		$record->timecreated = time();
		$record->timemodified = time();
		$record->re_level_id = $level;
		$record->re_exam_id = $r[13];
		$record->moodle_user_id = $r[14];
				
		$DB->insert_record('re_exam_result',$record,false);
		unset($record);
	}
	
	/*
	 * Proccess the updated qualifications
	 */
	foreach($report['update'] as $r)
	{				
		$record = new stdClass();
		$record->surname = $r['u'][0];
		$record->title = $r['u'][1];
		$record->initials = $r['u'][2];
		$record->id_number = $r['u'][3];
		$record->email = $r['u'][4];
		$record->mobile = $r['u'][5];
		$record->status = $r['u'][6];
		$record->group_referer = $r['u'][7];
		$record->venue = $r['u'][8];
		$record->registration_ref = $r['u'][9];
		$record->event_id = $r['u'][10];
		$record->exam = $r['u'][11];
		$record->result = $r['u'][12];
		$record->timecreated = time();
		$record->timemodified = time();
		$record->re_level_id = $level;
		$record->re_exam_id = $r['u'][13];
		$record->moodle_user_id = $r['u'][14];
		
		$DB->insert_record('re_exam_result',$record,false);
		
		//delete old record
		$record = new stdClass();
		$record->id = $r['u']['db_id'];		
		$record->deleted = 1;
		$record->timemodified = time();
		$DB->update_record('re_exam_result',$record);
	}
	
	/*
	 * Proccess the deleted qualifications
	 */
	foreach($report['delete'] as $r)
	{		
		$record = new stdClass();
		$record->id = $r->id;		
//		$record->deleted = 1;
		$record->timemodified = time();
		$DB->update_record('re_exam_result',$record);
	}
}