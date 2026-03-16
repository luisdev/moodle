<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the filter form for cpd activity maintenance
 */
class qualificationadmin_filter_form extends moodleform {

	function definition()
	{

		global $DB;

		$mform = $this->_form;
                $filteroptions = array(
                    1=>'contains',
                    2=>'doesn\'t contain',
                    3=>'is equal to',
                    4=>'starts with',
                    5=>'ends with',
                    6=>'is empty');

                 $name_elements = array();
                 $name_elements[] = $mform->createElement('select', 'qualification_name', null,$filteroptions);
                 $name_elements[] = $mform->createElement('text','qualification_name_text');
                 $mform->addGroup($name_elements, 'name_elements', get_string('qualificationadmin_filter_qualificationname', 'report_fitandproper'), array(' '), false);
                 
                 $id_elements = array();
                 $id_elements[] = $mform->createElement('select', 'qualification_id', null,$filteroptions);
                 $id_elements[] = $mform->createElement('text','qualification_id_text');
                 $mform->addGroup($id_elements, 'id_elements', get_string('qualificationadmin_filter_qualificationid', 'report_fitandproper'), array(' '), false);

                $mform->addElement('text','qualification_nqf_text', get_string('qualificationadmin_filter_qualificationnqf', 'report_fitandproper'));
		$mform->addRule('qualification_nqf_text', null, 'numeric', null, 'client');

                $mform->addElement('text','qualification_credits_text', get_string('qualificationadmin_filter_qualificationcredits', 'report_fitandproper'));
		$mform->addRule('qualification_credits_text', null, 'numeric', null, 'client');

		$buttonarray=array();
                $buttonarray[] = &$mform->createElement('submit', 'submitbutton', get_string('cpdactivitymaintenance_filter_submit', 'report_fitandproper'));
                $mform->addGroup($buttonarray, 'buttonar', '', array(' '), false);
                $mform->closeHeaderBefore('buttonar');

	}
}