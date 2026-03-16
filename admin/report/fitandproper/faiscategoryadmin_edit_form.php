<?php

require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the FAIS categories add/edit form
 */
class faiscategoryadmin_edit_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$top_category = $this->_customdata['top_category'];
		$op = $this->_customdata['op'];
		$edit_category = (isset($this->_customdata['edit_category'])) ? $this->_customdata['edit_category'] : null;
		$type = (isset($this->_customdata['type'])) ? $this->_customdata['type'] : null;
		
		//get list of top level categories
		$fais_categories = $DB->get_records('fais_category',array('deleted'=>0,'enabled'=>1),'name','id,name');
		$category_list = array('0'=>'Top');
		foreach($fais_categories as $category)
		{
			$category_list[$category->id] = $category->name;
		}
		
		$header = ($op == 'edit') ? 'Edit' : 'Add';
		
		
		$mform->addElement('html', '<div class="faiseditformheader"><h3>'.$header.' FAIS Category</h3></div>');
		
		$mform->addElement('select', 'parent', get_string('faiscategory_parent', 'report_fitandproper'),$category_list);

		$mform->addElement('text', 'name', get_string('faiscategory_name', 'report_fitandproper'));
		$mform->addRule('name', null, 'required', null, 'client');
		$mform->addRule('name', null, 'maxlength', 255, 'client');
                
		$mform->addElement('text', 'code', get_string('faiscategory_code', 'report_fitandproper'));
		$mform->addRule('code', null, 'required', null, 'client');
		
		$mform->addElement('textarea', 'description', get_string('faiscategory_description', 'report_fitandproper'),'rows=5 cols="40"');
		$mform->addRule('description', null, 'maxlength', 255, 'client');
		$mform->addElement('checkbox', 'enabled', get_string('faiscategory_enabled', 'report_fitandproper'));
		$mform->addElement('hidden', 'op', $op);
		$mform->addElement('hidden', 'type', $type);
		$mform->addElement('hidden', 'category');
		
		$mform->setDefault('parent', $top_category);
		
		if($op == 'edit')
		{
			$mform->setDefault('category', $edit_category->id);
			$mform->setDefault('name', $edit_category->name);
			$mform->setDefault('code', $edit_category->code);
			$mform->setDefault('description', $edit_category->description);
			$mform->setDefault('enabled', $edit_category->enabled);
		}else
		{
			$mform->setDefault('enabled', 1);
		}
		
		$this->add_action_buttons(true,get_string('faiscategory_submit', 'report_fitandproper'));	
				
	}
	
	function validation($data)
	{
		global $DB;
				
		$errors = array();
		//check for duplicate name
		
		if($data['parent'] == 0)
		{			
			if(isset($data['category']))
			{
				$check_name = $DB->count_records_select('fais_category','deleted = 0 and name = ? and id != ?',array($data['name'],$data['category']));
				$check_code = $DB->count_records_select('fais_category','deleted = 0 and code = ? and id != ?',array($data['code'],$data['category']));
			}else
			{	

				$check_name = $DB->count_records_select('fais_category','deleted = 0 and name = ?',array($data['name']));
				$check_code = $DB->count_records_select('fais_category','deleted = 0 and code = ?',array($data['code']));
			}

			if($check_name > 0)
			{
				$errors['name'] = get_string('faiscategoryadmin_submit_duplicate_name', 'report_fitandproper');
			}
			if($check_code > 0)
			{
				$errors['code'] = get_string('faiscategoryadmin_submit_duplicate_code', 'report_fitandproper');
			}
		}else
		{					
			if(isset($data['category']))
			{
				$check_name = $DB->count_records_select('fais_sub_category','deleted = 0 and name = ? and id != ?',array($data['name'],$data['category']));
				$check_code = $DB->count_records_select('fais_sub_category','deleted = 0 and code = ? and id != ?',array($data['code'],$data['category']));
			}else
			{
				$check_name = $DB->count_records_select('fais_sub_category','deleted = 0 and name = ?',array($data['name']));
				$check_code = $DB->count_records_select('fais_sub_category','deleted = 0 and code = ?',array($data['code']));
			}
			$checktop_name = $DB->count_records_select('fais_category','deleted = 0 and name = ?',array($data['name']));
			$checktop_code = $DB->count_records_select('fais_category','deleted = 0 and code = ?',array($data['code']));

			if($check_name > 0 || $checktop_name > 0)
			{
				$errors['name'] = get_string('faiscategoryadmin_submit_duplicate_name', 'report_fitandproper');
			}
			if($check_code > 0 || $checktop_code > 0)
			{
				$errors['code'] = get_string('faiscategoryadmin_submit_duplicate_code', 'report_fitandproper');
			}
		}
		//$errors['name'] = get_string('faiscategoryadmin_submit_duplicate_name', 'report_fitandproper');
		
		return $errors;
	}
}