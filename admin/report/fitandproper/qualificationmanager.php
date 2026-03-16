<?php
/**
 * From here the administrator or manager can add a user qualification
 * the user's md5(partyid) is required from the url "qualificationmanager.php?partyid=md5(partyid)"
 */
require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');
//require_once('cpdactivityadmin_edit_form.php');
require_once('qualificationmanager_edit_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();

require_capability('report/fitandproper:viewqualificationmanager', get_context_instance(CONTEXT_SYSTEM));
$context = get_system_context();

$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);
$partyid = required_param('partyid',PARAM_TEXT);
$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationmanager.php";
$url_maintenance = "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationmaintenance.php?partyid=".$partyid;

// Print the header.
admin_externalpage_setup('qualificationmanager');
echo $OUTPUT->header();

/*
 * Check if the user exist in Moodle and get user details
 */
$user_details = $DB->get_record_sql("
                SELECT * FROM mdl_user WHERE id = (SELECT TOP 1 userid FROM mdl_user_info_data
                JOIN mdl_user_info_field ON mdl_user_info_field.id=mdl_user_info_data.fieldid
                WHERE SUBSTRING(master.dbo.fn_varbintohexstr(HashBytes('MD5',CONVERT(varchar,data))), 3, 32) = '$partyid' AND shortname = 'partyid')
            ");



$display = false;

if(isset($user_details->id))
{
        echo $OUTPUT->heading(get_string('qualificationmanager_heading', 'report_fitandproper')  . ' For ' . $user_details->firstname . ' ' . $user_details->lastname);
	$display = true;
}else
{
	echo $OUTPUT->notification(get_string('qualificationmaintenance_usernotfound', 'report_fitandproper'));	
}

/*
 * Check if user requested an add or edit institution
 */
if($display)
{
	if($op == 'add' || $op == 'edit')
	{
		/*
		 * get list of recognised qualifications
		 */
		$qualifications = $DB->get_records('qualification',array('enabled'=>1,'deleted'=>0),'title','id,qualification_level');
		$qcode = array();
		if($qualifications)
		{
			foreach($qualifications as $q)
			{
				$qcode[$q->id] = $q->qualification_level;
			}
		}
		$qcode = json_encode($qcode);
		// Include the required JavaScript.
		$jsmodule = array(
	                'name' => 'report_fitandproper',
	                'fullpath' => '/admin/report/fitandproper/module_qualificationmanager.js'); //on this line you are loading three other YUI modules
		$PAGE->requires->js_init_call('M.report_fitandproper.init',array($qcode),false,$jsmodule);
		
		$edit_form = new qualificationmanager_edit_form(null,array('partyid'=>$partyid,'op'=>$op,'id'=>$id));
		$data = $edit_form->get_data();
		
		if($edit_form->is_cancelled())
		{
			redirect($url_maintenance);
		}		
		if($data)
		{				
			/*
			 * Check if user is doing an edit
			 */			
			if($op == 'edit')
			{									
				//edit
				//create qualification object		
				$record = new stdClass();
				if($data->id != null && $data->id > 0)
				{
					$record->id = $data->id;
				}
				$record->qualification_id = $data->qualification;
				$record->institution_id = $data->institution;
				$record->completed = $data->date_completed;	
				$record->moodle_user_id = $user_details->id;
				//$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;			
				$record->enabled = 1;
				$record->timemodified = time();
				$DB->update_record('user_qualification', $record, false, false);
				
				/*
				 * Save the uploaded file
				 */
				if($edit_form->get_file_content('proof') != false)
				{									
					file_save_draft_area_files($data->proof, $context->id, 'report_fitandproper', 'user_qualification', $record->id);
					$filename = $edit_form->get_new_filename('proof');
					$DB->set_field('user_qualification', 'qualification_file', $filename, array('id'=>$record->id));
				}else
				{
					//remove file if needed
					$filename = $DB->get_field('user_qualification','qualification_file',array('id'=>$record->id));
					if($filename)
					{
						$file = $fs->get_file($context->id, 'report_fitandproper', 'user_qualification', $record->id, '/', $filename);
						if($file)
						{
							$file->delete();
						}
						$DB->set_field('user_qualification', 'qualification_file', null, array('id'=>$record->id));
					}
				}
				
				// Log.
				add_to_log(SITEID, 'User Qualifictaion', ": Edit", "report/fitandproper/qualificationmaintenance.php",$user_details->firstname.' '.$user_details->lastname);
				redirect($url_maintenance);			
			}
					
			/*
			 * Add a new user qualification to the database
			 */
			if($op == 'add')
			{				
				//save
				//create qualification object
							
				$record = new stdClass();
				
				$record->qualification_id = $data->qualification;
				$record->institution_id = $data->institution;
				$record->completed = $data->date_completed;	
				$record->moodle_user_id = $user_details->id;		
				$record->enabled = 1;
				$record->qualification_file = null;		
				$record->timecreated = time();
				$ins_id = $DB->insert_record('user_qualification', $record, true, false);
							
				/*
				 * Save the uploaded file
				 */
				if($edit_form->get_file_content('proof') != false)
				{									
					file_save_draft_area_files($data->proof, $context->id, 'report_fitandproper', 'user_qualification', $ins_id);
					$filename = $edit_form->get_new_filename('proof');
					
					$DB->set_field('user_qualification', 'qualification_file', $filename, array('id'=>$ins_id));
				}
				
				// Log.
				add_to_log(SITEID, 'User Qualifictaion', ": Add", "report/fitandproper/qualificationmaintenance.php",$user_details->firstname.' '.$user_details->lastname);
							
				
				redirect($url_maintenance);
			}
		}else
		{	
			if($op == 'edit')
			{								 
				$draftitemid = file_get_submitted_draft_itemid('proof');
				file_prepare_draft_area($draftitemid, $context->id, 'report_fitandproper', 'user_qualification', $id, array('subdirs' => 0, 'maxbytes' => 800000, 'maxfiles' => 1));
				$entry->proof = $draftitemid;
				$edit_form->set_data($entry);
			}
						
			$edit_form->display();
		}
		$display = false;
	}
	elseif($op == 'delete')
	{
		/*
		 * Handle the deletion of User Qualifications
		 */
		if($id != null)
		{	
			$record = new stdClass();
			$record->id = $id;
			$record->deleted = 1;
			$record->timemodified = time();
			$DB->update_record('user_qualification', $record, false, false);
				
			// Log.
			add_to_log(SITEID, 'User Qualifictaion', ": Delete", "report/fitandproper/qualificationmaintenance.php",$user_details->firstname.' '.$user_details->lastname);
		}
		
		redirect($url_maintenance);		
	}
}
//echo $OUTPUT->notification('test');

// Footer.
echo $OUTPUT->footer();

/*
 * Function to save the uploaded file
 * @param $qid integer The saved user qualification id
 * @param $file The uploaded temporary file
 * @param $file_name The uploaded file name
 */
function qualificationmanager_save_proof($qid,$file,$file_name)
{
	global $DB,$CFG;
	
	/*
	 * Check if directory exist
	 */
	if(!file_exists($CFG->dataroot.'/user_qualification_proof')) 
	{ 
		mkdir($CFG->dataroot.'/user_qualification_proof');
	}
	
	/*
	 * Move file
	 */
	$extension = substr(strrchr($file_name,'.'),1);
	
	if(rename($file,$CFG->dataroot.'/user_qualification_proof/'.$qid.'.'.$extension))
	{
		return $qid.'.'.$extension;
	}else
	{
		return false;
	}	
}