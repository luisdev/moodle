<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the RE Exams exam add/edit form
 */
class reexamadmin_exam_edit_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
				
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];
		$type = $this->_customdata['type'];	

		/*
		 * if this is a edit form get the data for edit
		 */
		if($op == 'edit' && $id != null)
		{
			$data = $DB->get_record('re_exam',array('id'=>$id,'deleted'=>0));			
		}

		/*
		 * get list of re levels 
		 */		
		$re_levels = $DB->get_records('re_level',array('deleted'=>0,'enabled'=>1),'name','id,name');
		$level_list = array('0'=>'Please select ...');
		foreach($re_levels as $l)
		{
			$level_list[$l->id] = $l->name;
		}
		
		if($op == 'edit')
		{
			$mform->setDefault('id', $id);
			$mform->setDefault('level', $data->re_level_id);
			$mform->setDefault('name', $data->name);
			$mform->setDefault('number', $data->exam_number);
			$mform->setDefault('pass', $data->pass_mark);			
			$mform->setDefault('enabled', $data->enabled);			
			
		}else
		{
			$mform->setDefault('enabled', 1);
		}
		
		$header = ($op == 'edit') ? 'Edit' : 'Add new';
		
		$mform->addElement('html', '<div class="institutionsformheader"><h3>'.$header.' RE Exam</h3></div>');
		
		$mform->addElement('select', 'level', get_string('reexamadmin_examlevel', 'report_fitandproper'), $level_list);
		$mform->addRule('level', null, 'required', null, 'client');
		
		$mform->addElement('text', 'number', get_string('reexamadmin_examnumber', 'report_fitandproper'));
		$mform->addRule('number', null, 'required', null, 'client');
		$mform->addRule('number', null, 'maxlength', 255, 'client');
		$mform->addRule('number', null, 'alphanumeric', null, 'client');

		$mform->addElement('text', 'name', get_string('reexamadmin_examname', 'report_fitandproper'));
		$mform->addRule('name', null, 'required', null, 'client');
		$mform->addRule('name', null, 'maxlength', 255, 'client');
		$mform->addRule('name', get_string('reexamadmin_nameformat', 'report_fitandproper'), 'regex', "/^[a-zA-Z0-9\s]+$/", 'client');
		
		$mform->addElement('text', 'pass', get_string('reexamadmin_exampass', 'report_fitandproper'));
		$mform->addRule('pass', null, 'required', null, 'client');
		$mform->addRule('pass', null, 'maxlength', 5, 'client');
		$mform->addRule('pass', null, 'numeric', null, 'client');
		$mform->addRule('pass', null, 'nopunctuation', null, 'client');
				
		$mform->addElement('checkbox', 'enabled', get_string('enabled', 'report_fitandproper'));
				
		$mform->addElement('hidden', 'op', $op);
		$mform->addElement('hidden', 'type', $type);		
		$mform->addElement('hidden', 'id');
		
		$this->add_action_buttons(true,get_string('reexamadmin_submit', 'report_fitandproper'));		
	}
	
	function validation($data)
	{
		global $DB;
				
		$errors = array();
				
		//check for duplicate name		
		$check = $DB->count_records_select('re_exam','deleted = 0 and name = ? and id != ?',array($data['name'],$data['id']));
		
		if($check > 0)
		{
			$errors['name'] = get_string('reexamadmin_submit_duplicate_name', 'report_fitandproper');
		}
		
		//check for duplicate number		
		$check = $DB->count_records_select('re_exam','deleted = 0 and exam_number = ? and id != ?',array($data['number'],$data['id']));
		
		if($check > 0)
		{
			$errors['number'] = get_string('reexamadmin_submit_duplicate_number', 'report_fitandproper');
		}
		
		//check that a level is selected
		if($data['level'] == 0)
		{
			$errors['level'] = get_string('reexamadmin_submit_nolevel', 'report_fitandproper');
		}
		
		return $errors;
	}
}
?>