<?php

defined('MOODLE_INTERNAL') || die;

/*
 * FAIS Categories admin
 */
$ADMIN->add('reports', new admin_externalpage('fiascategoryadmin', get_string('faiscategoryadmin', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/faiscategoryadmin.php",'report/fitandproper:viewfaiscategories'));

/*
 * Intitutions admin
 */
$ADMIN->add('reports', new admin_externalpage('institutionadmin', get_string('institutionadmin', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/institutionadmin.php",'report/fitandproper:viewinstitutions'));

/*
 * Qualifications admin
 */
$ADMIN->add('reports', new admin_externalpage('qualificationadmin', get_string('qualificationadmin', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationadmin.php",'report/fitandproper:viewqualifications'));

/*
 * CPD Activities admin
 */
$ADMIN->add('reports', new admin_externalpage('cpdactivityadmin', get_string('cpdactivityadmin', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/cpdactivityadmin.php",'report/fitandproper:viewcpdactivities'));

/*
 * Qualification maintenance
 */
$userid = optional_param('userid',null,PARAM_TEXT);
$partyid = optional_param('partyid',null,PARAM_TEXT);
$ADMIN->add('reports', new admin_externalpage('qualificationmaintenance', get_string('qualificationmaintenance', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationmaintenance.php?userid=".$userid,'report/fitandproper:viewqualificationmaintenance',true));

/*
 * Qualification manager
 */
$ADMIN->add('reports', new admin_externalpage('qualificationmanager', get_string('qualificationmanager', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/qualificationmanager.php",'report/fitandproper:viewqualificationmanager',true));

/*
 * CPD Activity maintenance
 */
$ADMIN->add('reports', new admin_externalpage('cpdactivitymaintenance', get_string('cpdactivitymaintenance', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/cpdactivitymaintenance.php?userid=".$userid,'report/fitandproper:viewcpdactivitymaintenance',true));

/*
 * CPD Activity manager
 */
$ADMIN->add('reports', new admin_externalpage('cpdactivitymanager', get_string('cpdactivitymanager', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/cpdactivitymanager.php",'report/fitandproper:viewcpdactivitymanager',true));

/*
 * Reexam Results maintenance
 */
$ADMIN->add('reports', new admin_externalpage('reexamresultsmaintenance', get_string('reexamresultsmaintenance', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamresultsmaintenance.php?partyid=".$partyid,'report/fitandproper:viewreexamresultsmaintenance',true));

/*
 * Reexam Results manager
 */
$ADMIN->add('reports', new admin_externalpage('reexamresultsmanager', get_string('reexamresultsmanager', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamresultsmanager.php?partyid=".$partyid,'report/fitandproper:viewreexamresultsmanager',true));

/*
 * RE Exams
 */
$ADMIN->add('reports', new admin_externalpage('reexamadmin', get_string('reexamadmin', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/reexamadmin.php",'report/fitandproper:viewreexams'));

/*
 * RE Exams Results
 */
$ADMIN->add('reports', new admin_externalpage('reresultsadmin', get_string('reresultsadmin', 'report_fitandproper'), "$CFG->wwwroot/$CFG->admin/report/fitandproper/reresultsadmin.php",'report/fitandproper:viewreresults'));