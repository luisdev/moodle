<?php
$capabilities = array(
    'report/fitandproper:viewfaiscategories' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),	
	'report/fitandproper:deletefaiscategories' => array(        
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:viewinstitutions' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:deleteinstitutions' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:viewqualifications' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:deletequalifications' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:viewcpdactivities' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:deletecpdactivities' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:viewqualificationmaintenance' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM,
    	'archetypes' => array(
            'manager' => CAP_ALLOW
        ),
    ),
    'report/fitandproper:viewqualificationmanager' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM,
    	'archetypes' => array(
            'manager' => CAP_ALLOW
        ),
    ),
    'report/fitandproper:viewcpdactivitymaintenance' => array(
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM,
    	'archetypes' => array(
            'manager' => CAP_ALLOW
        ),
    ),
    'report/fitandproper:viewcpdactivitymanager' => array(
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM,
    	'archetypes' => array(
            'manager' => CAP_ALLOW
        ),
    ),

    'report/fitandproper:viewreexamresultsmaintenance' => array(
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM,
    	'archetypes' => array(
            'manager' => CAP_ALLOW
        ),
    ),
    
    'report/fitandproper:viewreexamresultsmanager' => array(
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM,
    	'archetypes' => array(
            'manager' => CAP_ALLOW
        ),
    ),
    
    'report/fitandproper:viewreexams' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:deletereexams' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    ),
    'report/fitandproper:viewreresults' => array(        
        'captype' => 'wtite',
        'contextlevel' => CONTEXT_SYSTEM
    )
);