<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the RE exam results CSV file upload form
 */
class reresultsadmin_report_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$iid = $this->_customdata['iid'];
		$level = $this->_customdata['level'];
		
		$mform->addElement('hidden', 'iid', $iid);
		$mform->addElement('hidden', 'level', $level);
			
		$this->add_action_buttons(true,get_string('reresultsadmin_report_accept', 'report_fitandproper'));	
				
	}
}