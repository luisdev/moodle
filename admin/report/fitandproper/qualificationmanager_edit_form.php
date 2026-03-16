<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the add/edit for user qualification maintenance
 */
class qualificationmanager_edit_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		$partyid = $this->_customdata['partyid'];
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];
		
		/*
		 * Get all the qualifications
		 */
		$qualifications = $DB->get_records('qualification',array('enabled'=>1,'deleted'=>0),'title','id,title,qualification_level');
		
		$q_options = array(0=>'Select a Qualification');
		if($qualifications)
		{
			foreach($qualifications as $q)
			{
				$q_options[$q->id] = $q->title;
			}
		}
		
		/*
		 * Get all the institutions
		 */
		$institutions = $DB->get_records('institution',array('enabled'=>1,'deleted'=>0),'name','id,name');
		$i_options = array(0=>'Select a Institution');
		if($institutions)
		{
			foreach($institutions as $i)
			{
				$i_options[$i->id] = $i->name;
			}
		}

		$mform->addElement('select', 'qualification', get_string('qualificationmanager_qualification', 'report_fitandproper'), $q_options);
		$mform->addRule('qualification', null, 'required', null, 'client');
		$mform->addRule('qualification', 'You must select a Qualification', 'nonzero', null, 'client');
		
		$mform->addElement('date_selector', 'date_completed', get_string('qualificationmanager_completed', 'report_fitandproper'));
		$mform->addRule('date_completed', null, 'required', null, 'client');
		
		$mform->addElement('select', 'institution', get_string('qualificationmanager_institution', 'report_fitandproper'), $i_options);
		$mform->addRule('institution', null, 'required', null, 'client');
		$mform->addRule('institution', 'You must select an Institution', 'nonzero', null, 'client');
		
		$mform->addElement('text', 'nqf', get_string('qualificationmanager_nqf', 'report_fitandproper'),array('disabled'=>'disabled'));
		
		$mform->addElement('filepicker', 'proof', get_string('qualificationmanager_proof', 'report_fitandproper'), null, array('maxbytes' => 8000000, 'accepted_types' => array('*.pdf','*.docx','*.doc','*.rtf','*.jpg','*.gif','*.tif','*.png')));
		$mform->addRule('proof', null, 'required', null, 'client');
		
		$mform->addElement('hidden','partyid',$partyid);
		$mform->addElement('hidden','op',$op);
		$mform->addElement('hidden','id',$id);
		
		/*
		 * Edit form data
		 */
		if($op == 'edit' && $id != null)
		{
			$u_qualification = $DB->get_record('user_qualification',array('id'=>$id));
			
			$mform->setDefault('qualification', $u_qualification->qualification_id);
			$mform->setDefault('date_completed', $u_qualification->completed);
			$mform->setDefault('institution', $u_qualification->institution_id);
			$mform->setDefault('nqf', $qualifications[$u_qualification->qualification_id]->qualification_level);
		}
		
		
		$this->add_action_buttons(true,get_string('qualificationmanager_submit', 'report_fitandproper'));
						
	}
	
	function validation($data)
	{
		global $DB;
		
		$errors = array();
		$db_file = $DB->count_records('files',array('itemid'=>$data['proof']));
		if ($db_file == 0)
		{
			$errors['proof'] = get_string('required');
		}
		return $errors;
	}
}