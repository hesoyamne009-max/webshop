<?php
/*

	The MuOnline Advanced WebShop
	ISeeDeadPeople() function:
	Check if the current user has administrator privillages and can enter the twilight zone.

*/

function ISeeDeadPeople() {
	if (!in_array($GLOBALS['mu_user'], explode(',', $GLOBALS['config']['misc']['admins'])))
		return false;
	else
		return true;
}

//
?>