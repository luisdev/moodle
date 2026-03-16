<?php

require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the RE Levels edit links report form
 */
class reexamadmin_exam_links_form extends moodleform {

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
			$mform->addElement('hidden', 'level', $edit_form->level);
			$mform->addElement('hidden', 'number', $edit_form->number);
			$mform->addElement('hidden', 'pass', $edit_form->pass);		
			$mform->addElement('hidden', 'type', $edit_form->type);		
			$mform->addElement('hidden', 'enabled', $edit_form->enabled);
			$mform->addElement('hidden', 'op', $edit_form->op);		
			$mform->addElement('hidden', 'step', 2);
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
			$this->add_action_buttons(true,get_string('reexamadmin_report_submit_delete_exam', 'report_fitandproper'));
		}		
		
	}
}