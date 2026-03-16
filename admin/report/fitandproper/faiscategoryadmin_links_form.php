<?php

require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the FAIS categories add/edit links report form
 */
class faiscategoryadmin_links_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$edit_form = $this->_customdata['edit_form'];
		$can_save = $this->_customdata['can_save'];
		
		if(!isset($edit_form))
		{
			$edit_form->parent = '';
			$edit_form->name = '';
			$edit_form->code = '';
			$edit_form->description = '';
			$edit_form->enabled = '';
			$edit_form->op = '';
			$edit_form->type = '';
			$edit_form->category = '';
			$edit_form->savenow = '';
		}
		
		if(!isset($edit_form->parent)) $edit_form->parent = '';
		if(!isset($edit_form->name)) $edit_form->name = '';
		if(!isset($edit_form->code)) $edit_form->code = '';
		if(!isset($edit_form->description)) $edit_form->description = '';
		if(!isset($edit_form->enabled)) $edit_form->enabled = 0;
		
		$mform->addElement('hidden', 'parent', $edit_form->parent);
		$mform->addElement('hidden', 'name', $edit_form->name);
		$mform->addElement('hidden', 'code', $edit_form->code);
		$mform->addElement('hidden', 'description', $edit_form->description);
		$mform->addElement('hidden', 'enabled', $edit_form->enabled);
		$mform->addElement('hidden', 'op', $edit_form->op);
		$mform->addElement('hidden', 'type', $edit_form->type);
		$mform->addElement('hidden', 'category', $edit_form->category);
		$mform->addElement('hidden', 'savenow', 1);
			
		if($can_save)
		{
			if($edit_form->op == 'edit')
			{
				$this->add_action_buttons(true,get_string('faiscategoryadmin_report_submit', 'report_fitandproper'));
			}else
			{
				$this->add_action_buttons(true,get_string('faiscategoryadmin_report_submit_delete', 'report_fitandproper'));
			}
		}else
		{
			$mform->addElement('html', '<div class="faiscategorydeleteinfo">'.get_string('faiscategoryadmin_report_cannotdelete', 'report_fitandproper').'</div>');
			
			$buttonarray=array();        
			$buttonarray[] = &$mform->createElement('cancel');
			$mform->addGroup($buttonarray, 'buttonar', '', array(' '), false);
			$mform->closeHeaderBefore('buttonar');
		}
	}
}