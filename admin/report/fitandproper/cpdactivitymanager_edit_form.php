<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the add/edit for user cpd activity maintenance
 */
class cpdactivitymanager_edit_form extends moodleform {

	function definition()
	{
		global $DB;
		
		$mform = $this->_form;
		$partyid = $this->_customdata['partyid'];
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];
		
		/*
		 * Get all the activities
		 */
		$activities = $DB->get_records('cpd_activity',array('enabled'=>1,'deleted'=>0),'name','id,name,hours');
		
		$a_options = array(0=>'Select an Activity');
		if($activities)
		{
			foreach($activities as $a)
			{
				$a_options[$a->id] = $a->name;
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
		
		$sub_categories = array();
		/*
		 * Edit form data
		 */
		if($op == 'edit' && $id != null)
		{
			$u_activity = $DB->get_record('user_cpd_activity',array('id'=>$id));
			
			$mform->setDefault('activity', $u_activity->cpd_activity_id);
			$mform->setDefault('date_completed', $u_activity->completed);
			$mform->setDefault('institution', $u_activity->institution_id);

			$sql = 'SELECT sc.id as subid,sc.name AS subcategory,c.name AS topcategory,a.hours FROM {cpd_activity} a INNER JOIN {cpd_activity_fais_sub_cat} ascl ON (ascl.cpd_activity_id = a.id) INNER JOIN {fais_sub_category} sc ON (ascl.fais_sub_category_id = sc.id) INNER JOIN {fais_category} c ON (sc.fais_category_id = c.id) WHERE a.id = ? AND sc.deleted != 1';
	
			$sub_cats = $DB->get_records_sql($sql,array($u_activity->cpd_activity_id));
			$count = count($sub_cats);
						
			if($count > 0)
			{	
				foreach($sub_cats as $s)
				{
					$sub_categories[$s->subid] = $s->subcategory;
					$hours = $s->hours;
					$category = $s->topcategory;					
				}
			}
			$mform->setDefault('category',$category);
			$mform->setDefault('hours',$hours);
		}else
		{
			$mform->setDefault('category','Please select an Activity');
		}
		
		$mform->addElement('select', 'activity', get_string('cpdactivitymanager_activity', 'report_fitandproper'), $a_options);
		$mform->addRule('activity', null, 'required', null, 'client');
		$mform->addRule('activity', 'You must select a CPD Activity', 'nonzero', null, 'client');
		
		$mform->addElement('date_selector', 'date_completed', get_string('cpdactivitymanager_completed', 'report_fitandproper'));
		$mform->addRule('date_completed', null, 'required', null, 'client');
		
		$mform->addElement('select', 'institution', get_string('cpdactivitymanager_institution', 'report_fitandproper'), $i_options);
		$mform->addRule('institution', null, 'required', null, 'client');
		$mform->addRule('institution', 'You must select an Institution', 'nonzero', null, 'client');
		
		$mform->addElement('text', 'hours', get_string('cpdactivitymanager_hours', 'report_fitandproper'),array('disabled'=>'disabled'));
		
		$mform->addElement('text', 'category', get_string('cpdactivity_category', 'report_fitandproper'),array('disabled'=>'disabled'));
		
		$subselect = $mform->addElement('select', 'subcategory', get_string('cpdactivity_subcategory', 'report_fitandproper'), $sub_categories,array('disabled'=>'disabled'));
		$subselect->setMultiple(true);
				
		$mform->addElement('filepicker', 'proof', get_string('cpdactivitymanager_proof', 'report_fitandproper'), null, array('maxbytes' => 8000000, 'accepted_types' => array('*.pdf','*.docx','*.doc','*.rtf','*.jpg','*.gif','*.tif','*.png')));
		$mform->addRule('proof', null, 'required', null, 'server');
		
		$mform->addElement('hidden','partyid',$partyid);
		$mform->addElement('hidden','op',$op);
		$mform->addElement('hidden','id',$id);
		
		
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