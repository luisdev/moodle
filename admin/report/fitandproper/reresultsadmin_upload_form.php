<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the RE results CSV file upload form
 */
class reresultsadmin_upload_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
				
		//$op = $this->_customdata['op'];
		
		//get list of re levels
		$re_levels = $DB->get_records('re_level',array('enabled'=>1,'deleted'=>0),'name','id,name');
		$level_list = array(0=>get_string('reresultsadmin_formselect', 'report_fitandproper'));
		foreach($re_levels as $level)
		{
			$level_list[$level->id] = $level->name;
		}
		
		$mform->addElement('html', '<div class="institutionsformheader"><h3>'.get_string('reresultsadmin_formhead', 'report_fitandproper').'</h3></div>');
		
		$mform->addElement('filepicker', 'csvfile', get_string('reresultsadmin_formfile', 'report_fitandproper'), null, array('maxbytes' => 8000000, 'accepted_types' => 'csv'));
		//$mform->addElement('file', 'csvfile', get_string('qualificationadmin_formfile', 'report_fitandproper'));
		$mform->addRule('csvfile', null, 'required');
		
		$mform->addElement('select', 'level', get_string('reresultsadmin_formlevel', 'report_fitandproper'),$level_list);
		$mform->addRule('level', null, 'required');
		//$mform->addElement('hidden', 'id');
			
		$this->add_action_buttons(false,get_string('reresultsadmin_formupload', 'report_fitandproper'));	
				
	}
	
	function validation($data)
	{
		$errors = array();
		
		if($data['level'] == 0)
		{
			$errors['level'] = get_string('reresultsadmin_formselect_error', 'report_fitandproper');
		}
		
		return $errors;
	}
}