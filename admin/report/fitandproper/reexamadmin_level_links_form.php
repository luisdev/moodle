<?php

require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the RE Levels edit links report form
 */
class reexamadmin_level_links_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$edit_form = $this->_customdata['edit_form'];
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];
		$type = $this->_customdata['type'];
		//$can_save = $this->_customdata['can_save'];
		
		if($op == 'edit')
		{
			$mform->addElement('hidden', 'id', $edit_form->id);		
			$mform->addElement('hidden', 'name', $edit_form->name);		
			$mform->addElement('hidden', 'type', $edit_form->type);		
			@$mform->addElement('hidden', 'enabled', $edit_form->enabled);
			$mform->addElement('hidden', 'op', $edit_form->op);		
			$mform->addElement('hidden', 'step', 2);
			
			//use POST because Moodle does not like a selectbox that was filled by ajax
			if(isset($_POST['subcategory']))
			{
				foreach($_POST['subcategory'] as $sc)
				{
					$mform->addElement('hidden', 'subcategory[]', $sc);
				}
			}
		}elseif($op == 'delete')
		{
			$mform->addElement('hidden', 'id', $id);
			$mform->addElement('hidden', 'op', $op);		
			$mform->addElement('hidden', 'step', 2);
			$mform->addElement('hidden', 'type', $type);
		}
		
		if($op == 'edit')
		{
			$this->add_action_buttons(true,get_string('reexamadmin_report_submit', 'report_fitandproper'));
		}else
		{
			$mform->addElement('html', '<div class="faiscategorydeleteinfo">'.get_string('reexamadmin_report_deleteinfo', 'report_fitandproper').'</div>');
			
			/*
			 * Display select box for what to do with linked exams
			 */
			$levels = $DB->get_records('re_level',array('deleted'=>0,'enabled'=>1),'name');
			$level_list = array('0'=>'None, all linked RE Exams and associated RE Exam Grades should be deleted.');
			foreach($levels as $l)
			{
				$level_list[$l->id] = $l->name;
			}
			unset($level_list[$id]);
			$mform->addElement('select','replace_level','',$level_list);
						
			$this->add_action_buttons(true,get_string('reexamadmin_report_submit_delete', 'report_fitandproper'));
		}		
		
	}
}