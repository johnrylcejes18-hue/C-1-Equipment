<?php
require_once 'config.php';

$search = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = "SELECT * FROM equipment WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (asset_tag LIKE :q OR equipment_name LIKE :q OR category LIKE :q OR specs_or_model LIKE :q OR location LIKE :q)";
    $params[':q'] = "%$search%";
}

$allowedStatuses = ['Operational', 'Needs Repair', 'In Maintenance', 'Retired'];
if (in_array($statusFilter, $allowedStatuses, true)) {
    $sql .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Bench Equipment Log</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.wrap{max-width:1060px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
.top{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:1px solid #2e3640;padding-bottom:12px;margin-bottom:14px}
h1{margin:0;font-size:18px;letter-spacing:.5px;color:#f3f4f6}
.sub{color:#8b949e;font-size:12px;margin-top:3px}
.btn{display:inline-block;padding:7px 11px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;cursor:pointer;font-family:inherit;font-size:12px}
.btn:hover{background:#2d333b}
.btn-add{background:#1f4e2b;border-color:#2ea043;color:#aff5b4}
.btn-del{background:#4a1c20;border-color:#da3633;color:#ffa198;padding:4px 8px;font-size:11px}
.btn-sm{padding:4px 8px;font-size:11px}
.flt{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
input,select,textarea{background:#0d1117;color:#e6edf3;border:1px solid #30363d;padding:7px 9px;font-family:inherit;font-size:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:8px 9px;border:1px solid #262c36;text-align:left;vertical-align:top}
th{background:#12161b;color:#9da7b3;text-transform:uppercase;font-size:11px}
td.act-cell{white-space:nowrap}
.tag{display:inline-block;padding:2px 6px;border:1px solid #3b434d;background:#21262d;font-size:11px;white-space:nowrap}
.tag-Operational{border-color:#2ea043;color:#7ee787}
.tag-Needs{border-color:#da3633;color:#ffa198}
.tag-In{border-color:#d29922;color:#f2cc60}
.tag-Retired{border-color:#484f58;color:#8b949e}
</style>
</head>
<body>
<div class="wrap">
<div class="top">
<div>
<h1>[EQUIPMENT / HARDWARE LOG]</h1>
<div class="sub">bench gear, test rigs &amp; current status</div>
</div>
<a class="btn btn-add" href="create.php">+ add gear</a>
</div>
<form method="GET" class="flt">
<input type="text" name="q" placeholder="find tag, gear, specs, bench..." value="<?=e($search)?>">
<select name="status">
<option value="">all status</option>
<?php foreach($allowedStatuses as $st):?><option value="<?=e($st)?>"<?=$statusFilter===$st?' selected':''?>><?=e($st)?></option><?php endforeach;?>
</select>
<button class="btn" type="submit">run filter</button>
<a class="btn" href="index.php">clear</a>
</form>
<table>
<thead><tr><th>tag</th><th>equipment</th><th>category</th><th>specs / model</th><th>status</th><th>location</th><th>act</th></tr></thead>
<tbody>
<?php if(!$items):?>
<tr><td colspan="7" style="text-align:center;padding:18px;color:#8b949e">nothin here yet</td></tr>
<?php else:foreach($items as $r):$sc=explode(' ',$r['status'])[0];?>
<tr>
<td><b><?=e($r['asset_tag'])?></b></td>
<td><?=e($r['equipment_name'])?></td>
<td><?=e($r['category'])?></td>
<td><?=e($r['specs_or_model'])?></td>
<td><span class="tag tag-<?=e($sc)?>"><?=e($r['status'])?></span></td>
<td><?=e($r['location'])?></td>
<td class="act-cell">
<a class="btn btn-sm" href="view.php?id=<?=(int)$r['id']?>">view</a>
<a class="btn btn-sm" href="edit.php?id=<?=(int)$r['id']?>">edit</a>
<a class="btn btn-del" href="delete.php?id=<?=(int)$r['id']?>" onclick="return confirm('yeet this gear?')">del</a>
</td>
</tr>
<?php endforeach;endif;?>
</tbody>
</table>
</div>
</body>
</html>
