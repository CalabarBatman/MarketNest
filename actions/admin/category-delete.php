<?php
/**
 * MarketNest — Admin Action: Delete a Category
 * Only allowed when no products use the category.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/categories.php');
    exit;
}

$id  = (int)($_POST['id'] ?? 0);
$pdo = db();

$row = $pdo->prepare('SELECT CategoryType FROM category WHERE CategoryID = ?');
$row->execute([$id]);
$name = $row->fetchColumn();
if ($name === false) {
    header('Location: /marketnest/admin/categories.php?error=Category+not+found');
    exit;
}

$used = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category = ?');
$used->execute([$name]);
if ($used->fetchColumn() > 0) {
    header('Location: /marketnest/admin/categories.php?error=' . urlencode('That category still has products. Move or delete them first.'));
    exit;
}

$pdo->prepare('DELETE FROM category WHERE CategoryID = ?')->execute([$id]);

header('Location: /marketnest/admin/categories.php?success=Category+deleted');
exit;
