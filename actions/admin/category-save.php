<?php
/**
 * MarketNest — Admin Action: Add or Rename a Category
 * POST name (and id when renaming). Renaming also updates products.category,
 * because products store the category name.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/categories.php');
    exit;
}

$id   = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');

if ($name === '' || mb_strlen($name) > 50) {
    header('Location: /marketnest/admin/categories.php?error=Category+name+must+be+1-50+characters');
    exit;
}

$pdo = db();

// No duplicate names (ignoring the category being renamed)
$dup = $pdo->prepare('SELECT COUNT(*) FROM category WHERE CategoryType = ? AND CategoryID <> ?');
$dup->execute([$name, $id]);
if ($dup->fetchColumn() > 0) {
    header('Location: /marketnest/admin/categories.php?error=That+category+already+exists');
    exit;
}

if ($id > 0) {
    $old = $pdo->prepare('SELECT CategoryType FROM category WHERE CategoryID = ?');
    $old->execute([$id]);
    $oldName = $old->fetchColumn();
    if ($oldName === false) {
        header('Location: /marketnest/admin/categories.php?error=Category+not+found');
        exit;
    }

    $pdo->beginTransaction();
    $pdo->prepare('UPDATE category SET CategoryType = ? WHERE CategoryID = ?')->execute([$name, $id]);
    $pdo->prepare('UPDATE products SET category = ? WHERE category = ?')->execute([$name, $oldName]);
    $pdo->commit();

    header('Location: /marketnest/admin/categories.php?success=Category+renamed');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO category (CategoryType, CreatedBy) VALUES (?, ?)');
$stmt->execute([$name, $_SESSION['admin_username'] ?? 'admin']);

header('Location: /marketnest/admin/categories.php?success=Category+added');
exit;
