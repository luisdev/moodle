<?php
/**
 * From here the administrator or manager can add a user re exam result
 * the user's md5(partyid) is required from the url "reexamresultsmanager.php?partyid=md5(partyid)"
 */

require_once(dirname(__FILE__).'/../../../config.php');
require_once($CFG->libdir.'/adminlib.php');

require_once('reexamresultsmanager_edit_form.php');

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.'); // It must be included from a Moodle page
}

require_login();
require_capability('report/fitandproper:viewreexamresultsmanager', get_context_instance(CONTEXT_SYSTEM));

$op = optional_param('op', null,PARAM_TEXT);
$id = optional_param('id', null,PARAM_INTEGER);

$partyid = required_param('partyid',PARAM_TEXT);

$url = "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamresultsmanager.php";
$url_maintenance = "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamresultsmaintenance.php?partyid=".$partyid;
$context = get_system_context();

// Print the header.
admin_externalpage_setup('reexamresultsmanager');
echo $OUTPUT->header();


$display = false;
/*
 * Check if the user exist in Moodle and get user details
 */
$user_details = $DB->get_record_sql("
                SELECT * FROM mdl_user WHERE id = (SELECT TOP 1 userid FROM mdl_user_info_data
                JOIN mdl_user_info_field ON mdl_user_info_field.id=mdl_user_info_data.fieldid
                WHERE SUBSTRING(master.dbo.fn_varbintohexstr(HashBytes('MD5',CONVERT(varchar,data))), 3, 32) = '$partyid' AND shortname = 'partyid')
            ");


if(isset($user_details->id))
{
        echo $OUTPUT->heading(get_string('reexamresultsmanager_heading', 'report_fitandproper') . ' For ' . $user_details->firstname . ' ' . $user_details->lastname);
	$display = true;
}else
{
	echo $OUTPUT->notification(get_string('reexamresultsmaintenance_usernotfound', 'report_fitandproper'));
}

/*
 * Check if user requested an add or edit reexam result
 */
if($display)
{
	if($op == 'add' || $op == 'edit')
	{

		// Include the required JavaScript.
		$jsmodule = array(
	                'name' => 'report_fitandproper',
	                'fullpath' => '/admin/report/fitandproper/module_reexamresultsmanager.js');
		$PAGE->requires->js_init_call('M.report_fitandproper.init',null,false,$jsmodule);

		$edit_form = new reexamresultsmanager_edit_form(null,array('partyid'=>$partyid,'op'=>$op,'id'=>$id));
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
				//create reexam result object
				$record = new stdClass();
				if($data->id != null && $data->id > 0)
				{
					$record->id = $data->id;
				}
				$record->re_level_id = $data->level;
				$record->re_exam_id = $_POST['re_exam'];
				$record->result = $data->result;
				$record->moodle_user_id = $user_details->id;
				//$record->enabled = (isset($data->enabled)) ? (int)$data->enabled : 0;
				$record->enabled = 1;
				$record->timemodified = time();
				$DB->update_record('re_exam_result', $record, false, false);

				// Log.
				add_to_log(SITEID, 'Re Exam Results', ": Edit", "report/fitandproper/reexamresultsmaintenance.php",$user_details->firstname.' '.$user_details->lastname);
				redirect($url_maintenance);
			}

			/*
			 * Add a new reexam result to the database
			 */
			if($op == 'add')
			{
				//save
				//create reexam result object

				$record = new stdClass();
                                $re_exam_id = $_POST['re_exam'];
                                $exam = $DB->get_record('re_exam',array('id'=>$re_exam_id));
				$record->re_level_id = $data->level;
				$record->re_exam_id = $re_exam_id;
				$record->result = $data->result;
				$record->moodle_user_id = $user_details->id;

                                $record->surname = $user_details->lastname;
                                $record->initials = $user_details->firstname;
                                $record->email = $user_details->email;
                                $record->mobile = $user_details->phone1;
                                $record->id_number = $user_details->idnumber;
                                $record->exam = $exam->name;

				$record->enabled = 1;
				$record->timecreated = time();
                                

				$ins_id = $DB->insert_record('re_exam_result', $record, true, false);

				// Log.
				add_to_log(SITEID, 'Re Exam Results', ": Add", "report/fitandproper/reexamresultsmaintenance.php",$user_details->firstname.' '.$user_details->lastname);

				redirect($url_maintenance);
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
		 * Handle the deletion of Reexam result
		 */
		if($id != null)
		{
			$record = new stdClass();
			$record->id = $id;
			$record->deleted = 1;
			$record->timemodified = time();
			$DB->update_record('re_exam_result', $record, false, false);

			// Log.
			add_to_log(SITEID, 'Re Exam Results', ": Delete", "report/fitandproper/reexamresultsmaintenance.php",$user_details->firstname.' '.$user_details->lastname);
		}

		redirect($url_maintenance);
	}
}


// Footer.
echo $OUTPUT->footer();
