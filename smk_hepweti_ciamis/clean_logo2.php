<?php
$im = imagecreatefrompng("assets/logo.png");
$w = imagesx($im); $h = imagesy($im);
function isWhite($im,$x,$y){
  $c = imagecolorsforindex($im, imagecolorat($im,$x,$y));
  return $c["red"]>235 && $c["green"]>235 && $c["blue"]>235;
}
$visited = array_fill(0,$h,str_repeat("\0",$w));
$queue = [];
for($x=0;$x<$w;$x++){ $queue[]=[$x,0]; $queue[]=[$x,$h-1]; }
for($y=0;$y<$h;$y++){ $queue[]=[0,$y]; $queue[]=[$w-1,$y]; }
$head=0;
while($head<count($queue)){
  [$x,$y]=$queue[$head++];
  if($x<0||$y<0||$x>=$w||$y>=$h) continue;
  if($visited[$y][$x]==="\1") continue;
  if(!isWhite($im,$x,$y)) continue;
  $visited[$y][$x]="\1";
  $queue[]=[$x+1,$y]; $queue[]=[$x-1,$y];
  $queue[]=[$x,$y+1]; $queue[]=[$x,$y-1];
}
$out = imagecreatetruecolor($w,$h);
imagealphablending($out,false); imagesavealpha($out,true);
imagefill($out,0,0,imagecolorallocatealpha($out,0,0,0,127));
$minX=$w;$minY=$h;$maxX=0;$maxY=0;
for($y=0;$y<$h;$y++) for($x=0;$x<$w;$x++){
  if($visited[$y][$x]==="\1") continue;
  $c=imagecolorsforindex($im,imagecolorat($im,$x,$y));
  imagesetpixel($out,$x,$y,imagecolorallocatealpha($out,$c["red"],$c["green"],$c["blue"],$c["alpha"]));
  if($x<$minX)$minX=$x; if($x>$maxX)$maxX=$x;
  if($y<$minY)$minY=$y; if($y>$maxY)$maxY=$y;
}
$crop=imagecrop($out,["x"=>$minX,"y"=>$minY,"width"=>$maxX-$minX+1,"height"=>$maxY-$minY+1]);
imagealphablending($crop,false); imagesavealpha($crop,true);
imagepng($crop,"assets/logo2.png");
echo "SELESAI";
