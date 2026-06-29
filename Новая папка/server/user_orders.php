<?php
require 'config.php';

if (!isset($_SESSION['user_authenticated'])) {
    header('Location: user_login.php');
    exit;
}

$orders = $pdo->prepare("
    SELECT o.*, (SELECT COUNT(*) FROM order_items WHERE order_id = o.order_id) as items_count
    FROM orders o WHERE o.user_id = ? ORDER BY o.order_date DESC
");
$orders->execute([$_SESSION['user_id']]);
$orders = $orders->fetchAll();

$status_names = [
    'pending' => '⏳ Ожидание',
    'processing' => '🔄 В обработке',
    'completed' => '✅ Выполнен',
    'cancelled' => '❌ Отменён'
];

$title = '📋 Мои заказы';
include 'header.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>📋 Мои заказы</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .order-card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; border: 1px solid #e0e0e0; }
        .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #e0e0e0; }
        .status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .btn-edit { background: #ffc107; color: #333; padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-block; }
        .btn-small { padding: 4px 8px; font-size: 12px; }
        body.dark-theme .order-card { background: #2a2a3e; border-color: #3a3a5e; color: #eee; }
        body.dark-theme .order-header { border-bottom-color: #3a3a5e; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-history"></i> Мои заказы</h1>
        
        <?php if (empty($orders)): ?>
            <div class="alert alert-warning">У вас пока нет заказов. <a href="user_index.php">Перейти к каталогу</a></div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div><strong>Заказ #<?= $order['order_id'] ?></strong> от <?= date('d.m.Y H:i', strtotime($order['order_date'])) ?></div>
                    <span class="status status-<?= $order['status'] ?>"><?= $status_names[$order['status']] ?></span>
                </div>
                <div><strong>Адрес:</strong> <?= htmlspecialchars($order['delivery_address']) ?></div>
                <div style="margin-top:15px; display:flex; justify-content:space-between; align-items:center;">
                    <div><strong>Товаров:</strong> <?= $order['items_count'] ?></div>
                    <div><strong>Сумма:</strong> <span style="color:#ff6b6b;"><?= number_format($order['total_amount'], 2) ?> ₽</span></div>
                    <a href="user_order_details.php?id=<?= $order['order_id'] ?>" class="btn btn-edit btn-small">Детали</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php include 'game_modal.php'; ?>
</body>
</html>