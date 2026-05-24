<?php
/*

	Mu WebShop Character Status Check Function

*/

// Register the function
function checkstatus($character) {

	// Not a valid character name
	if (strlen($character>10)) 
		return false;

	// Get the character's status
	$query	= mssql_query("select [connectstat] from ".$webshop['mssq']['dbacc'].".dbo.[MEMB_STAT] join [AccountCharacter] on [AccountCharacter].[id]=".$webshop['mssq']['dbacc'].".dbo.[MEMB_STAT].[memb___id] where [GameIDC]='".$character."';");
	$result	= mssql_fetch_row($query);

	// Return true if the character is online
	if ($result[0]=='1') 
		return true;

	// If not well..
	return false;
}

?>