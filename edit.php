<?php
require_once 'config.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){header("Location: index.php");exit;}
$s=$pdo->prepare("SELECT * FROM equipment WHERE id=:id");$s->execute([':id'=>$id]);$r=$s->fetch();
if(!$r){die("no gear with that id");}
$err=[];$tag=$r['asset_tag'];$name=$r['equipment_name'];$cat=$r['category'];$specs=$r['specs_or_model'];$st=$r['status'];$loc=$r['location'];$notes=$r['notes']??'';
$sts=['Operational','Needs Repair','In Maintenance','Retired'];
if($_SERVER['REQUEST_METHOD']==='POST'){
$tag=trim($_POST['asset_tag']??'');$name=trim($_POST['equipment_name']??'');$cat=trim($_POST['category']??'');
$specs=trim($_POST['specs_or_model']??'');$st=$_POST['status']??'Operational';$loc=trim($_POST['location']??'');$notes=trim($_POST['notes']??'');
if($tag==='')$err[]="need asset tag";
if($name==='')$err[]="gear name missing";
if($cat==='')$err[]="put category";
if($specs==='')$err[]="put specs or model";
if(!in_array($st,$sts,true))$err[]="bad status";
if($loc==='')$err[]="where is it sitting?";
if(!$err){
try{
$u=$pdo->prepare("UPDATE equipment SET asset_tag=:t,equipment_name=:n,category=:c,specs_or_model=:sp,status=:s,location=:l,notes=:o WHERE id=:id");
$u->execute([':t'=>$tag,':n'=>$name,':c'=>$cat,':sp'=>$specs,':s'=>$st,':l'=>$loc,':o'=>$notes,':id'=>$id]);
header("Location: index.php");exit;
}catch(PDOException $e){$err[]=$e->getCode()==='23000'?"another item already uses that tag":"update failed: ".$e->getMessage();}
}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Edit Equipment</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.box{max-width:620px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
h2{margin:0 0 14px;font-size:16px;border-bottom:1px solid #2e3640;padding-bottom:8px}
.f{margin-bottom:11px}label{display:block;margin-bottom:4px;color:#9da7b3;font-size:12px}
input,select,textarea{width:100%;background:#0d1117;color:#e6edf3;border:1px solid #30363d;padding:7px 9px;font-family:inherit;font-size:12px}
.btn{display:inline-block;padding:7px 12px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;cursor:pointer;font-family:inherit;font-size:12px}
.btn-ok{background:#1f4e2b;border-color:#2ea043;color:#aff5b4}
.bad{background:#4a1c20;border:1px solid #da3633;color:#ffa198;padding:9px;margin-bottom:12px}
</style>
</head>
<body>
<div class="box">
<h2>[EDIT EQUIPMENT]</h2>
<?php if($err):?><div class="bad"><?php foreach($err as $x):?><div>- <?=e($x)?></div><?php endforeach;?></div><?php endif;?>
<form method="POST">
<div class="f"><label>asset tag</label><input name="asset_tag" value="<?=e($tag)?>" required></div>
<div class="f"><label>equipment name</label><input name="equipment_name" value="<?=e($name)?>" required></div>
<div class="f"><label>category</label><input name="category" value="<?=e($cat)?>" required></div>
<div class="f"><label>specs / model</label><input name="specs_or_model" value="<?=e($specs)?>" required></div>
<div class="f"><label>status</label><select name="status"><?php foreach($sts as $x):?><option<?=$st===$x?' selected':''?>><?=e($x)?></option><?php endforeach;?></select></div>
<div class="f"><label>location / spot</label><input name="location" value="<?=e($loc)?>" required></div>
<div class="f"><label>notes</label><textarea name="notes" rows="3"><?=e($notes)?></textarea></div>
<button class="btn btn-ok" type="submit">update gear</button>
<a class="btn" href="index.php">cancel</a>
</form>
</div>
</body>
</html>