<?php 
$page_title = 'Quản lý yêu cầu nâng cấp role';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success" style="background: #d1fae5; color: #059669; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #059669;">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-user-tag" style="color: #3b82f6; margin-right: 0.5rem;"></i> Quản lý yêu cầu nâng cấp role
        </h2>
        <p style="color: #64748b;">
            Tổng cộng: <strong><?php echo count($requests); ?></strong> yêu cầu
            <?php if ($pendingCount > 0): ?>
                | <span style="color: #f59e0b; font-weight: 600;"><?php echo $pendingCount; ?> đang chờ duyệt</span>
            <?php endif; ?>
        </p>
    </div>
</div>

<!-- Filters -->
<div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/admin/roleUpgrades" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Lọc theo trạng thái:</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Đang chờ duyệt</option>
                <option value="approved" <?php echo $statusFilter === 'approved' ? 'selected' : ''; ?>>Đã duyệt</option>
                <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Đã từ chối</option>
            </select>
        </div>
        <button type="submit" style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="<?php echo SITE_URL; ?>/admin/roleUpgrades" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<!-- Requests Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($requests)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 1000px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">User</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Role hiện tại</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Role yêu cầu</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Lý do</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày gửi</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 1rem; color: #64748b;">#<?php echo $request->id; ?></td>
                    <td style="padding: 1rem;">
                        <div>
                            <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($request->user_name); ?></div>
                            <div style="font-size: 0.875rem; color: #64748b;"><?php echo htmlspecialchars($request->user_email); ?></div>
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <span style="background: #dbeafe; color: #3b82f6; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                            <?php echo strtoupper($request->previous_role); ?>
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <span style="background: <?php echo $request->requested_role === 'guide' ? '#d1fae5' : '#e0f2fe'; ?>; color: <?php echo $request->requested_role === 'guide' ? '#059669' : '#0369a1'; ?>; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                            <?php echo $request->requested_role === 'guide' ? 'GUIDE' : 'HOTEL OWNER'; ?>
                        </span>
                    </td>
                    <td style="padding: 1rem; color: #64748b; max-width: 200px;">
                        <?php echo $request->reason ? htmlspecialchars(mb_substr($request->reason, 0, 50)) . '...' : 'Không có'; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <?php if ($request->status === 'pending'): ?>
                            <span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-clock"></i> Đang chờ
                            </span>
                        <?php elseif ($request->status === 'approved'): ?>
                            <span style="background: #d1fae5; color: #059669; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-check"></i> Đã duyệt
                            </span>
                        <?php else: ?>
                            <span style="background: #fee2e2; color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                                <i class="fas fa-times"></i> Đã từ chối
                            </span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem; color: #64748b; font-size: 0.875rem;">
                        <?php echo date('d/m/Y H:i', strtotime($request->created_at)); ?>
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <?php if ($request->status === 'pending'): ?>
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <button onclick="openApproveModal(<?php echo $request->id; ?>)" style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; font-size: 0.875rem; font-weight: 600; cursor: pointer;">
                                    <i class="fas fa-check"></i> Duyệt
                                </button>
                                <button onclick="openRejectModal(<?php echo $request->id; ?>)" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; font-size: 0.875rem; font-weight: 600; cursor: pointer;">
                                    <i class="fas fa-times"></i> Từ chối
                                </button>
                            </div>
                        <?php else: ?>
                            <?php if ($request->admin_name): ?>
                                <div style="font-size: 0.875rem; color: #64748b;">
                                    Duyệt bởi: <?php echo htmlspecialchars($request->admin_name); ?>
                                </div>
                                <?php if ($request->admin_note): ?>
                                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem;">
                                        <?php echo htmlspecialchars($request->admin_note); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 4rem 2rem;">
            <i class="fas fa-inbox" style="font-size: 4rem; color: #e2e8f0; margin-bottom: 1rem;"></i>
            <h3 style="color: #64748b; margin-bottom: 0.5rem;">Không có yêu cầu nào</h3>
            <p style="color: #94a3b8;">Hiện tại chưa có yêu cầu nâng cấp role nào.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Approve Modal -->
<div id="approveModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 15px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 1.5rem; color: #1e293b; margin-bottom: 1.5rem; font-weight: 700;">
            <i class="fas fa-check-circle" style="color: #10b981; margin-right: 0.5rem;"></i> Duyệt yêu cầu
        </h3>
        <form method="POST" id="approveForm">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Ghi chú (tùy chọn):</label>
                <textarea name="admin_note" rows="3" placeholder="Nhập ghi chú nếu có..." style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" style="flex: 1; background: #10b981; color: white; padding: 0.75rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-check"></i> Xác nhận duyệt
                </button>
                <button type="button" onclick="closeApproveModal()" style="flex: 1; background: #64748b; color: white; padding: 0.75rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Hủy
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 15px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 1.5rem; color: #1e293b; margin-bottom: 1.5rem; font-weight: 700;">
            <i class="fas fa-times-circle" style="color: #dc2626; margin-right: 0.5rem;"></i> Từ chối yêu cầu
        </h3>
        <form method="POST" id="rejectForm">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Lý do từ chối (tùy chọn):</label>
                <textarea name="admin_note" rows="3" placeholder="Nhập lý do từ chối..." style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" style="flex: 1; background: #dc2626; color: white; padding: 0.75rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-times"></i> Xác nhận từ chối
                </button>
                <button type="button" onclick="closeRejectModal()" style="flex: 1; background: #64748b; color: white; padding: 0.75rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Hủy
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openApproveModal(requestId) {
    document.getElementById('approveForm').action = '<?php echo SITE_URL; ?>/admin/approveRoleUpgrade/' + requestId;
    document.getElementById('approveModal').style.display = 'flex';
}

function closeApproveModal() {
    document.getElementById('approveModal').style.display = 'none';
}

function openRejectModal(requestId) {
    document.getElementById('rejectForm').action = '<?php echo SITE_URL; ?>/admin/rejectRoleUpgrade/' + requestId;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

// Đóng modal khi click bên ngoài
document.getElementById('approveModal').addEventListener('click', function(e) {
    if (e.target === this) closeApproveModal();
});

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});
</script>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

