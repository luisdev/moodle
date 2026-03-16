<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the filter form for qualification maintenance
 */
class qualificationmaintenance_filter_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		$partyid = $this->_customdata['partyid'];
			
		$mform->addElement('checkbox', 'enabled', get_string('qualificationmaintenance_filter_enable', 'report_fitandproper'));		
		$mform->addElement('date_selector', 'date_from', get_string('qualificationmaintenance_filter_datefrom', 'report_fitandproper'));
		$mform->addElement('date_selector', 'date_to', get_string('qualificationmaintenance_filter_dateto', 'report_fitandproper'));		
		$mform->addElement('hidden','partyid',$partyid);
		
		$buttonarray=array();
        $buttonarray[] = &$mform->createElement('submit', 'submitbutton', get_string('qualificationmaintenance_filter_submit', 'report_fitandproper'));        
        $mform->addGroup($buttonarray, 'buttonar', '', array(' '), false);
        $mform->closeHeaderBefore('buttonar');
						
	}
}