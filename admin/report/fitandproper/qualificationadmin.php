<?php
/**
 * Display all the Qualifications, and give the user a CSV upload facility to update qualifications
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once($CFG->libdir.'/csvlib.class.php');
require_once 'qualificationadmin_upload_form.php';
require_once 'qualificationadmin_report_form.php';
require_once('qualificationadmin_filter_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

$iid = optional_param('iid', null, PARAM_INT);
$cat_id = optional_param('cat_id', null, PARAM_INT);

require_login();

require_capability('report/fitandproper:viewqualifications', get_context_instance(CONTEXT_SYSTEM));

$filter_code = optional_param('filter_code', null,PARAM_INTEGER);
$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationadmin.php";

// Print the header.
admin_externalpage_setup('qualificationadmin');
echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('qualificationadmin_heading', 'report_fitandproper'));

//$table->attributes = array('align'=>'center');
$tablehead = array(get_string('qualificationadmin_tableheadno', 'report_fitandproper'),
		get_string('qualificationadmin_tableheadtitle', 'report_fitandproper'),
		get_string('qualificationadmin_tableheadid', 'report_fitandproper'),
		get_string('qualificationadmin_tableheadlevel', 'report_fitandproper'),
		get_string('qualificationadmin_tableheadcredits', 'report_fitandproper'),
		'1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','ki');
//var_dump($CFG);
/*
 * Handle the CSV file upload event
 */
$upload_form = new qualificationadmin_upload_form(null);

$show_report = false;
if($upload_form->is_cancelled())
{
	redirect($url);
}
elseif($data = $upload_form->get_data())
{
	$iid = csv_import_reader::get_new_iid('qualification');
    $cir = new csv_import_reader($iid, 'qualification');
        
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
		$report = get_qualifications_import_report($iid,$cir,$data->category);
		
		display_qualifications_import_report($report,$tablehead,$data->category,$readcount);
				
		$links_form = new qualificationadmin_report_form(null,array('iid'=>$iid,'cat_id'=>$data->category));
		
		$links_form->display();
	}
	$show_report = true;
}

if($iid > 0 && $show_report == false)
{
	$links_form = new qualificationadmin_report_form(null);
	
	if($links_form->is_cancelled())
	{
		redirect($url);
	}elseif($data = $links_form->get_data())
	{
		/*
		 * Report accepted and now process the import
		 */
                require_capability('report/fitandproper:deletequalifications', get_context_instance(CONTEXT_SYSTEM));
                
		$cir = new csv_import_reader($iid, 'qualification');
		$report = get_qualifications_import_report($iid,$cir,$cat_id);
		
		do_qualifications_import($report,$cat_id);
		$cir->close();
		$cir->cleanup();
		
		// Log.
		add_to_log(SITEID, 'Qualification', ": Upload", "report/fitandproper/qualificationadmin.php",'Qualifications');
				
		redirect($url);
	}
}

if($iid == null)
{
	/*
	 * Display the CSV upload form
	 */
	$upload_form = new qualificationadmin_upload_form(null);
	
	$upload_form->display();

	/*
	 * Display filter
	 */
	$filter_form = new qualificationadmin_filter_form(null,array());
	echo $OUTPUT->box_start('filterlist');
	echo '<fieldset class="filterset">';
	echo '<legend>'.get_string('qualificationadmin_filter_head', 'report_fitandproper').'</legend>';
	echo '<div>';
	$filter_form->display();
	echo '</div>';
	echo '</fieldset>';
	echo $OUTPUT->box_end();


        $where = 'deleted = ?';
        $params = array(0=>0);
        if($fdata = $filter_form->get_data()) {
            if($fdata->qualification_id_text != "" || $fdata->qualification_id == 6) {
                $where .= ' AND ';
                switch ($fdata->qualification_id) {
                    case 1 : $where .= 'id_number LIKE ?';
                            $params[] = '%'.$fdata->qualification_id_text.'%';
                            break;
                    case 2 : $where .= 'id_number NOT LIKE ?';
                            $params[] = '%'.$fdata->qualification_id_text.'%';
                            break;
                    case 3 : $where .= 'id_number = ?';
                            $params[] = $fdata->qualification_id_text;
                            break;
                    case 4 : $where .= 'id_number LIKE ?';
                            $params[] = $fdata->qualification_id_text.'%';
                            break;
                    case 5 : $where .= 'id_number LIKE ?';
                            $params[] = '%'.$fdata->qualification_id_text;
                            break;
                    case 6 : $where .= "id_number IS NULL OR id_number = ''";
                            break;
                }
            }

            if($fdata->qualification_name_text != "" || $fdata->qualification_name == 6) {
                $where .= ' AND ';
                switch ($fdata->qualification_name) {
                    case 1 : $where .= 'title LIKE ?';
                            $params[] = '%'.$fdata->qualification_name_text.'%';
                            break;
                    case 2 : $where .= 'title NOT LIKE ?';
                            $params[] = '%'.$fdata->qualification_name_text.'%';
                            break;
                    case 3 : $where .= 'title = ?';
                            $params[] = $fdata->qualification_name_text;
                            break;
                    case 4 : $where .= 'title LIKE ?';
                            $params[] = $fdata->qualification_name_text.'%';
                            break;
                    case 5 : $where .= 'title LIKE ?';
                            $params[] = '%'.$fdata->qualification_name_text;
                            break;
                    case 6 : $where .= "title IS NULL OR title = ''";
                            break;
                }
            }

            if($fdata->qualification_nqf_text != "") {
                $where .= ' AND ';
                $where .= 'qualification_level = ?';
                $params[] = $fdata->qualification_nqf_text;
            }

            if($fdata->qualification_credits_text != "") {
                $where .= ' AND ';
                $where .= 'credits = ?';
                $params[] = $fdata->qualification_credits_text;
            }
            
        }
        
        $qualifications = $DB->get_records_sql("SELECT q.fais_category_id,c.name,COUNT(q.id) FROM {qualification} q INNER JOIN {fais_category} c ON (q.fais_category_id = c.id) WHERE q.deleted = 0 GROUP BY q.fais_category_id,c.name ORDER BY c.name");
	/*
	 * Display qualifications list table
	 */
	echo $OUTPUT->box_start('qualificationlist');
	
	//$qualifications = $DB->get_records_sql('SELECT * FROM {qualification} WHERE deleted = 0 ORDER BY fais_category_id,title');
	
	$category = 0;
	$cat_total = 0;
	
	if(count($qualifications) > 0)
	{		
		foreach($qualifications as $q)
		{
                        $where.= ' AND fais_category_id = ?';
                        $params[] = $q->fais_category_id;
			$qual = $DB->get_records_select('qualification',$where, array_merge($params),'qualification_number');
			echo '<h3>'.$q->name.' ('.count($qual).') </h3>';
			
			$table = new html_table();				
			$table->head = $tablehead;
			foreach($qual as $ql)
			{
				$row = new html_table_row(array($ql->qualification_number,$ql->title,$ql->id_number,$ql->qualification_level,$ql->credits,
					$ql->cat_1,$ql->cat_2,$ql->cat_3,$ql->cat_4,$ql->cat_5,$ql->cat_6,$ql->cat_7,$ql->cat_8,$ql->cat_9,$ql->cat_10,$ql->cat_11,$ql->cat_12,$ql->cat_13,$ql->cat_14,$ql->cat_15,$ql->cat_16,$ql->cat_17,$ql->cat_18,$ql->cat_19,$ql->cat_20,$ql->cat_ki));
				if($ql->enabled == 0) $row->attributes = array('class'=>'disabled');
				$table->data[] = $row;
			}
			echo html_writer::table($table);
		}
		/*
		$table = new html_table();		
		foreach($qualifications as $q)
		{
			if($category != $q->fais_category_id)
			{
				if($category != 0)
				{
					//close table if we are at a new category
					echo html_writer::table($table);
				}
	
				//get category name
				$cat = $DB->get_record('fais_category',array('id'=>$q->fais_category_id));
				
				echo '<h3>'.$cat->name.'</h3>';
				
				$table = new html_table();				
				$table->head = $tablehead;
				
				$category = $q->fais_category_id;
			}
					
			$row = new html_table_row(array($q->qualification_number,$q->title,$q->id_number,$q->qualification_level,$q->credits,
				$q->cat_1,$q->cat_2,$q->cat_3,$q->cat_4,$q->cat_5,$q->cat_6,$q->cat_7,$q->cat_8,$q->cat_9,$q->cat_10,$q->cat_11,$q->cat_12,$q->cat_13,$q->cat_14,$q->cat_15,$q->cat_16,$q->cat_17,$q->cat_18,$q->cat_19,$q->cat_20,$q->cat_ki));
			if($q->enabled == 0) $row->attributes = array('class'=>'disabled');
			$table->data[] = $row;		
		}*/
	}
	else
	{	
		$table = new html_table();
		$table->head = array('');
		$row = new html_table_row(array(get_string('qualificationadmin_tablenorows', 'report_fitandproper')));
		$row->attributes = array('class'=>'10');
		$table->data[] = $row;
	} 
	
	//echo html_writer::table($table);
	
	echo $OUTPUT->box_end();
		
}

// Footer.
echo $OUTPUT->footer();

/**
 * Function to get a report of the qualifications imports
 * @param integer $iid ID of the uploaded CSV file 
 * @param object $cir The CSV file import class
 * @param integer $category The id of the selected category
 * @return accociative array of the report 
 */
function get_qualifications_import_report($iid,$cir,$category)
{
	global $DB;

	$arr_q_ids = array();
	$arr_add = array();
	$arr_update = array();
	$arr_delete = array();
	$arr_unchange = array();
	$arr_ignore = array();
	
	//get list from database;
	$qualifications = $DB->get_records('qualification',array('deleted'=>0,'fais_category_id'=>$category));
	
	$cir->init();
	while ($line = $cir->next())
	{
		
		//make sure cat_x is uppercase, and change '-' to space
		for($x=5;$x<=25;$x++)
		{
			$line[$x] = strtoupper($line[$x]);
			if(trim($line[$x]) == '-') $line[$x] = '';
		}
	
		if(!in_array($line[2],$arr_q_ids))
		{
			
			$arr_q_ids[] = $line[2];
			
			//check if qualification is already in database
			$in_db = false;
			foreach($qualifications as $q)
			{				
				if($line[2] == $q->id_number)
				{
					$line['db_id'] = $q->id;
					$in_db = true;
					$validate = validate_row($line);
										
					if($validate === true)
					{					
						//check if qualification is updated or changed
						$unchange = true;
												
						if($line[0] != $q->qualification_number) $unchange = false;
						if($line[1] != $q->title) $unchange = false;
						if($line[3] != $q->qualification_level) $unchange = false;
						if($line[4] != $q->credits) $unchange = false;
						if($line[5] != $q->cat_1) $unchange = false;
						if($line[6] != $q->cat_2) $unchange = false;
						if($line[7] != $q->cat_3) $unchange = false;
						if($line[8] != $q->cat_4) $unchange = false;
						if($line[9] != $q->cat_5) $unchange = false;
						if($line[10] != $q->cat_6) $unchange = false;
						if($line[11] != $q->cat_7) $unchange = false;
						if($line[12] != $q->cat_8) $unchange = false;
						if($line[13] != $q->cat_9) $unchange = false;
						if($line[14] != $q->cat_10) $unchange = false;
						if($line[15] != $q->cat_11) $unchange = false;
						if($line[16] != $q->cat_12) $unchange = false;
						if($line[17] != $q->cat_13) $unchange = false;
						if($line[18] != $q->cat_14) $unchange = false;
						if($line[19] != $q->cat_15) $unchange = false;
						if($line[20] != $q->cat_16) $unchange = false;
						if($line[21] != $q->cat_17) $unchange = false;
						if($line[22] != $q->cat_18) $unchange = false;
						if($line[23] != $q->cat_19) $unchange = false;
						if($line[24] != $q->cat_20) $unchange = false;
						if($line[25] != $q->cat_ki) $unchange = false;
											
						if($unchange)
						{
							$arr_unchange[$line[2]] = $line;
						}else
						{
							$arr_update[$line[2]] = array('u'=>$line,'c'=>$q);						
						}
						
					}else
					{
						
						$arr_ignore[] = array('line'=>$line,'errors'=>$validate);
					}
					$q->in_csv = true;
				}
			}
			//this is a new entry
			if($in_db == false)
			{								
				$validate = validate_row($line);
				if($validate === true)
				{
					$arr_add[$line[2]] = $line;
				}else
				{
					$arr_ignore[] = array('line'=>$line,'errors'=>$validate);
				}
			}
		}else
		{
			/*
			 * there is a duplicate in the csv file
			 */			
			$arr_ignore[] = array('line'=>$line,'errors'=>array('Duplicate ID No'=>1));
			
			//get the other duplicate one
			foreach($arr_update as $i=>$data)
			{
				if($i == $line[2])
				{
					$arr_ignore[] = array('line'=>$data['u'],'errors'=>array('Duplicate ID No'=>1));
					unset($arr_update[$line[2]]);					
				}
			}
			foreach($arr_unchange as $i=>$data)
			{
				if($i == $line[2])
				{
					$arr_ignore[] = array('line'=>$data,'errors'=>array('Duplicate ID No'=>1));
					unset($arr_unchange[$line[2]]);					
				}
			}
			foreach($arr_add as $i=>$data)
			{
				if($i == $line[2])
				{
					$arr_ignore[] = array('line'=>$data,'errors'=>array('Duplicate ID No'=>1));
					unset($arr_add[$line[2]]);					
				}
			}
		}		
	}
	
	/*
	 * Check wich entries in the database to delete
	 */
	foreach($qualifications as $q)
	{
		if(!isset($q->in_csv) || $q->in_csv == false)
		{
			$arr_delete[] = $q;
		}	
	}
	
	/*
	 * return an array of the report rows within their repective actions eg.add/update/delete/unchange/ingore
	 */
	return array('add'=>$arr_add,'update'=>$arr_update,'delete'=>$arr_delete,'unchange'=>$arr_unchange,'ignore'=>$arr_ignore);
}

/**
 * Function to validate a single row from the CSV file
 * @param array The row array
 * @return boolean True if it validates else an array of errors 
 */
function validate_row($row)
{
	$errors = array();
	
	if(!is_numeric($row[0])) $errors['Invalid No'] = 1;	
	if(!is_numeric($row[3])) $errors['Invalid Level'] = 1;
	if(!is_numeric($row[4])) $errors['Invalid Credits'] = 1;
		
	for($x=5;$x<=25;$x++)
	{			
		if(strtoupper($row[$x]) == 'G' || strtoupper($row[$x]) == 'S' || strtoupper($row[$x]) == 'SP' || $row[$x] == '' || $row[$x] == '-')
		{
			//var_dump(strtoupper($row[$x]));
			//return false;
		}else
		{
			//var_dump(strtoupper($row[$x]));
			$errors['Invalid Status Code'] = 1;			
		}
	}	
	
	if(count($errors) == 0)
	{
		return true;
	}else
	{
		return $errors;
	}
}

/**
 * Function to display the qualifications imports
 * @param array The report in an array   
 */
function display_qualifications_import_report($report,$tablehead,$cat_id,$count)
{
	global $DB;
	
	$category = $DB->get_record('fais_category',array('id'=>$cat_id));
	
	print '<h3>'.$category->name.' Qualifictaions processed: '.$count;
	/*
	 * Display add
	 */
	echo '<h3>'.get_string('qualificationadmin_report_add', 'report_fitandproper').': '.count($report['add']).'</h3>';
	if(count($report['add']) > 0)
	{
		$table = new html_table();
		$table->head = $tablehead;
		
		foreach($report['add'] as $q)
		{
			$row = new html_table_row(array($q[0],$q[1],$q[2],$q[3],$q[4],
				$q[5],$q[6],$q[7],$q[8],$q[9],$q[10],$q[11],$q[12],$q[13],$q[14],$q[15],$q[16],$q[17],$q[18],$q[19],$q[20],$q[21],$q[22],$q[23],$q[24],$q[25]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display update
	 */
	echo '<h3>'.get_string('qualificationadmin_report_update', 'report_fitandproper').': '.count($report['update']).'</h3>';
	if(count($report['update']) > 0)
	{
		$table = new html_table();
		
		$head = array('');
		$head = array_merge($head,$tablehead);		
		$table->head = $head;
		
		foreach($report['update'] as $q)
		{
			$row = new html_table_row(array(get_string('qualificationadmin_report_update_current', 'report_fitandproper'),$q['c']->qualification_number,$q['c']->title,$q['c']->id_number,$q['c']->qualification_level,$q['c']->credits,
				$q['c']->cat_1,$q['c']->cat_2,$q['c']->cat_3,$q['c']->cat_4,$q['c']->cat_5,$q['c']->cat_6,$q['c']->cat_7,$q['c']->cat_8,$q['c']->cat_9,$q['c']->cat_10,$q['c']->cat_11,$q['c']->cat_12,$q['c']->cat_13,$q['c']->cat_14,$q['c']->cat_15,$q['c']->cat_16,$q['c']->cat_17,$q['c']->cat_18,$q['c']->cat_19,$q['c']->cat_20,$q['c']->cat_ki));
			$table->data[] = $row;
			
			$row = new html_table_row(array(get_string('qualificationadmin_report_update_update', 'report_fitandproper'),$q['u'][0],$q['u'][1],$q['u'][2],$q['u'][3],$q['u'][4],
				$q['u'][5],$q['u'][6],$q['u'][7],$q['u'][8],$q['u'][9],$q['u'][10],$q['u'][11],$q['u'][12],$q['u'][13],$q['u'][14],$q['u'][15],$q['u'][16],$q['u'][17],$q['u'][18],$q['u'][19],$q['u'][20],$q['u'][21],$q['u'][22],$q['u'][23],$q['u'][24],$q['u'][25]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display delete
	 * delete is a class object
	 */
	echo '<h3>'.get_string('qualificationadmin_report_delete', 'report_fitandproper').': '.count($report['delete']).'</h3>';
	if(count($report['delete']) > 0)
	{
		$table = new html_table();
		$table->head = $tablehead;
		
		foreach($report['delete'] as $q)
		{			
			$row = new html_table_row(array($q->qualification_number,$q->title,$q->id_number,$q->qualification_level,$q->credits,
			$q->cat_1,$q->cat_2,$q->cat_3,$q->cat_4,$q->cat_5,$q->cat_6,$q->cat_7,$q->cat_8,$q->cat_9,$q->cat_10,$q->cat_11,$q->cat_12,$q->cat_13,$q->cat_14,$q->cat_15,$q->cat_16,$q->cat_17,$q->cat_18,$q->cat_19,$q->cat_20,$q->cat_ki));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
	/*
	 * Display unchanged
	 */
	echo '<h3>'.get_string('qualificationadmin_report_unchange', 'report_fitandproper').': '.count($report['unchange']).'</h3>';
	if(count($report['unchange']) > 0)
	{
		$table = new html_table();
		$table->head = $tablehead;
		
		foreach($report['unchange'] as $q)
		{
			$row = new html_table_row(array($q[0],$q[1],$q[2],$q[3],$q[4],
				$q[5],$q[6],$q[7],$q[8],$q[9],$q[10],$q[11],$q[12],$q[13],$q[14],$q[15],$q[16],$q[17],$q[18],$q[19],$q[20],$q[21],$q[22],$q[23],$q[24],$q[25]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
/*
	 * Display ignored
	 */
	echo '<h3>'.get_string('qualificationadmin_report_ignore', 'report_fitandproper').': '.count($report['ignore']).'</h3>';
	if(count($report['ignore']) > 0)
	{
		$head = array(get_string('qualificationadmin_report_ignore_error', 'report_fitandproper'));
		$head = array_merge($head,$tablehead);
		$table = new html_table();
		$table->head = $head;
		
		foreach($report['ignore'] as $q)
		{
			$errors = '';
			
			foreach($q['errors'] as $e=>$x)
			{
				$errors .= $e.',';
			}
			$errors = rtrim($errors,',');
			
			$row = new html_table_row(array($errors,$q['line'][0],$q['line'][1],$q['line'][2],$q['line'][3],$q['line'][4],
				$q['line'][5],$q['line'][6],$q['line'][7],$q['line'][8],$q['line'][9],$q['line'][10],$q['line'][11],$q['line'][12],$q['line'][13],$q['line'][14],$q['line'][15],$q['line'][16],$q['line'][17],$q['line'][18],$q['line'][19],$q['line'][20],$q['line'][21],$q['line'][22],$q['line'][23],$q['line'][24],$q['line'][25]));
			
			$table->data[] = $row;
		}
		echo html_writer::table($table);
	}
	
}

/**
 * Function that does the actual import to database
 * @param array The report data in an array
 * @param integer The id of the selected category   
 */
function do_qualifications_import($report,$cat_id)
{
	global $DB;	

	/*
	 * Proccess the added qualifications
	 */
	foreach($report['add'] as $r)
	{
		$record = new stdClass();
		$record->qualification_number = $r[0];
		$record->title = $r[1];
		$record->id_number = $r[2];
		$record->qualification_level = $r[3];
		$record->credits = $r[4];
		
		$y=1;
		for($x=5;$x<=24;$x++)
		{
			if($r[$x] == '-') $r[$x] = '';
			
			$record->{"cat_$y"} = $r[$x];
			$y++;
		}
		$record->cat_ki = $r[25];
		$record->fais_category_id = $cat_id;
		$record->enabled = 1;
		$record->deleted = 0;
		$record->timecreated = time();
		
		$DB->insert_record('qualification',$record,false);
		unset($record);
	}
	
	/*
	 * Proccess the updated qualifications
	 */
	foreach($report['update'] as $r)
	{				
		$record = new stdClass();
		$record->qualification_number = $r['u'][0];
		$record->title = $r['u'][1];
		$record->id_number = $r['u'][2];
		$record->qualification_level = $r['u'][3];
		$record->credits = $r['u'][4];
		
		$y=1;
		for($x=5;$x<=24;$x++)
		{
			$record->{"cat_$y"} = $r['u'][$x];
			$y++;
		}
		$record->cat_ki = $r['u'][25];
		$record->fais_category_id = $cat_id;
		$record->enabled = 1;
		$record->deleted = 0;
		$record->timecreated = time();
		
		$DB->insert_record('qualification',$record,false);
		
		//delete old record
		$record = new stdClass();
		$record->id = $r['u']['db_id'];
		$record->enabled = 0;
		$record->deleted = 1;
		$record->timemodified = time();
		$DB->update_record('qualification',$record);
	}
	
	/*
	 * Proccess the deleted qualifications
	 */
	foreach($report['delete'] as $r)
	{		
		$record = new stdClass();
		$record->id = $r->id;
		$record->enabled = 0;
		$record->deleted = 1;
		$record->timemodified = time();
		$DB->update_record('qualification',$record);
	}
}