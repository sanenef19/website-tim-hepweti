<?php
$im = imagecreatefrompng("assets/logo.png");
$w = imagesx($im); $h = imagesy($im);
$out = imagecreatetruecolor($w, $h);
imagealphablending($out, false); imagesavealpha($out, true);
$trans = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefill($out, 0, 0, $trans);
$minX=$w; $minY=$h; $maxX=0; $maxY=0;
for ($y=0; $y<$h; $y++) {
  for ($x=0; $x<$w; $x++) {
    $c = imagecolorsforindex($im, imagecolorat($im,$x,$y));
    if ($c["red"]>235 && $c["green"]>235 && $c["blue"]>235) continue;
    imagesetpixel($out,$x,$y,imagecolorallocatealpha($out,$c["red"],$c["green"],$c["blue"],$c["alpha"]));
    if($x<$minX)$minX=$x; if($x>$maxX)$maxX=$x;
    if($y<$minY)$minY=$y; if($y>$maxY)$maxY=$y;
  }
}
$crop = imagecrop($out, ["x"=>$minX,"y"=>$minY,"width"=>$maxX-$minX+1,"height"=>$maxY-$minY+1]);
imagealphablending($crop,false); imagesavealpha($crop,true);
imagepng($crop, "assets/logo2.png");
echo "SELESAI";
