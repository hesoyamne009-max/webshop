<?
function ws_image($level,$level2,$level3,$arr) {
if(@$arr) { 
$xx="00"; 
$images = "index/image/$level$xx$level2"; 
return $images; 
}
else {
$level1 = hexdec(substr($level, 0, 1));
if(($level1 % 2) <> 0)
{
$level2 = "1" . $level2;
$level1--; }
if(hexdec($level3) >= 128)
{ 	$level1 += 16;  }
$level1 /= 2;
$level2 = hexdec($level2);
$xx = "00";
//Images
$images = "index/image/$level1$xx$level2.gif";
return $images;
}
}

?>