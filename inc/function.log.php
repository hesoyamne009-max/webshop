<?php
/*
	Mu WebShop Insert Log Function -> Simple and easy
*/

function shoplog($message) {
	mssql_query("insert into [WebShop_Log] (accountid,details,dateline) VALUES ('".$GLOBALS['mu_user']."','".secure($message)."',".time().");");
}
?>