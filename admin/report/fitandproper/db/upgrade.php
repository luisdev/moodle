<?php

function xmldb_report_fitandproper_upgrade($oldversion) {
    global $CFG, $DB, $OUTPUT;

    $dbman = $DB->get_manager();
    $result = true;

    if ($oldversion < 2011040123) {

        // Adding code field to fais_category table
        $code_field = new xmldb_field('code', XMLDB_TYPE_CHAR, '255', null, null, null, 'name');
        $fais_categories = new xmldb_table('fais_category');
        if(!$dbman->field_exists($fais_categories, $code_field)) {
            $dbman->add_field($fais_categories, $code_field);
        }
        

        // Adding code field to fais_sub_category table
        $code_field = new xmldb_field('code', XMLDB_TYPE_CHAR, '255', null, null, null, 'name');
        $fais_sub_categories = new xmldb_table('fais_sub_category');
        if(!$dbman->field_exists($fais_sub_categories, $code_field)) {
            $dbman->add_field($fais_sub_categories, $code_field);
        }
        
        upgrade_plugin_savepoint(true, 2011040123, 'report', 'fitandproper');
    }
    
    return $result;
}
?>
