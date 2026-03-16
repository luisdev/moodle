<?php
$string['pluginname'] = 'Fit & Proper';
$string['fitandproper:viewfaiscategories'] = 'View FAIS Categories';
$string['fitandproper:deletefaiscategories'] = 'Delete FAIS Categories';
$string['fitandproper:viewinstitutions'] = 'View Institutions';
$string['fitandproper:deleteinstitutions'] = 'Delete Institutions';
$string['fitandproper:viewqualifications'] = 'View Qualifications';
$string['fitandproper:deletequalifications'] = 'Delete Qualifications';
$string['fitandproper:viewcpdactivities'] = 'View CPD Activities';
$string['fitandproper:deletecpdactivities'] = 'Delete CPD Activities';
$string['fitandproper:viewqualificationmaintenance'] = 'View User Qualifications';
$string['fitandproper:viewqualificationmanager'] = 'Capture User Qualifications';
$string['fitandproper:viewcpdactivitymaintenance'] = 'View User CPD Activities';
$string['fitandproper:viewcpdactivitymanager'] = 'Capture User CPD Activities';
$string['fitandproper:viewreexamresultsmaintenance'] = 'View User Re Exam Results';
$string['fitandproper:viewreexamresultsmanager'] = 'Capture User Re Exam Results';
$string['fitandproper:viewreexams'] = 'View RE Exams';
$string['fitandproper:deletereexams'] = 'Delete RE Exams';
$string['fitandproper:viewreresults'] = 'View RE Exam Results';

$string['enabled'] = 'Enabled';
/*
 * Fais Categories
 */
$string['faiscategoryadmin'] = 'FnP: FAIS Categories';
$string['faiscategoryadmin_heading'] = 'FAIS Categories';
$string['faiscategoryadmin_intro'] = 'From here you can add and edit FAIS categories';
$string['faiscategoryadmin_tablehead'] = 'FAIS Categories & Sub-Categories';
$string['faiscategoryadmin_tableedit'] = 'Edit';
$string['faiscategoryadmin_nodisplay'] = 'There are currently no categories';
$string['faiscategoryadmin_report_subcategory_title'] = 'Sub-Categories currently linked to';
$string['faiscategoryadmin_report_cpdactivity_title'] = 'CPD Activities currently linked to';
$string['faiscategoryadmin_report_qualifications_title'] = 'Qualifications currently linked to';
$string['faiscategoryadmin_report_relevels_title'] = 'RE Levels currently linked to';
$string['faiscategoryadmin_report_users'] = 'Linked Users';
$string['faiscategoryadmin_report_reexams'] = 'Linked RE Exams';
$string['faiscategoryadmin_report_no_subcategory'] = 'No Sub Categories are currently linked to this FAIS Category';
$string['faiscategoryadmin_report_no_cpdactivity'] = 'No CPD Activities are currently linked to this FAIS Category';
$string['faiscategoryadmin_report_no_qualification'] = 'No Qualifications are currently linked to this FAIS Category';
$string['faiscategoryadmin_report_no_relevel'] = 'No RE Levels are currently linked to this FAIS Category';
$string['faiscategoryadmin_report_cannotdelete'] = 'Please note: The Category cannot be deleted before all linked Sub-Categories, CPD Activities, Qualifications and RE Levels are unlinked.';
$string['faiscategoryadmin_report_submit'] = 'Edit FAIS Category';
$string['faiscategoryadmin_report_submit_delete'] = 'Delete FAIS Category';
$string['faiscategoryadmin_submit_duplicate_name'] = 'FAIS Category names must be unique';
$string['faiscategoryadmin_submit_duplicate_code'] = 'FAIS Category codes must be unique';
$string['faiscategoryadmin_addcategory'] = 'Add FAIS Category';



$string['faiscategory_nameformat'] = 'Only alphanumeric and spaces';
$string['faiscategory_name'] = 'Category Name';
$string['faiscategory_code'] = 'Category Code';
$string['faiscategory_description'] = 'Category Description';
$string['faiscategory_enabled'] = 'Enabled';
$string['faiscategory_parent'] = 'Parent Category';
$string['faiscategory_submit'] = 'Submit';

/*
 * Institutions
 */
$string['institutionadmin'] = 'FnP: Institutions';
$string['institutionadmin_heading'] = 'Institution Administration';
$string['institutionadmin_tableheadcode'] = 'Institution Code';
$string['institutionadmin_tableheadname'] = 'Institution Name';
$string['institutionadmin_tablenorows'] = 'There are currently no institutions';
$string['institutionadmin_tableedit'] = 'Edit';
$string['institutionadmin_tabledelete'] = 'Delete';
$string['institutionadmin_filterhead'] = 'Filter';
$string['institutionadmin_addnew'] = 'Add New Institution';
$string['institutionadmin_report_user_title'] = 'User';
$string['institutionadmin_report_quali_title'] = 'Qualifications';
$string['institutionadmin_report_cpd_title'] = 'CPD Activities';
$string['institutionadmin_report_submit'] = 'Edit Institution';
$string['institutionadmin_report_submit_delete'] = 'Delete Institution';
$string['institutionadmin_report_deleteinfo'] = 'Please select a replacement institution for all the user CPD Activies and User Qualifications listed above if these linked CPD Activities and Qualifications should not be deleted:';
$string['faiscategoryadmin_report_no_users'] = 'No users currently linked to this institution.';

$string['institution_name'] = 'Institution Name';
$string['institution_nameformat'] = 'Only alphanumeric and spaces';
$string['institution_code'] = 'Institution Code';
$string['institution_codeformat'] = 'Only alphanumeric and underscore(_)';
$string['institution_submit'] = 'Submit';
$string['institution_submit_duplicate_code'] = 'An Institution with this code already exists';
$string['institution_submit_duplicate_name'] = 'An Institution with this name already exists';

/*
 * Qualifications
 */
$string['qualificationadmin'] = 'FnP: Qualifications';
$string['qualificationadmin_heading'] = 'Qualifications Administration';
$string['qualificationadmin_tableheadno'] = 'No';
$string['qualificationadmin_tableheadtitle'] = 'Title';
$string['qualificationadmin_tableheadid'] = 'ID';
$string['qualificationadmin_tableheadlevel'] = 'Level';
$string['qualificationadmin_tableheadcredits'] = 'Credits';
$string['qualificationadmin_formupload'] = 'Upload Qualifications';
$string['qualificationadmin_formfile'] = 'CSV File:';
$string['qualificationadmin_formhead'] = 'Upload Qualifications';
$string['qualificationadmin_formcategory'] = 'FAIS Category';
$string['qualificationadmin_formselect'] = 'Select a FAIS Category';
$string['qualificationadmin_formselect_error'] = 'You must select a FAIS Category';
$string['qualificationadmin_report_add'] = 'New Qualifications Added';
$string['qualificationadmin_report_update'] = 'Modified Qualifications Updated';
$string['qualificationadmin_report_delete'] = 'Removed Qualifications Deleted';
$string['qualificationadmin_report_update_update'] = 'update';
$string['qualificationadmin_report_update_current'] = 'current';
$string['qualificationadmin_report_unchange'] = 'Identical Qualifications Unchanged';
$string['qualificationadmin_report_ignore'] = 'Invalid Qualifications Ignored';
$string['qualificationadmin_report_ignore_error'] = 'Error';
$string['qualificationadmin_report_accept'] = 'Accept';
$string['qualificationadmin_tablenorows'] = 'There are currently no qualifications';

$string['qualificationadmin_filter_head'] = 'Filter by';
$string['qualificationadmin_filter_qualificationname'] = 'Qualification Name';
$string['qualificationadmin_filter_qualificationid'] = 'ID';
$string['qualificationadmin_filter_qualificationnqf'] = 'NQF level';
$string['qualificationadmin_filter_qualificationcredits'] = 'Credits';



/*
 * CPD Activities
 */
$string['cpdactivityadmin'] = 'FnP: CPD Activities';
$string['cpdactivityadmin_heading'] = 'CPD Activities Administration';
$string['cpdactivityadmin_filterhead'] = 'Filter';
$string['cpdactivityadmin_tableheadcode'] = 'Activity Code';
$string['cpdactivityadmin_tableheadtype'] = 'Activity Type';
$string['cpdactivityadmin_tableheadname'] = 'Activity Name';
$string['cpdactivityadmin_addnew'] = 'Add a New CPD Activity';
$string['cpdactivityadmin_tableedit'] = 'Edit';
$string['cpdactivityadmin_tabledelete'] = 'Delete';
$string['cpdactivityadmin_tablenorows'] = 'There are currently no CPD Activities';
$string['cpdactivity_name'] = 'Activity Name';
$string['cpdactivity_code'] = 'Activity Code';
$string['cpdactivity_codeformat'] = 'Only alphanumeric and underscore(_)';
$string['cpdactivity_nameformat'] = 'Only alphanumeric and spaces';
$string['cpdactivity_type'] = 'Activity Type';
$string['cpdactivity_hours'] = 'CPD Hours';
$string['cpdactivity_category'] = 'FAIS Category';
$string['cpdactivity_subcategory'] = 'FAIS Sub-Categories';
$string['cpdactivity_submit'] = 'Submit';
$string['cpdactivityadmin_report_user_title'] = 'User';
$string['cpdactivityadmin_report_time_title'] = 'Date Linked';
$string['cpdactivityadmin_report_no_users'] = 'No users currently linked to this Activity.';
$string['cpdactivityadmin_report_submit'] = 'Edit Activity';
$string['cpdactivityadmin_report_submit_delete'] = 'Delete Activity';
$string['cpdactivityadmin_report_heading'] = 'Users currently linked to';
$string['cpdactivity_submit_duplicate_code'] = 'A CPD Activity with this code already exists';
$string['cpdactivity_submit_duplicate_name'] = 'A CPD Activity with this name already exists';
$string['cpdactivity_submit_nosub'] = 'You must select a sub-category when a category is selected';

/*
 * User Qualifications
 */
$string['qualificationmaintenance'] = 'User Qualification Maintenance';
$string['qualificationmaintenance_usernotfound'] = 'The specified user Party ID number was not found in the database';
$string['qualificationmaintenance_heading'] = 'Qualification Maintenance';
$string['qualificationmaintenance_filter_datefrom'] = 'Date from';
$string['qualificationmaintenance_filter_dateto'] = 'Date to';
$string['qualificationmaintenance_filter_head'] = 'Filter by';
$string['qualificationmaintenance_filter_enable'] = 'Filter by date range';
$string['qualificationmaintenance_filter_submit'] = 'View';
$string['qualificationmaintenance_addnew'] = 'Add a New Qualification';

$string['qualificationmaintenance_tableheadcode'] = 'Number';
$string['qualificationmaintenance_tableheaddesc'] = 'Description';
$string['qualificationmaintenance_tableheadcompleted'] = 'Date Completed';
$string['qualificationmaintenance_tableheadinstitution'] = 'Institution';
$string['qualificationmaintenance_tableheadnqf'] = 'NQF Level';
$string['qualificationmaintenance_tableheadedit'] = 'Edit';
$string['qualificationmaintenance_tableheaddelete'] = 'Delete';
$string['qualificationmaintenance_tableheadproof'] = 'Proof of Qualification';
$string['qualificationmaintenance_tablenorows'] = 'There are currently no qualifications';

$string['qualificationmanager'] = 'User Qualification Manager';
$string['qualificationmanager_heading'] = 'Qualification Manager';
$string['qualificationmanager_qualification'] = 'Qualification';
$string['qualificationmanager_completed'] = 'Date Completed';
$string['qualificationmanager_nqf'] = 'NQF Level';
$string['qualificationmanager_institution'] = 'Institution';
$string['qualificationmanager_proof'] = 'Upload Proof of Qualification';
$string['qualificationmanager_submit'] = 'Submit';

/*
 * User CPD Activities
 */
$string['cpdactivitymaintenance'] = 'User CPD Avtivity Maintenance';
$string['cpdactivitymaintenance_usernotfound'] = 'The specified user Party ID number was not found in the database';
$string['cpdactivitymaintenance_heading'] = 'CPD Activity Maintenance';
$string['cpdactivitymaintenance_filter_datefrom'] = 'Date from';
$string['cpdactivitymaintenance_filter_dateto'] = 'Date to';
$string['cpdactivitymaintenance_filter_head'] = 'Filter by';
$string['cpdactivitymaintenance_filter_enable'] = 'Filter by date range';
$string['cpdactivitymaintenance_filter_submit'] = 'View';
$string['cpdactivitymaintenance_tablenorows'] = 'There are currently no activities';

$string['cpdactivitymaintenance_tableheadcode'] = 'Activity Code';
$string['cpdactivitymaintenance_tableheaddesc'] = 'Description';
$string['cpdactivitymaintenance_tableheadcompleted'] = 'Date Completed';
$string['cpdactivitymaintenance_tableheadinstitution'] = 'Institution';
$string['cpdactivitymaintenance_tableheadhours'] = 'CPD Hours';
$string['cpdactivitymaintenance_tableheadcategories'] = 'FAIS Categories Applicable';
$string['cpdactivitymaintenance_tableheadedit'] = 'Edit';
$string['cpdactivitymaintenance_tableheaddelete'] = 'Delete';
$string['cpdactivitymaintenance_tableheadproof'] = 'Proof of Attendance';
$string['cpdactivitymaintenance_addnew'] = 'Add a New CPD Activity';

$string['cpdactivitymanager_heading'] = 'CPD Activity Manager';
$string['cpdactivitymanager'] = 'User CPD Activity Manager';
$string['cpdactivitymanager_activity'] = 'CPD Activity';
$string['cpdactivitymanager_completed'] = 'Date Completed';
$string['cpdactivitymanager_hours'] = 'CPD Hours';
$string['cpdactivitymanager_institution'] = 'Institution';
$string['cpdactivitymanager_proof'] = 'Upload Proof of Attendance';
$string['cpdactivitymanager_submit'] = 'Submit';

/*
 * RE Exams and levels
 */
$string['reexamadmin'] = 'FnP: RE Exams';
$string['reexamadmin_heading'] = 'RE Exams';
$string['reexamadmin_nodisplay'] = 'There are currently no RE Exams';
$string['reexamadmin_tablehead'] = 'RE Exams';
$string['reexamadmin_tableedit'] = 'Edit';
$string['reexamadmin_levelname'] = 'RE Level Name';
$string['reexamadmin_report_submit'] = 'Edit RE Level';
$string['reexamadmin_report_submit_delete'] = 'Delete RE Level';
$string['reexamadmin_report_submit_delete_exam'] = 'Delete RE Exam';
$string['reexamadmin_report_heading'] = 'Exams currently linked to';
$string['reexamadmin_report_exam_name'] = 'Exam Name';
$string['reexamadmin_report_exam_code'] = 'Exam Code';
$string['reexamadmin_report_grades_uploaded'] = 'Grades Uploaded';
$string['reexamadmin_report_no_exams'] = 'No RE Exams are currently linked to this RE Level';
$string['reexamadmin_examlevel'] = 'RE Level';
$string['reexamadmin_nameformat'] = 'Only alphanumeric and spaces';
$string['reexamadmin_examnumber'] = 'RE Exam Number';
$string['reexamadmin_examname'] = 'RE Exam Name';
$string['reexamadmin_exampass'] = 'RE Exam Pass Mark';
$string['reexamadmin_submit'] = 'Submit';
$string['reexamadmin_submit_duplicate_name'] = 'Name already exists';
$string['reexamadmin_submit_duplicate_number'] = 'Number already exists';
$string['reexamadmin_submit_nolevel'] = 'You must select a Level';
$string['reexamadmin_submit_nosub'] = 'You must select a Sub Category';
$string['reexamadmin_report_exam_heading'] = 'Users currently linked to';
$string['reexamadmin_report_exam_user'] = 'User';
$string['reexamadmin_report_exam_grade'] = 'Grade';
$string['reexamadmin_report_no_exam_user'] = 'No user grades are currently linked to this RE Exam';
$string['reexamadmin_report_deleteinfo'] = 'Please select a replacement RE Level for all the RE Exams and associated exam grades listed above if these linked RE Exams and associated exam grades should not be deleted:';

/*
 * RE Exams Results
 */
$string['reresultsadmin'] = 'FnP: RE Exam Results';
$string['reresultsadmin_heading'] = 'RE Exams Results';
$string['reresultsadmin_tableheadsurname'] = 'Surname';
$string['reresultsadmin_tableheadtitle'] = 'Title';
$string['reresultsadmin_tableheadinitials'] = 'Initials';
$string['reresultsadmin_tableheadid'] = 'ID';
$string['reresultsadmin_tableheademail'] = 'Email';
$string['reresultsadmin_tableheadmobile'] = 'Mobile';
$string['reresultsadmin_tableheadstatus'] = 'Status';
$string['reresultsadmin_tableheadgroup'] = 'Group';
$string['reresultsadmin_tableheadvenue'] = 'Venue';
$string['reresultsadmin_tableheadregistration'] = 'Registration';
$string['reresultsadmin_tableheadevent'] = 'Event';
$string['reresultsadmin_tableheadexam'] = 'Exam';
$string['reresultsadmin_tableheadresult'] = 'Result';
$string['reresultsadmin_tablenorows'] = 'There are currently no RE Exam results';
$string['reresultsadmin_formselect'] = 'Select RE Level';
$string['reresultsadmin_formselect_error'] = 'You must select a RE Level';
$string['reresultsadmin_formhead'] = 'Upload RE Exam Results';
$string['reresultsadmin_formfile'] = 'CSV File';
$string['reresultsadmin_formlevel'] = 'RE Exam Level';
$string['reresultsadmin_formupload'] = 'Upload RE Exams Results';
$string['reresultsadmin_report_add'] = 'New RE Exam Results Added';
$string['reresultsadmin_report_update'] = 'New RE Exam Results Updated';
$string['reresultsadmin_report_delete'] = 'New RE Exam Results Deleted';
$string['reresultsadmin_report_unchange'] = 'New RE Exam Results Unchanged';
$string['reresultsadmin_report_ignore'] = 'New RE Exam Results Ignored';
$string['reresultsadmin_report_update_current'] = 'Current';
$string['reresultsadmin_report_update_update'] = 'Update';
$string['reresultsadmin_report_accept'] = 'Accept';
$string['reresultsadmin_report_ignore_error'] = 'Error';

/*
 * RE Exams Results
 */
$string['reexamresultsmaintenance'] = 'User Re Exam Results Maintenance';
$string['reexamresultsmaintenance_heading'] = 'Re Exam Results Maintenance';
$string['reexamresultsmaintenance_usernotfound'] = 'The specified user Party ID number was not found in the database';
$string['reexamresultsmaintenance_addnew'] = 'Add a New Re Exam Result';
$string['reexamresultsmaintenance_tableheadreexamnumber'] = 'RE Exam Number';
$string['reexamresultsmaintenance_tableheadreexamlevel'] = 'RE Exam Level';
$string['reexamresultsmaintenance_tableheadreexamname'] = 'RE Exam Name';
$string['reexamresultsmaintenance_tableheadresult'] = 'Result';
$string['reexamresultsmaintenance_tableheadedit'] = 'Edit';
$string['reexamresultsmaintenance_tableheaddelete'] = 'Delete';
$string['reexamresultsmaintenance_tablenorows'] = 'There are currently no results';

$string['reexamresultsmanager_heading'] = 'Re Exam Results Manager';
$string['reexamresultsmanager'] = 'User Re Exam Results Manager';
$string['reexamresultsmanager_level'] = 'RE Level';
$string['reexamresultsmanager_exam'] = 'RE Exam Name';
$string['reexamresultsmanager_result'] = 'Result';