<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the Institutions add/edit form
 */
class institutionadmin_edit_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
				
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];	

		/*
		 * if this is a edit form get the institution data for edit
		 */
		if($op == 'edit' && $id != null)
		{
			$data = $DB->get_record('institution',array('id'=>$id,'deleted'=>0));
		}
		
		$header = ($op == 'edit') ? 'Edit' : 'Add';
		
		$mform->addElement('html', '<div class="institutionsformheader"><h3>'.$header.' Institutions</h3></div>');
				
		$mform->addElement('text', 'code', get_string('institution_code', 'report_fitandproper'));
		$mform->addRule('code', null, 'required', null, 'client');
		$mform->addRule('code', null, 'maxlength', 255, 'client');
		$mform->addRule('code', get_string('institution_codeformat', 'report_fitandproper'), 'regex', "/^[a-zA-Z0-9_]+$/", 'client');
		$mform->addElement('text', 'name', get_string('institution_name', 'report_fitandproper'));
		$mform->addRule('name', null, 'required', null, 'client');
		$mform->addRule('name', null, 'maxlength', 255, 'client');
		$mform->addRule('name', get_string('institution_nameformat', 'report_fitandproper'), 'regex', "/^[a-zA-Z0-9\s]+$/", 'client');
		$mform->addElement('checkbox', 'enabled', get_string('enabled', 'report_fitandproper'));
				
		$mform->addElement('hidden', 'op', $op);		
		$mform->addElement('hidden', 'id');
		
		if($op == 'edit')
		{
			$mform->setDefault('id', $id);
			$mform->setDefault('name', $data->name);
			$mform->setDefault('code', $data->code);
			$mform->setDefault('enabled', $data->enabled);
		}else
		{
			$mform->setDefault('enabled', 1);
		}
		
		$this->add_action_buttons(true,get_string('institution_submit', 'report_fitandproper'));	
				
	}
	
	function validation($data)
	{
		global $DB;
				
		$errors = array();
		//check for duplicate code		
		$check = $DB->count_records_select('institution','deleted = 0 and code = ? and id != ?',array($data['code'],$data['id']));
		
		if($check > 0)
		{
			$errors['code'] = get_string('institution_submit_duplicate_code', 'report_fitandproper');
		}
		
		//check for duplicate name		
		$check = $DB->count_records_select('institution','deleted = 0 and name = ? and id != ?',array($data['name'],$data['id']));
		
		if($check > 0)
		{
			$errors['name'] = get_string('institution_submit_duplicate_name', 'report_fitandproper');
		}
		return $errors;
	}
}