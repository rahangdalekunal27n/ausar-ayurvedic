<?php
session_set_cookie_params(['lifetime'=>0,'path'=>'/','httponly'=>true,'samesite'=>'Strict','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');
$D=__DIR__.'/data/';$SITE=$D.'site.json';$AUTH=$D.'auth.json';$DEF='ausar@2026';
function out($a,$c=200){http_response_code($c);echo json_encode($a,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);exit;}
function body(){$j=json_decode(file_get_contents('php://input'),true);return is_array($j)?$j:[];}
function need(){if(empty($_SESSION['ok']))out(['error'=>'Please log in again.'],401);if(!hash_equals($_SESSION['csrf']??'',$_SERVER['HTTP_X_CSRF']??''))out(['error'=>'Session expired. Reload the page.'],403);}
function wr($f,$s){$t=$f.'.tmp';if(@file_put_contents($t,$s,LOCK_EX)===false||!@rename($t,$f))out(['error'=>'Could not save. Make the data folder writable on your hosting.'],500);}
function hash_now(){global $AUTH;return is_file($AUTH)?(json_decode(file_get_contents($AUTH),true)['hash']??''):'';}
function pw_ok($p){global $DEF;$h=hash_now();return $h?password_verify($p,$h):hash_equals($DEF,$p);}
$act=$_GET['action']??'';
if($act==='get'){if(!is_file($SITE))out(['error'=>'missing'],404);readfile($SITE);exit;}
if($act==='check')out(['ok'=>!empty($_SESSION['ok']),'csrf'=>$_SESSION['csrf']??'']);
if($act==='logout'){session_destroy();out(['ok'=>true]);}
if($act==='login'){
 $ip=md5($_SERVER['REMOTE_ADDR']??'');$AT=$D.'attempts.json';$a=is_file($AT)?(json_decode(file_get_contents($AT),true)?:[]):[];
 $e=$a[$ip]??[0,time()];if(time()-$e[1]>900)$e=[0,time()];
 if($e[0]>=8)out(['error'=>'Too many attempts. Try again in 15 minutes.'],429);
 if(!pw_ok((string)(body()['password']??''))){$e[0]++;$a[$ip]=$e;wr($AT,json_encode($a));usleep(400000);out(['error'=>'Wrong password.'],401);}
 unset($a[$ip]);wr($AT,json_encode($a));session_regenerate_id(true);$_SESSION['ok']=1;$_SESSION['csrf']=bin2hex(random_bytes(16));
 out(['ok'=>true,'csrf'=>$_SESSION['csrf'],'default'=>!hash_now()]);
}
if($act==='changepw'){need();$b=body();if(!pw_ok((string)($b['old']??'')))out(['error'=>'Current password is wrong.'],400);
 $n=(string)($b['new']??'');if(strlen($n)<8)out(['error'=>'New password must be at least 8 characters.'],400);
 wr($AUTH,json_encode(['hash'=>password_hash($n,PASSWORD_DEFAULT)]));out(['ok'=>true]);}
if($act==='upload'){need();$f=$_FILES['f']??null;if(!$f||$f['error']!==0)out(['error'=>'Upload failed.'],400);
 if($f['size']>4*1024*1024)out(['error'=>'Image is too large (max 4 MB).'],400);
 $i=@getimagesize($f['tmp_name']);$ext=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'][$i[2]??0]??null;
 if(!$ext)out(['error'=>'Please upload a JPG, PNG or WEBP image.'],400);
 $k=($_POST['kind']??'')==='products'?'products':'team';$dir=__DIR__."/uploads/$k/";if(!is_dir($dir))@mkdir($dir,0755,true);
 $n='u'.time().'-'.bin2hex(random_bytes(4)).'.'.$ext;
 if(!move_uploaded_file($f['tmp_name'],$dir.$n))out(['error'=>'Could not store the image. Make the uploads folder writable.'],500);
 out(['path'=>"uploads/$k/$n"]);}
if($act==='save'){need();$in=body();
 $s=function($v,$n){return mb_substr(trim((string)$v),0,$n);};
 $im=function($v){$v=(string)$v;return preg_match('#^(uploads|assets)/[A-Za-z0-9_/\-]+\.(webp|jpe?g|png)$#',$v)&&strpos($v,'..')===false?$v:'';};
 $num=function($v){return max(0,min(1000000,(int)$v));};
 $c=['wa'=>$s(preg_replace('/\D/','',(string)($in['wa']??'')),15),'ph'=>$s($in['ph']??'',30),'hrs'=>$s($in['hrs']??'',60),
  'offer'=>['on'=>!empty($in['offer']['on'])?1:0,'t'=>$s($in['offer']['t']??'',100),'x'=>$s($in['offer']['x']??'',400)],
  'founder'=>['i'=>$im($in['founder']['i']??'')],'team'=>[],'products'=>[]];
 foreach(array_slice((array)($in['team']??[]),0,100) as $m)$c['team'][]=['id'=>(int)($m['id']??0),'n'=>$s($m['n']??'',80),'r'=>$s($m['r']??'',80),'c'=>$s($m['c']??'',60),'i'=>$im($m['i']??'')];
 foreach(array_slice((array)($in['products']??[]),0,200) as $p)$c['products'][]=['id'=>(int)($p['id']??0),'n'=>$s($p['n']??'',120),'s'=>$s($p['s']??'',80),'c'=>$s($p['c']??'',40),'p'=>$num($p['p']??0),'m'=>$num($p['m']??0),'v'=>!empty($p['v'])?1:0,'i'=>$im($p['i']??'')];
 $j=json_encode($c,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);wr($SITE,$j);
 foreach(['products','team'] as $k)foreach(glob(__DIR__."/uploads/$k/u*")?:[] as $f)if(strpos($j,"uploads/$k/".basename($f))===false&&filemtime($f)<time()-3600)@unlink($f);
 out(['ok'=>true]);}
out(['error'=>'Unknown action'],404);
