<?php
/*

	The MuOnline WebShop Menu Class

*/

class mainmenu {
	var $items = '<div id="menu" width=100%><span id="leftmenu" width=100%><br><br><table width=100% cellpadding=0 cellspacing=0 border=0>';
	var $menuid = 0;
	function item($name,$link=''){
		$highlight='';
		if ($link=="index.php?sy=".$_GET['sy'])
			$highlight = "<u>";
		$this->menuid++;
		$Bullet	= '';
		$bullet	= '';
		$ss	= '';
		if ($link=='') 
			$nlt	= ''; 
		else 
		{
			$nlt	= 'document.location=\''.$link.'\';';;
			$Bullet	= "<img src=index/1.gif>";
			$bullet	= "<img src=index/1.gif>";
			$ss	= "<span id=".$this->menuid." name=".$this->menuid.">".$Bullet."</span> <a>";
		}
		$this->items	.= '<tr><td onMouseOver="document.getElementById(\''.$this->menuid.'\').innerHTML=\''.$bullet.'\';" onMouseOut="document.getElementById(\''.$this->menuid.'\').innerHTML=\''.$Bullet.'\';" style="font-family: arial;font-size: 12px;font-variant: small-caps; padding-bottom:2px; height:19px;" onClick="'.$nlt.';return nd();">'.$ss.$highlight.$name.'</u></a></td></tr>';
	}
	function item_admin($name,$link=''){
		$this->menuid++;
		$highlight='';
		if ($link=="index.php?sy=".$_GET['sy'])
			$highlight = "<u>";
		if (in_array($GLOBALS['mu_user'], explode(',', $GLOBALS['config']['misc']['admins']))) 
			$this->items	.= '<tr><td style="padding-bottom:2px;font-family: arial;font-size: 12px;font-variant: small-caps;" height=19 onClick="document.location=\''.$link.'\';return nd();"><span><img src=index/1.gif></span> <a><i>'.$highlight.$name.'</u></i></a></td></tr>';
	}
}
?>