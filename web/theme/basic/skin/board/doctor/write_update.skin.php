<?php
if (!defined('_GNUBOARD_')) exit;
// Called only after the current core has checked write permissions and CSRF.
if ($bo_table !== '3_1' || !in_array($w, array('', 'u'), true)) return;
$mokpomc_fields = array_merge(array('wr_code'), array_map(function ($n) { return 'wr_'.$n; }, range(11, 17)));
$mokpomc_set = array();
foreach ($mokpomc_fields as $field) {
    // Missing fields must not erase imported data.
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) continue;
    // common.php already applies G5_ESCAPE_FUNCTION to POST values.
    $value = $_POST[$field];
    $mokpomc_set[] = $field." = '".$value."'";
}
if ($mokpomc_set) {
    sql_query("UPDATE ".$g5['write_prefix']."3_1 SET ".implode(', ', $mokpomc_set)." WHERE wr_id = ".(int)$wr_id);
}
