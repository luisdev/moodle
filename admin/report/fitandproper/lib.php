<?php
/*
 * Function to serve the files for download
 */

function report_fitandproper_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload)
{
	
	$fs = get_file_storage();
	$context = get_system_context();
    
    $file = $fs->get_file($context->id, 'report_fitandproper', $filearea, $args[0], '/', $args[1]);
	
   	send_stored_file($file, 0, 0, true);
}

?>