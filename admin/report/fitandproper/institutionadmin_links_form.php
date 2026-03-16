<?php

require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the Intitutions edit links report form
 */
class institutionadmin_links_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		
		$edit_form = $this->_customdata['edit_form'];
		//$can_save = $this->_customdata['can_save'];
		
		$mform->addElement('hidden', 'id', $edit_form->id);		
		$mform->addElement('hidden', 'name', $edit_form->name);		
		$mform->addElement('hidden', 'code', $edit_form->code);
		$mform->addElement('hidden', 'enabled', $edit_form->enabled);
		$mform->addElement('hidden', 'op', $edit_form->op);		
		$mform->addElement('hidden', 'step', 2);

		if($edit_form->op == 'edit')
		{
			$this->add_action_buttons(true,get_string('institutionadmin_report_submit', 'report_fitandproper'));
		}elseif($edit_form->op == 'delete')
		{
			$mform->addElement('html', '<div class="faiscategorydeleteinfo">'.get_string('institutionadmin_report_deleteinfo', 'report_fitandproper').'</div>');
			
			/*
			 * Display select box for what to do with linked institutions
			 */
			$institutions = $DB->get_records('institution',array('deleted'=>0,'enabled'=>1),'name');
			$institution_list = array('0'=>'None, all linked CPD Activities and Qualifications should be deleted');
			foreach($institutions as $i)
			{
				$institution_list[$i->id] = $i->name;
			}
			unset($institution_list[$edit_form->id]);
			$mform->addElement('select','replace_institution','',$institution_list);
						
			$this->add_action_buttons(true,get_string('institutionadmin_report_submit_delete', 'report_fitandproper'));
		}			
		
	}
}