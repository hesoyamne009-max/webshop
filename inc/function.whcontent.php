<?php
// web shop function to retreive the warehouse contents
function xweb_get_warehouse_contents($account,$mine=1) {
	include 'wshconf.php';
	$il	= 20;
	$itemformat ='<div align=center style=\'padding-left: 6px; padding-right:6px;font-family:arial;font-size: 10px;\'><span style=\'font-weight:bold;font-size: 11px;\'>[Name]</span>  Requirements  Durability [Skill] [Luck] [Excellent] [note]</span></div>';
	$output = '';
	require 'inc/function.iteminfo.php';
	mssql_query("
	declare @items varbinary(1920); 
	set @items = (select [items] from [warehouse] where [AccountId]='".$account."'); 
	print @items;
	");
	$current_items 	= mssql_get_last_message();
	$user_items	= substr($current_items,2);
	$output .=  '<table cellpadding=0 cellspacing=0 style="background-color: #777777; height: 528px; border: 1px solid #FFFFFF;">'; 
	$check	= '011111111';
	$xx	= 0;
	$yy	= 1;
	$line	= 1;
	$onn	= 0;
	$i	= -1;
	while($i<119) {
		$i++;
		if ($xx==8) {
			$xx=1;
			$yy++;
		} 
		else 
			$xx++;

		$TT	= substr($check,$xx,1);
		if ((round($i/8)==$i/8)&&($i!=0))  {
			$output .=  "<td class=\"itemblock\" width=\"32\" height=\"32\" align=center><b>".$line."</b></td></tr><tr>";
			$line++;
		}

		$l	= $i;
		$item 	= ItemInfo(substr($user_items,($il*$i), $il));
		$nor=true;
		if ($nor==true) {
			$refundABLE 	= false;
			$cursor		= 'default';
			$_rnote		= '';
			$ondblclick	= '';
		}
		if (!$item['Y']) 
			$InsPosY=1; 
		else 
			$InsPosY=$item['Y'];

		if (!$item['X']) 
			$InsPosX=1; 
		else { 
			$InsPosX	= $item['X']; 
			$xxx		= $xx; 
			$InsPosXX	= $InsPosX; 
			$InsPosYY	= $InsPosY; 
			while ($InsPosXX > 0) {
				$check	 = substr_replace($check,$InsPosYY,$xxx,1);
				$InsPosXX= $InsPosXX-1;
				$InsPosYY= $InsPosY+1;
				$xxx++;
			}
		}

		$item['name'] 	= addslashes($item['name']);
		if ($TT>1) 
			$check	= substr_replace($check,$TT-1,$xx,1);

		else {
			$output .=  "<td align=\"center\" class=\"itemblock\" style=\"width: ".($InsPosX*32)."px; height: ".($InsPosY*32)."px; padding:0px;vertical-align: middle;\" colspan=\"".$InsPosX."\" rowspan=\"".$InsPosY."\"";
			unset($plusche,$rqs,$luck,$skill,$option,$exl);
			if ($item['name']) {
				if ($item['level']) 
					$plusche = '+'.$item['level'];

				$overlib	= @str_replace('[Name]','<span style=color:'.$item['color'].'>'.$item['name'].' '.$plusche.'</span>', addslashes($itemformat));
				$rqs='';
				if ($item['str'])
					$rqs.=$item['str'].' Strength required<br>';

				if ($item['nrg'])
					$rqs.=$item['nrg'].' Energy required<br>';

				if ($item['cmd'])
					$rqs.=$item['cmd'].' Command required<br>';

				if ($item['agi'])
					$rqs.=$item['agi'].' Agility required<br>';
				if ((!@$item['luck']) && (!@$item['exl']) && (!@$item['skill']) && (!@$item['option'])) 
					$addx='<br>';

				$overlib	= str_replace('Durability', $item['dur'].' durability'.$addx, $overlib);
				$overlib	= str_replace('Requirements', '<br><br>'.$rqs, $overlib);

				if (@$item['opt'])  
					$option='<br><font color=#9aadd5>'.$item['opt'].'</font>';

				if (@$item['luck']) 
					$luck='<br><font color=#9aadd5>'.$item['luck'].'';
				$overlib	= @str_replace('[Luck]', $luck.$option.'</font>', $overlib);

				if (@$item['skill']) 
					$skill='<br><font color=#9aadd5>'.$item['skill'].'</font>';
				$overlib	= @str_replace('[Skill]', $skill, $overlib);

				if (@$item['exl'])
					$exl='<font color=#8CB0EA>'.str_replace('^^','<br>', $item['exl']);

				$overlib	= @str_replace('[Excellent]', $exl,$overlib);
				$overlib	= @str_replace('[note]', $_rnote,$overlib);
				$output 	.= "onClick=\"document.getElementById('ixa').value='".$l."'\" onmouseover=\"return overlib('".$overlib."');\" onmouseout=\"return nd();\">"; 
			if ($webshop['image']['whshow']) {
				$tipme='background-image: url('.$item['thumb'].');background-position: center center; background-repeat: no-repeat;';
				$value="";
			} else {
				$x	= 0;
				$cl	= 0;
				$iname	= explode(" ", $item['name']);
				$value	= '';
				while($x<count($iname)){
					$cl	+= strlen($iname[$x]);
					if ($cl>=((2*$InsPosX)/$InsPosY*1.2)) {
					if ($x!=0) 
						$value .=  "\n";
						$cl	= 0;
					}
					if (($cl!=0) && ($x!=0)) $value .=  " ";	
					$value 	.=  $iname[$x];
					$x++;
				}
			}
			$output 	.=  "<input ".$ondblclick." type=\"button\" style=\"overflow: hidden; text-align: center; padding: 0px; border:0px; height: ".(32*$InsPosY-$InsPosY-1)."px; margin: 0; width:  ".(32*$InsPosX)."px; font-size:9px; ".$tipme."font-family: tahoma; font-variant: normal;color: ".$item['color']."; font-weight:bold; border: 0px solid #000000; background-color: #777779;cursor: ".$cursor."; vertical-align: middle;\" value=\"".$value."\" readonly></td>"; 
			}
			else $output .= ">&nbsp;</td>";
		}
	}
	$output .=  "<td class=\"itemblock\" align=center><b>15</b></td></tr><tr><td class=\"itemblock\" align=center height=32><b>1</b></td><td class=\"itemblock\" align=center><b>2</b></td><td class=\"itemblock\" align=center><b>3</b></td><td class=\"itemblock\" align=center><b>4</b></td><td class=\"itemblock\" align=center><b>5</b></td><td class=\"itemblock\" align=center><b>6</b></td><td class=\"itemblock\" align=center><b>7</b></td><td class=\"itemblock\" align=center><b>8</b></td><td class=\"itemblock\" align=center title='Creator: Savoy'>X</td></tr></table>";
	return $output;
}
?>