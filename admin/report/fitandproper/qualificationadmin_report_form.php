<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the Qualification CSV file upload form
 */
class qualificationadmin_report_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$iid = $this->_customdata['iid'];
		$cat_id = $this->_customdata['cat_id'];
		
		$mform->addElement('hidden', 'iid', $iid);
		$mform->addElement('hidden', 'cat_id', $cat_id);
			
		$this->add_action_buttons(true,get_string('qualificationadmin_report_accept', 'report_fitandproper'));	
				
	}
}