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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Equipment List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f4f6f9; color: #222; }
        .container { max-width: 1050px; margin: auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .topbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 8px 14px; background: #0d6efd; color: #fff; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; font-size: 14px; }
        .btn-view { background: #198754; padding: 5px 10px; font-size: 13px; }
        .btn-edit { background: #ffc107; color: #111; padding: 5px 10px; font-size: 13px; }
        .btn-del { background: #dc3545; padding: 5px 10px; font-size: 13px; }
        .filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        input[type="text"], select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #f8fafc; font-weight: bold; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .Operational { background: #d1e7dd; color: #0f5132; }
        .Needs\ Repair { background: #f8d7da; color: #842029; }
        .In\ Maintenance { background: #fff3cd; color: #664d03; }
        .Retired { background: #e2e3e5; color: #41464b; }
        .actions a { margin-right: 4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h1 style="margin:0;">Equipment Records</h1>
            <small>List of hardware and their current status</small>
        </div>
        <a href="create.php" class="btn">+ Add New</a>
    </div>

    <form method="GET" class="filters">
        <input type="text" name="q" placeholder="Search tag, name, specs, location..." value="<?= e($search) ?>">
        <select name="status">
            <option value="">All</option>
            <?php foreach ($allowedStatuses as $st): ?>
                <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Search</button>
        <a href="index.php" class="btn" style="background:#6c757d;">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Asset Tag</th>
                <th>Equipment</th>
                <th>Category</th>
                <th>Specs / Model</th>
                <th>Status</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($items) === 0): ?>
            <tr><td colspan="7" style="text-align:center; padding:20px;">No records found.</td></tr>
        <?php else: ?>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><strong><?= e($row['asset_tag']) ?></strong></td>
                    <td><?= e($row['equipment_name']) ?></td>
                    <td><?= e($row['category']) ?></td>
                    <td><?= e($row['specs_or_model']) ?></td>
                    <td><span class="badge <?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                    <td><?= e($row['location']) ?></td>
                    <td class="actions">
                        <a href="view.php?id=<?= (int)$row['id'] ?>" class="btn btn-view">View</a>
                        <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-del" onclick="return confirm('Delete this equipment record?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>