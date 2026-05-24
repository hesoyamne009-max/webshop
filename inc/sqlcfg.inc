<?PHP
/*********************************************************************************************

			       MuOnline WebShop

	Do not edit the lines below unless you know exactly what you are doing
	I am not responsible for any damage done to your server after you have
	manipulated (even a slitest symbold) in the web page.

									   <savoy@vachev.net>
*********************************************************************************************/
require_once 'wshconf.php';
$sqladdr 	= $webshop['mssq']['host'];	// MSSQL Server Address (Host\ip)
$sqluser 	= $webshop['mssq']['user'];	// MSSQL Server Username
$sqlpass 	= $webshop['mssq']['pass'];	// MSSQL Server Username Password
$sqldb		= $webshop['mssq']['db'];	// MSSQL Database to use


if (!mssql_connect($sqladdr, $sqluser, $sqlpass)) die("<center>A Conntection With The Server Cannot Be Established, Please Contact The Tech Support Staff!</center>");
if (!mssql_select_db($sqldb)) die("<center>A Conntection With The DB Cannot Be Established, Please Contact The Tech Support Staff!</center>");


function xw_sanitycheck($str){
	if(strpos(str_replace("''",""," $str"),"'")!=false)
		return str_replace("'", "''", $str);
	else
		return $str;
}


function secure($str){
	// Case of an array
	if (is_array($str)) {
		foreach($str AS $id => $value) {
			$str[$id] = secure($value);
		}
	}
	else
		$str = xw_sanitycheck($str);

	return $str;
}

// Get Filter
$xweb_AI	= array_keys($_GET);
$i=0;
while($i<count($xweb_AI)) {
	$_GET[$xweb_AI[$i]]=secure($_GET[$xweb_AI[$i]]);
	$i++;
}


// Request Filter
$xweb_AI	= array_keys($_REQUEST);
$i=0;
while($i<count($xweb_AI)) {
	$_REQUEST[$xweb_AI[$i]]=secure($_REQUEST[$xweb_AI[$i]]);
	$i++;
}


// Post Filter
$xweb_AI	= array_keys($_POST);
$i=0;
while($i<count($xweb_AI)) {
	$_POST[$xweb_AI[$i]]=secure($_POST[$xweb_AI[$i]]);
	$i++;
}

// Cookie Filter 
$xweb_AI	= array_keys($_COOKIE);
$i=0;
while($i<count($xweb_AI)) {
	$_COOKIE[$xweb_AI[$i]]=secure($_COOKIE[$xweb_AI[$i]]);
	$i++;
}
?>