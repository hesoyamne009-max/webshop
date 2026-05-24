<?php
require './inc/sajax.php';
require './inc/function.ItemCat.php';
header('Content-Type: text/html; charset='.language_character_encoding);
$sajax_request_type = "GET";
sajax_init();
sajax_export("item_cat");
sajax_handle_client_request();
echo '<script type="text/javascript">'.xweb_return().'
function change_ws(contents) {
	document.getElementById("item_content").innerHTML = contents;
}
function wsic(thething) {
	change_ws(\'<img src="index/loading.gif">\');
	x_item_cat(thething, change_ws);
}
// Level Credit Check
function doitnow() {
	document.getElementById(\'lvlc\').innerHTML="<b>"+document.getElementById(\'item_level\').value*'.$webshop['credits']['itemlvl'].'+"</b>";
	checkall();
}
// Luck Credit Check
function doitnow1() {
	checkall();
	if (document.getElementById(\'item_luck\').checked == true) {
		document.getElementById(\'luckc\').innerHTML="<b>"+'.$webshop['credits']['itemluck'].'+"</b>";
	} else{ 
		document.getElementById(\'luckc\').innerHTML=\'0\';
	}
}
// Skill Credit Check
function doitnow2() {
	checkall();
	if (document.getElementById(\'item_skill\').checked == true) {
		document.getElementById(\'skillc\').innerHTML="<b>"+'.$webshop['credits']['itemskill'].'+"</b>";
	} else{ 
		document.getElementById(\'skillc\').innerHTML=\'0\';
	}
}
function doitnow3() {
	oput 	= 0;
	ittt	= '.$webshop['credits']['itemexl'].';
	if (document.getElementById(\'ex1\').checked == true) {
		oput=oput+ittt;
	} 
	if (document.getElementById(\'ex2\').checked == true) {
		oput=oput+ittt;
	} 
	if (document.getElementById(\'ex3\').checked == true) {
		oput=oput+ittt;
	} 
	if (document.getElementById(\'ex4\').checked == true) {
		oput=oput+ittt;
	} 
	if (document.getElementById(\'ex5\').checked == true) {
		oput=oput+ittt;
	} 
	if (document.getElementById(\'ex6\').checked == true) {
		oput=oput+ittt;
	} 
	sup = oput/ittt;
	if (sup>'.$webshop['limit']['item_excellent'].') {
		alert(\'You can have only '.$webshop['limit']['item_excellent'].' excellent options per item, your item will not be added!!\');
	}
	if (oput>0) {
		document.getElementById(\'exlc\').innerHTML="<b>"+oput+"</b>";
	} else {
		document.getElementById(\'exlc\').innerHTML=oput;
	}
	checkall();
}
function doitnow5(asd) {
	if (asd==1) {
		oput = \'<b>\'+'.$webshop['credits']['ancient1'].'+\'</b>\';
	}
	else if (asd==2) {
		oput = \'<b>\'+'.$webshop['credits']['ancient2'].'+\'</b>\';
	}
	else oput = \'0\';
	document.getElementById(\'exlc\').innerHTML=oput;
	checkall(asd);
}
function doitnow6() {
	document.getElementById(\'optc\').innerHTML="<b>"+document.getElementById(\'item_option\').value*'.$webshop['credits']['itemopt'].'+"</b>";
	checkall();
}
function checkall(asd, fr) {
	credits = Math.ceil(document.getElementById(\'credit_check\').value);
	credits = credits + document.getElementById(\'item_level\').value*'.$webshop['credits']['itemlvl'].';
	credits = credits + document.getElementById(\'item_option\').value*'.$webshop['credits']['itemopt'].';
	if (document.getElementById(\'item_skill\').checked == true) {
		credits = credits + '.$webshop['credits']['itemskill'].';
	}
	if (document.getElementById(\'item_luck\').checked == true) {
		credits = credits + '.$webshop['credits']['itemluck'].';
	}
	ittt	= '.$webshop['credits']['itemexl'].';
	if (document.getElementById(\'ex1\').checked == true) {
		credits=credits+ittt;
	} 
	if (document.getElementById(\'ex2\').checked == true) {
		credits=credits+ittt;
	} 
	if (document.getElementById(\'ex3\').checked == true) {
		credits=credits+ittt;
	} 
	if (document.getElementById(\'ex4\').checked == true) {
		credits=credits+ittt;
	} 
	if (document.getElementById(\'ex5\').checked == true) {
		credits=credits+ittt;
	} 
	if (document.getElementById(\'ex6\').checked == true) {
		credits=credits+ittt;
	}
	if (asd==1) {
		credits = credits + '.$webshop['credits']['ancient1'].';
	}
	else if (asd==2) {
		credits = credits + '.$webshop['credits']['ancient2'].';
	}
	document.getElementById(\'shopspan\').innerHTML=credits;
}


function doitnow7(asd) {
	credits = Math.ceil(document.getElementById(\'credit_check\').value);
	if (asd==1) {
		oput = \'<b>\'+'.$webshop['credits']['fenrir_destroy'].'+\'</b>\';
	}
	else if (asd==2) {
		oput = \'<b>\'+'.$webshop['credits']['fenrir_protect'].'+\'</b>\';
	}
	else if (asd==3) {
		oput = \'<b>\'+'.$webshop['credits']['golden_fenrir'].'+\'</b>\';
	}
	else oput = \'0\';
	if (asd==1) {
		credits = credits + '.$webshop['credits']['fenrir_destroy'].';
	}
	else if (asd==2) {
		credits = credits + '.$webshop['credits']['fenrir_protect'].';
	}
	document.getElementById(\'exlc\').innerHTML=oput;
	document.getElementById(\'shopspan\').innerHTML=credits;
}
</script>
';
?>