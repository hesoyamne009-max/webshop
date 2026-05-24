<?php
/*

	MuOnline WebShop Time Estimation Function
	
*/

function howlongago($date1,$store=false) {
	if ($store)
		$date1	= strtotime($date1);

	$date2	= time();
	$dis	= 0;
	$howlongago=$date2-$date1;
	if ((date("Y",$howlongago)-1970)>0) {
		$hla	= "<b>".(date("Y", $howlongago)-1970)."</b>yrs ";
		$dis=1;
	}
	if (date("z",$howlongago)>0) {
		$hla	.= "<b>".date("z", $howlongago)."</b>days ";
	}
	if ($dis!=1) {
		if (date("G",$howlongago)>2) {
			$hla	.= "<b>".(date("G", $howlongago)-2)."</b>hrs ";
		}
		if (date("i",$howlongago)>0) {
			$hla	.= "<b>".date("i", $howlongago)."</b>min ";
		}
		if (!$hla) {
			$hla	= "<b>".date("s", $howlongago)."</b>sec ";
		}
	}
	return $hla;
}
?>