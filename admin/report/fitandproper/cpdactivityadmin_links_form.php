<?php

require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the CPD Activities edit links report form
 */
class cpdactivityadmin_links_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$edit_form = $this->_customdata['edit_form'];
		//$can_save = $this->_customdata['can_save'];
		
		$mform->addElement('hidden', 'id', $edit_form->id);		
		$mform->addElement('hidden', 'name', $edit_form->name);		
		$mform->addElement('hidden', 'code', $edit_form->code);
		$mform->addElement('hidden', 'type', $edit_form->type);
		$mform->addElement('hidden', 'hours', $edit_form->hours);
		$mform->addElement('hidden', 'enabled', $edit_form->enabled);
		$mform->addElement('hidden', 'op', $edit_form->op);		
		$mform->addElement('hidden', 'step', 2);
		
		//use POST because Moodle does not like a selectbox that was filled by ajax
                if($edit_form->op != 'delete')
                {
                    if($_POST['subcategory'])
                    {
                            foreach($_POST['subcategory'] as $sc)
                            {
                                    $mform->addElement('hidden', 'subcategory[]', $sc);
                            }
                    }
                }

		if($edit_form->op == 'edit')
		{
			$this->add_action_buttons(true,get_string('cpdactivityadmin_report_submit', 'report_fitandproper'));
		}else
		{
			$this->add_action_buttons(true,get_string('cpdactivityadmin_report_submit_delete', 'report_fitandproper'));
		}		
		
	}
}