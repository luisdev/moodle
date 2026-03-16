<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the Qualification CSV file upload form
 */
class qualificationadmin_upload_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
				
		//$op = $this->_customdata['op'];
		
		//get list of top level categories
		$fais_categories = $DB->get_records('fais_category',array('enabled'=>1,'deleted'=>0),'name','id,name');
		$category_list = array(0=>get_string('qualificationadmin_formselect', 'report_fitandproper'));
		foreach($fais_categories as $category)
		{
			$category_list[$category->id] = $category->name;
		}
		
		$mform->addElement('html', '<div class="institutionsformheader"><h3>'.get_string('qualificationadmin_formhead', 'report_fitandproper').'</h3></div>');
		
		$mform->addElement('filepicker', 'csvfile', get_string('qualificationadmin_formfile', 'report_fitandproper'), null, array('maxbytes' => 8000000, 'accepted_types' => 'csv'));
		//$mform->addElement('file', 'csvfile', get_string('qualificationadmin_formfile', 'report_fitandproper'));
		$mform->addRule('csvfile', null, 'required');
		
		$mform->addElement('select', 'category', get_string('qualificationadmin_formcategory', 'report_fitandproper'),$category_list);
		$mform->addRule('category', null, 'required');
		//$mform->addElement('hidden', 'id');
			
		$this->add_action_buttons(true,get_string('qualificationadmin_formupload', 'report_fitandproper'));	
				
	}
	
	function validation($data)
	{
		$errors = array();
		
		if($data['category'] == 0)
		{
			$errors['category'] = get_string('qualificationadmin_formselect_error', 'report_fitandproper');
		}
		
		return $errors;
	}
}