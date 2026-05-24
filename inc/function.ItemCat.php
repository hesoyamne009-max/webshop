<?php
/*

	Muonline WebShop Item List/Settings Script
			Ajax based

*/

function item_cat($string) {
	// Configuration
	require './wshconf.php';
	// Request data
	$itt 			= explode("?", $string);
	if ($itt[0]=='group') { //v0.9
		$result		= mssql_fetch_array(mssql_query("select * from [WebShop_Groups] where [id]='".secure($itt[1])."'"));
		$itt[0]		= 'item';
		$itt[1]		= $result['basedon'];
		$group		= $result;
		$isgroup	= true;
	}
	if ($itt[0]=='item') {
		$uid	= secure($itt[1]);
		$query	= mssql_query("select * from [WebShop] where [uid]='".$uid."'");
		$result	= mssql_fetch_array($query);
		if ($isgroup) {
			$result['credits']	= $group['credits'];
			$result['name']		= $group['name'];
		}
		if (($result['cansellitem']==1) && ($webshop['credits']['sellback_Q']>0) && (!isgroup))
			$xtranote = "<tr><td align=center class=\"cl2\" colspan=2>This item can be soldback for ".round($result['credits']*$webshop['credits']['multiplier']*$webshop['credits']['sellback_Q'])." credits (".round(100*$webshop['credits']['sellback_Q'])."% of its original prise)</td></tr>";
		if ($result['maxitlv']>0) 
			$webshop['limit']['item_level']		= $result['maxitlv'];

		if ($result['maxitop']>0) 
			$webshop['limit']['item_option']	= $result['maxitop'];

		if ($result['maxitxl']>0) 
			$webshop['limit']['item_excellent']	= $result['maxitxl'];
		if ($webshop['image']['addshow']) {
			include_once 'inc/function.iimage.php';
			$itemimg	= ws_image($result['type'],$result['id'],0,true);
			if ($itemimg) {
				$omo 	= ' onMouseOut="return nd();" onMouseOver="overlib(\'<img src='.$itemimg.' border=0>\');" ';
				$inf	=  '<span style="font-size:9px;">'.phrase_item_image.'</span>';
			}
		}
		$cm	= constant("phrase_category_".$result['category']);
		if ($isgroup) {
			$formadd	= '<input type="hidden" value="'.$group['id'].'" id="groupid" name="groupid">';
			$cm		= 'Groups/sets';
			$result['X']	= 'X';
			$result['Y']	= 'X';
			$result['category']="'groups'";
			$q		= mssql_query("select [name],[id],[type],[stickLevel] from [WebShop] where [groupid]='".$group['id']."' order by [Y] desc, [X] desc");
			while ($syr=mssql_fetch_array($q)) {
				if ($webshop['image']['addshow']) {
					include_once 'inc/function.iimage.php';
					$itemimg	= ws_image($syr['id'],$syr['type'],0,$syr['stickLevel']);
					if (file_exists($itemimg)) {
						$imgs	.= '<img src='.$itemimg.' border=0>&nbsp;';
					}
				}
				$itemz	.= $syr['name'].", ";
			}
			$itemz	= substr($itemz,0,-2);
			$omo 	= ' onMouseOut="return nd();" onMouseOver="overlib(\''.$imgs.'\');" ';
			$inf	=  '<span style="font-size:9px;">'.addslashes($itemz).'</span>';
		}
		if (in_array($_COOKIE['WebShopUsername'], explode(',', $webshop['misc']['admins']))) 
			$edit	= '<a href="'.$_SERVER['SCRIPT_NAME'].'?sy=im&item='.htmlspecialchars($result['uid']).'" style="border-bottom: 1px dashed #339966">[edit]</a>';
		else 
			$edit	='';
		$output = '<form name="itemz" id="itemz" method="post" action="'.$_SERVER['SCRIPT_NAME'].'?sy=items&additem=sy">'.$formadd.'<input type="hidden" name="iid" id="iid" value="'.$result['uid'].'" readonly><fieldset style="width: 400px;padding-top: 0px;"><legend class="mu_style2" style="padding: 2px;font-weight:bold;">Item Settings [<a style="font-size: 10px; font-family:verdana;font-variant:normal;" href="#" onClick="wsic('.$result['category'].');">'.$cm.'</a>]</span></legend>
<table width=100% cellpadding=0 style="border: 1px solid #000000;background-color: #DDDDDD;" cellspacing=4><tr style="background-color: #AAAAAA;"><td align="center" style="height: 23px;border: 1px solid #000000;" '.$omo.'><span style="font-variant:small-caps;font-weight:bold;">'.$result['name'].'</span> '.$edit.'<br>'.$inf.'</td><td align=center class="cl2">'.phrase_item_size.'&nbsp;'.$result['X'].'x'.$result['Y'].'<br><b>'.round($result['credits']*$webshop['credits']['multiplier']).'</b> '.phrase_credits.'<input type="hidden" value="'.round($result['credits']*$webshop['credits']['multiplier']).'" id="credit_check" name="credit_check" readonly></td></tr>'.$xtranote;
		// Item Level Adjustment
		if ($result['hasLevel']==1)
		{
			$output .= '<tr><td>
<select style="padding: 0px; width:80px;" onKeyPress="setTimeout(\'doitnow();\',1);" onClick="doitnow();" id="item_level" name="item_level"><optgroup label="'.phrase_item_level.'"><option value="0">0</option>';
			$op=0;
			while ($op<$webshop['limit']['item_level']) {
				$op++;
				$output .= '<option value="'.$op.'">+'.$op.'</option>';
			}
			$output .= '</select></td><td class="cl2"><span id="lvlc" name="lvlc">0</span> '.phrase_credits.'</td></tr>';
		} else 
			$output .= '<select style="display:none;" type="hidden" id="item_level" name="item_level"><option value="0"></option></select>';
		// Item Option Adjustment
		if ($result['hasOption']==1) {
			switch ($result['optionType']) {
				case 1:
					$opmultiplier=1;
					break;
				case 2: 
					$opmultiplier=5;
					break;
				default:
					$opmultiplier=4;
			}
			$output .= '<tr><td><select style="padding: 0px; width:80px;" onKeyPress="setTimeout(\'doitnow6();\',1);" onClick="doitnow6();" id="item_option" name="item_option"><optgroup label="'.phrase_item_option.'"><option value="0">0</option>';
			$op=0;
			while ($op<$webshop['limit']['item_option']) {
				$op++;
				$output .= '<option value="'.$op.'">+'.($op*$opmultiplier).'</option>';
			}
			$output .= '</select></td><td class="cl2"><span id="optc" name="optc">0</span> '.phrase_credits.'</td></tr>';
		} else 
			$output .= '<select style="display:none;" type="hidden" id="item_option" name="item_option"><option value="0"></option></select>';

		// Item Luck Adjustment
		if ($result['luck']==1)
			$output .= '<tr><td><label onKeyPress="setTimeout(\'doitnow1();\',1);" onClick="doitnow1();"><input type="checkbox" id="item_luck" name="item_luck" value="1">'.phrase_item_luck.'</label></td><td class="cl2"><span id="luckc" name="luckc">0</span> '.phrase_credits.'</td></tr>';
		else 
			$output .= '<input type="checkbox" style="display:none;" id="item_luck" name="item_luck" value="1">';

		// Item Skill Adjustment
		if ($result['skill']==1)
			$output.='<tr><td><label onKeyPress="setTimeout(\'doitnow2();\',1);" onClick="doitnow2();"><input type="checkbox" id="item_skill" name="item_skill" value="1">'.phrase_item_skill.'</label> </td><td class="cl2"><span id="skillc" name="skillc">0</span> '.phrase_credits.'</td></tr>';
		else 
			$output .= '<input type="checkbox" style="display:none;" id="item_skill" name="item_skill" value="1">';

		// Excellent Item Options Adjustment
		switch ($result['ex_type']) {
			case -1 :
			$output .= '<input type="checkbox" style="display:none;" value=1 id=ex1 name=ex1><input type="checkbox" style="display:none;" value=1 id=ex2 name=ex2><input type="checkbox" style="display:none;" value=1 id=ex3 name=ex3><input type="checkbox" style="display:none;" value=1 id=ex4 name=ex4><input type="checkbox" style="display:none;" value=1 id=ex5 name=ex5><input type="checkbox" style="display:none;" value=1 id=ex6 name=ex6>';
				break;
			case 0 : 
			$op1	= 'Increase MP/kill +8';
			$op2	= 'Increase HP/kill +8';
			$op3	= 'Increase attacking(wizardly)speed+7';
			$op4	= 'Increase wizardly damage +2%';
			$op5	= 'Increase Damage +level/20';
			$op6	= 'Excellent Damage Rate +10%';
			break;
			case 1 :
			$op1	= 'Increase Zen After Hunt +40%';
			$op2	= 'Defense success rate +10%';
			$op3	= 'Reflect damage +5%';
			$op4	= 'Damage Decrease +4%';
			$op5	= 'Increase MaxMana +4%';
			$op6	= 'Increase MaxHP +4%';
			break;
			case 2 :
			$op1	= ' Increase HP';
			$op2	= ' Increase MP';
			$op3	= ' Ignore opponents defense +3%';
			$op4	= ' Increase Stamina';
			$op5	= ' Increase attack speed';
			$op6	= ' <i>Do not select (Gives nothing)</i>';
			break;
			case 3: 
				$output .='<input type="checkbox" style="display:none;" value="0" id="ex1" name="ex1"><input type="checkbox" style="display:none"; value="0" id="ex2" name="ex2"><input type="checkbox" style="display:none"; value="0" id="ex3" name="ex3"><input type="checkbox" style="display:none"; value="0" id="ex4" name="ex4"><input type="checkbox" style="display:none"; value="0" id="ex5" name="ex5"><input type="checkbox" style="display:none"; value="0" id="ex6" name="ex6">';
			break;
			case 4: 
			$op1	= ' +115 HP';
			$op2	= ' +115 MP';
			$op3	= ' Ignore Enemy\'s defense 3%';
			$op4	= ' +50 Max stamina';
			$op5	= ' Wizardly speed +7';
			$op6	= ' <i>Do not select (Gives nothing)</i>';
			break;
		}
		if (($result['ex_type']!=-1) && ($result['ex_type']!=3))
			$output .= '<tr><td>
	<label><input onclick="doitnow3();" onKeyPress="setTimeout(\'doitnow3();\',1);" type=checkbox value=1 id=ex1 name=ex1>'.$op1.'</label>
	<br>
	<label><input onclick="doitnow3();" onKeyPress="setTimeout(\'doitnow3();\',1);" type=checkbox value=1 id=ex2 name=ex2>'.$op2.'</label>
	<br>
	<label><input onclick="doitnow3();" onKeyPress="setTimeout(\'doitnow3();\',1);" type=checkbox value=1 id=ex3 name=ex3>'.$op3.'</label>
	<br>
	<label><input onclick="doitnow3();" onKeyPress="setTimeout(\'doitnow3();\',1);" type=checkbox value=1 id=ex4 name=ex4>'.$op4.'</label>
	<br>
	<label><input onclick="doitnow3();" onKeyPress="setTimeout(\'doitnow3();\',1);" type=checkbox value=1 id=ex5 name=ex5>'.$op5.'</label>
	<br>
	<label><input onclick="doitnow3();" onKeyPress="setTimeout(\'doitnow3();\',1);" type=checkbox value=1 id=ex6 name=ex6>'.$op6.'</label>
		</td><td class="cl2"><span id="exlc" name="exlc">0</span> '.phrase_credits.'</td></tr>';

	if ($result['ex_type']==3) 
			$output .= '<tr><td>
	<label onclick="doitnow5(0);" onKeyPress="setTimeout(\'doitnow5(0);\',1);"><input type="radio" value="0" id="ancient" name="ancient">Normal</label>
	<br>
	<label onclick="doitnow5(1);" onKeyPress="setTimeout(\'doitnow5(1);\',1);"><input type="radio" value="1" id="ancient" name="ancient">Ancient: +5 stamina</label>
	<br>
	<label onclick="doitnow5(2);" onKeyPress="setTimeout(\'doitnow5(2);\',1);"><input type="radio" value="2" id="ancient" name="ancient">Ancient: +10 stamina</label>
</td><td class="cl2"><span id="exlc" name="exlc">0</span> '.phrase_credits.'</td></tr>';

	if (($result['id']==37)&&($result['type']==12)) {
		if ($webshop['credits']['fenrir_destroy']<1) $fdstr='disabled="disabled"'; else $dstr1= 'onclick="doitnow7(1);" onKeyPress="setTimeout(\'doitnow7(1);\',2);"';
		if ($webshop['credits']['fenrir_protect']<1) $fdprot='disabled="disabled"'; else $prot1= 'onclick="doitnow7(2);" onKeyPress="setTimeout(\'doitnow7(2);\',2);"';
		if ($webshop['credits']['golden_fenrir']<1) $gfprot='disabled="disabled"'; else $prot3= 'onclick="doitnow7(3);" onKeyPress="setTimeout(\'doitnow7(3);\',2);"';
			$output .= '<tr><td>
		<label onclick="doitnow7();" onKeyPress="setTimeout(\'doitnow7();\',2);"><input type="radio" value="0" id="ancient" name="ancient">Normal</label>
		<br>
		<label '.$dstr1.'><input type="radio" '.$fdstr.' value="1" id="ancient" name="ancient">Fenrir +Destroy</label>
		<br>
		<label '.$prot1.'><input type="radio" '.$fdprot.' value="2" id="ancient" name="ancient">Fenrir +Protect</label>
		<br>
		<label '.$prot3.'><input type="radio" '.$gfprot.' value="3" id="ancient" name="ancient">Golden Fenrir</label>
		</td><td class="cl2"><span id="exlc" name="exlc">0</span> '.phrase_credits.'</td></tr>';
	}
		$output .= '<tr><td align="center"><input style="cursor: pointer; background-color: #EEEEEE; color: #111111" onClick="return webshop_confirm_action(\'Are you sure you want to add '.$result['name'].' for \'+document.getElementById(\'shopspan\').innerHTML+\' '.phrase_credits.'?\');" type="submit" value="'.phrase_add_item.'"></td><td style="font-size: 10px; font-family:tahoma;" class="cl2">'.phrase_item_total.' <span id="shopspan" name="shopspan" style="font-weight:bold;">'.round($result['credits']*$webshop['credits']['multiplier']).'</span> '.phrase_credits.'</td></tr>';
		$output .= '</table></fieldset></form>';
		return $output;
	} 
	else {
	if ($string=='groups') {
		$query	= mssql_query("select * from [WebShop_Groups] where [credits]>0");
		$output='<style>.eachl {border-bottom: 1px solid #AAAAAA;font-family:arial;}</style><fieldset style="width: 400px"><legend class="mu_style2" style="padding:0px;font-weight:bold;">Group List</legend>';
		$output.="<table style=\"border: 1px solid #AAAAAA;\" width=100% cellpadding=\"3\" cellspacing=\"0\" border=\"0\"><tr><td style=\"background-color: #BBBBBB;padding:5px;border-bottom: 1px solid #000000;\">&nbsp;</td><td style=\"border-bottom: 1px solid #000000;padding:5px;font-weight:bold;background-color: #BBBBBB;\" class=\"mu_style2\">Group Name</td><td style=\"border-bottom: 1px solid #000000;padding:5px;font-weight:bold;background-color: #BBBBBB;text-align:center;\" class=\"mu_style2\">Items In Group</td><td class=\"mu_style2\" style=\"border-bottom: 1px solid #000000;padding:5px;font-weight:bold;background-color: #BBBBBB;text-align:right;\">".phrase_credits."</td></tr>";
		$i=0;
		while($result=mssql_fetch_array($query)) {
			$i++;
			$res=mssql_fetch_row(mssql_query("select count(*) from [WebShop] where [groupid]='".$result['id']."'"));
			$output .= "<tr onClick=\"this.style.backgroundColor='#DDDDDD;';wsic('group?".$result['id']."');\" onmouseover=\"this.style.backgroundColor='#BBBBBB';\" onmouseout=\"this.style.backgroundColor=''\"><td class='eachl'><b>".$i."</b></td><td class='eachl'><a onClick=\"wsic('group?".$result['id']."');\">".addslashes($result['name'])."</a></td><td align=center class='eachl' style=\"padding-right:10px;\"><b>".$res[0]."</b></td><td align=right class='eachl' style=\"padding-right:10px;\"><b>".round($result['credits']*$webshop['credits']['multiplier'])."</b></td></tr>"; 
		}
		if ($i==0) 
			$output .= '<tr><td class="eachl" colspan="4" align="center" style="font-weight:bold;font-variant:small-caps;color:#000000;"><br>No groups were found<br><br></td></tr>';
		$output .='</table></fieldset>';
	}
	else {
		$query	= mssql_query("select * from [WebShop] where [category]='".secure($string)."' order by credits asc");
		$output='
	<style>
	.eachl {
		border-bottom: 1px solid #AAAAAA;
		font-family:arial;
	}
	</style>
	<fieldset style="width: 400px"><legend class="mu_style2" style="padding:0px;font-weight:bold;">Item List</legend>';
		$output.="<table style=\"border: 1px solid #AAAAAA;\" width=100% cellpadding=\"3\" cellspacing=\"0\" border=\"0\">
	<tr><td style=\"background-color: #BBBBBB;padding:5px;border-bottom: 1px solid #000000;\">&nbsp;</td><td style=\"border-bottom: 1px solid #000000;padding:5px;font-weight:bold;background-color: #BBBBBB;\" class=\"mu_style2\">Item</td><td class=\"mu_style2\" style=\"border-bottom: 1px solid #000000;padding:5px;font-weight:bold;background-color: #BBBBBB;\">".phrase_credits."</td></tr>";
		$i	= 0;
		while ($results=mssql_fetch_array($query)) {
			$i++;	
			if (($results['credits']==0) && ($webshop['credits']['zerocredit']==0)) $i+=-1;
			if (($results['credits']==0) && ($webshop['credits']['zerocredit']==1))
				$output .= "<tr><td><b>".$i."</b></td><td colspan=>(n/a) <s>".addslashes($results['name'])."</s> </td></tr>"; 
			elseif ($results['credits']>0) 
				$output .= "<tr onClick=\"this.style.backgroundColor='#DDDDDD;';wsic('item?".$results['uid']."');\" onmouseover=\"this.style.backgroundColor='#BBBBBB';\" onmouseout=\"this.style.backgroundColor=''\"><td class='eachl'><b>".$i."</b></td><td class='eachl'><a onClick=\"wsic('item?".$results['uid']."');\">".addslashes($results['name'])."</a></td><td align=right class='eachl' style=\"padding-right:10px;\"><b>".round($results['credits']*$webshop['credits']['multiplier'])."</b></td></tr>"; 
			
		}
		// Show a message if category is empty or all items are banned (v0.6)
		if ($i==0) 
			$output .= '<tr><td class="eachl" colspan="3" align="center" style="font-weight:bold;font-variant:small-caps;color:#000000;"><br>No items found in this category<br><br></td></tr>';
		$output.="</table></fieldset>";
		}
	return $output;
	}
}
?>