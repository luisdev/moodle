<?php
require_once($CFG->libdir.'/formslib.php');

/**
 * a Class to diplay the add/edit for user reexam result
 */
class reexamresultsmanager_edit_form extends moodleform {

	function definition()
	{
		global $DB;

		$mform = $this->_form;
		$partyid = $this->_customdata['partyid'];
		$op = $this->_customdata['op'];
		$id = $this->_customdata['id'];

		/*
		 * Get all the results
		 */
		$levels = $DB->get_records('re_level',array('enabled'=>1,'deleted'=>0),'name','id,name');
		$l_options = array(0=>'Select a Re Level');
		if($levels)
		{
			foreach($levels as $l)
			{
				$l_options[$l->id] = $l->name;
			}
		}

		$e_options = array(0=>"Select Re Level first");
		/*
		 * Edit form data
		 */
		if($op == 'edit' && $id != null)
		{
			$reexam_result = $DB->get_record('re_exam_result',array('id'=>$id));

			$mform->setDefault('level', $reexam_result->re_level_id);

                        $exams = $DB->get_records('re_exam',array('enabled'=>1,'deleted'=>0,'re_level_id'=>$reexam_result->re_level_id),'name','id,name');
			$count = count($exams);

			if($count > 0)
			{
				foreach($exams as $e)
				{
                                    $e_options[$e->id] = $e->name;
				}
			}
			$mform->setDefault('re_exam', $reexam_result->re_exam_id);
                        $mform->setDefault('result', $reexam_result->result);
                        
		}

		$mform->addElement('select', 'level', get_string('reexamresultsmanager_level', 'report_fitandproper'), $l_options);
		$mform->addRule('level', null, 'required', null, 'client');
		$mform->addRule('level', 'You must select a Re Exam Level', 'nonzero', null, 'client');

		$mform->addElement('select', 're_exam', get_string('reexamresultsmanager_exam', 'report_fitandproper'), $e_options);
		$mform->addRule('re_exam', null, 'required', null, 'client');
		$mform->addRule('re_exam', 'You must select an Exam', 'nonzero', null, 'client');

		$mform->addElement('text', 'result', get_string('reexamresultsmanager_result', 'report_fitandproper'));
		$mform->addRule('result', null, 'required', null, 'client');
		$mform->addRule('result', null, 'numeric', null, 'client');
		$mform->addRule('result', null, 'nopunctuation', null, 'client');

		$mform->addElement('hidden','partyid',$partyid);
		$mform->addElement('hidden','op',$op);
		$mform->addElement('hidden','id',$id);


		$this->add_action_buttons(true,get_string('qualificationmanager_submit', 'report_fitandproper'));

	}

}