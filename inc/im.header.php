<?php
require './inc/sajax.php';
header('Content-Type: text/html; charset='.language_character_encoding);
$sajax_request_type = "GET";
sajax_init();
sajax_export("find_item");
sajax_handle_client_request();
function find_item($_nameoftehitem) {
	$query	= mssql_query("select [uid] from [WebShop] where [Name] like '%".secure($_nameoftehitem)."%'");
	$result	= mssql_fetch_row($query);
	if ($result[0]!=NULL)
		return ($result[0]-1);
	else
		return -1;
}
print '
<script type="text/javascript">'.xweb_return().'
function itemfind(selectid) {
	document.lawl.itemid.options[selectid].selected = true;
	document.getElementById(\'iname\').value = \'\';

}
function chgid(ename) {
	x_find_item(ename, itemfind);
}
</script>';
?>
