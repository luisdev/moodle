<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the RE Exams level add/edit form
 */
class reexamadmin_level_edit_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
				
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];
		$type = $this->_customdata['type'];	

		/*
		 * if this is a edit form get the activity data for edit
		 */
		if($op == 'edit' && $id != null)
		{
			$data = $DB->get_record('re_level',array('id'=>$id,'deleted'=>0));
		}

		/*
		 * get list of top level categories 
		 */		
		$fais_categories = $DB->get_records('fais_category',array('deleted'=>0,'enabled'=>1),'name','id,name');
		$category_list = array('0'=>'Please select ...');
		foreach($fais_categories as $category)
		{
			$category_list[$category->id] = $category->name;
		}
		
		$fais_sub_categories = array(0=>'Please select a category');
		if($op == 'edit')
		{
			$mform->setDefault('id', $id);
			$mform->setDefault('name', $data->name);			
			$mform->setDefault('enabled', $data->enabled);			
			
			//get and set categories
			$sub_categories = $DB->get_records_sql('SELECT * FROM {re_level_fais_sub_cat} scl INNER JOIN {fais_sub_category} sc ON (scl.fais_sub_category_id = sc.id) WHERE scl.re_level_id = ? ORDER BY sc.name',array($id));
			
			$top = 0;
			$fais_sub_categories = array();
			$sub_categories_defaults = array();
			foreach($sub_categories as $sc)
			{
				$top = $sc->fais_category_id;				
				$sub_categories_defaults[] = $sc->fais_sub_category_id;
			}
			
			//get all sub categories
			$sub_categories = $DB->get_records('fais_sub_category',array('fais_category_id'=>$top,'enabled'=>1,'deleted'=>0),'name','id,name');
			foreach($sub_categories as $sc)
			{
				$fais_sub_categories[$sc->id] = $sc->name;
			}
			
			$mform->setDefault('subcategory', $sub_categories_defaults);			
			$mform->setDefault('category', $top);
			
		}else
		{
			$mform->setDefault('enabled', 1);
		}
		
		$header = ($op == 'edit') ? 'Edit' : 'Add a new';
		
		$mform->addElement('html', '<div class="institutionsformheader"><h3>'.$header.' RE level</h3></div>');
		
		$mform->addElement('text', 'name', get_string('reexamadmin_levelname', 'report_fitandproper'));
		$mform->addRule('name', null, 'required', null, 'client');
		$mform->addRule('name', null, 'maxlength', 255, 'client');
		$mform->addRule('name', null, 'alphanumeric', null, 'client');
		$mform->addElement('select', 'category', get_string('cpdactivity_category', 'report_fitandproper'), $category_list);
		
		$subselect = $mform->addElement('select', 'subcategory', get_string('cpdactivity_subcategory', 'report_fitandproper'), $fais_sub_categories);
		$subselect->setMultiple(true);
		$mform->disabledIf('subcategory', 'category', 'eq', 0);
		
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
		$check = $DB->count_records_select('re_level','deleted = 0 and name = ? and id != ?',array($data['name'],$data['id']));
		
		if($check > 0)
		{
			$errors['name'] = get_string('reexamadmin_submit_duplicate_name', 'report_fitandproper');
		}
		
		//check that a sub category is selected when top category is selected
		if($data['category'] > 0)
		{
			if(!isset($_POST['subcategory']) || $_POST['subcategory'][0] == '0')
			{
				$errors['subcategory'] = get_string('reexamadmin_submit_nosub', 'report_fitandproper');
			}
		}
		
		return $errors;
	}
}
?>