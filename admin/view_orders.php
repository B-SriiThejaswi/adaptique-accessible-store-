<?php
require_once 'layout.php';

$sql = "SELECT o.*, u.name AS user_name, u.email
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC";
$orders = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

admin_header('Orders');
?>
<h2 class="mb-3">Orders</h2>

<div class="card admin-card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Total (₹)</th>
                <th>Status</th>
                <th>Measurements</th>
                <th>Placed At</th>
                <th>Change Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= $o['id'] ?></td>
                    <td>
                        <?= htmlspecialchars($o['user_name']) ?><br>
                        <small class="text-muted"><?= htmlspecialchars($o['email']) ?></small>
                    </td>
                    <td><?= number_format($o['total'], 2) ?></td>
                    <td>
                        <span class="badge-status <?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span>
                    </td>
                    <td>
                        <?php if ($o['measurements']): ?>
                            <button class="btn btn-sm btn-outline-info"
                                    onclick="showMeasurements(<?= $o['id'] ?>)">View</button>
                            <div id="m-<?= $o['id'] ?>" class="d-none">
                                <strong>Measurements:</strong><br>
                                <?= nl2br(htmlspecialchars($o['measurements'])) ?><br><br>
                                <?php if ($o['special_instructions']): ?>
                                    <strong>Special Instructions:</strong><br>
                                    <?= nl2br(htmlspecialchars($o['special_instructions'])) ?>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= $o['created_at'] ?></td>
                    <td>
                        <form method="post" action="update_status.php" class="d-flex gap-1">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option value="pending"   <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                                <option value="shipped"   <?= $o['status']=='shipped'?'selected':'' ?>>Shipped</option>
                                <option value="delivered" <?= $o['status']=='delivered'?'selected':'' ?>>Delivered</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for measurements -->
<div class="modal fade" id="measureModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Measurements</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="measureBody"></div>
        </div>
    </div>
</div>

<?php admin_footer(); ?>
