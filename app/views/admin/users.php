<?php 
$page_title = 'Quản lý Users';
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

<!-- Header Actions -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fas fa-users" style="color: #3b82f6; margin-right: 0.5rem;"></i> Quản lý Users
        </h2>
        <p style="color: #64748b;">Tổng cộng: <strong><?php echo number_format($total_users); ?></strong> users</p>
    </div>
    <div style="display: flex; gap: 1rem; align-items: center;">
        <a href="<?php echo SITE_URL; ?>/admin/exportUsers?role=<?php echo htmlspecialchars($role_filter ?? ''); ?>&status=<?php echo htmlspecialchars($status_filter ?? ''); ?>" 
           style="background: #059669; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-file-excel"></i> Xuất Excel
        </a>
        <a href="<?php echo SITE_URL; ?>/admin/createUser" style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-user-plus"></i> Tạo tài khoản mới
        </a>
    </div>
</div>

<!-- Filters -->
<div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/admin/users" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Lọc theo Role:</label>
            <select name="role" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="guide" <?php echo $role_filter === 'guide' ? 'selected' : ''; ?>>Guide</option>
                <option value="hotel_owner" <?php echo $role_filter === 'hotel_owner' ? 'selected' : ''; ?>>Hotel Owner</option>
                <option value="user" <?php echo $role_filter === 'user' ? 'selected' : ''; ?>>User</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">Lọc theo Status:</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                <option value="">Tất cả</option>
                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="<?php echo SITE_URL; ?>/admin/users" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<!-- Users Table -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <?php if (!empty($users)): ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">ID</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Email</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Số điện thoại</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Role</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày tạo</th>
                    <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.3s;">
                    <td style="padding: 1rem; color: #64748b;">#<?php echo $user->id; ?></td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #1e3a8a 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                <?php echo strtoupper(substr($user->name, 0, 1)); ?>
                            </div>
                            <span style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($user->name); ?></span>
                        </div>
                    </td>
                    <td style="padding: 1rem; color: #1e293b;"><?php echo htmlspecialchars($user->email); ?></td>
                    <td style="padding: 1rem; color: #64748b;"><?php echo htmlspecialchars($user->phone ?? 'N/A'); ?></td>
                    <td style="padding: 1rem;">
                        <form method="POST" action="<?php echo SITE_URL; ?>/admin/updateRole/<?php echo $user->id; ?>" style="display: inline-block;">
                            <select name="role" onchange="this.form.submit()" style="padding: 0.5rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; font-weight: 600; background: <?php echo $user->role === 'admin' ? '#fee2e2' : ($user->role === 'guide' ? '#d1fae5' : ($user->role === 'hotel_owner' ? '#e0f2fe' : '#dbeafe')); ?>; color: <?php echo $user->role === 'admin' ? '#dc2626' : ($user->role === 'guide' ? '#059669' : ($user->role === 'hotel_owner' ? '#0369a1' : '#3b82f6')); ?>;" <?php echo $user->id == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                <option value="user" <?php echo $user->role === 'user' ? 'selected' : ''; ?>>User</option>
                                <option value="guide" <?php echo $user->role === 'guide' ? 'selected' : ''; ?>>Guide</option>
                                <option value="hotel_owner" <?php echo $user->role === 'hotel_owner' ? 'selected' : ''; ?>>Hotel Owner</option>
                                <option value="admin" <?php echo $user->role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </form>
                    </td>
                    <td style="padding: 1rem;">
                        <form method="POST" action="<?php echo SITE_URL; ?>/admin/toggleStatus/<?php echo $user->id; ?>" style="display: inline-block;">
                            <button type="submit" style="background: <?php echo $user->status === 'active' ? '#10b981' : '#f59e0b'; ?>; color: white; padding: 0.5rem 1rem; border: none; border-radius: 20px; font-size: 0.875rem; font-weight: 600; cursor: pointer;" <?php echo $user->id == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                <i class="fas fa-<?php echo $user->status === 'active' ? 'unlock' : 'lock'; ?>"></i>
                                <?php echo ucfirst($user->status); ?>
                            </button>
                        </form>
                    </td>
                    <td style="padding: 1rem; color: #64748b;">
                        <?php echo date('d/m/Y H:i', strtotime($user->created_at)); ?>
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="<?php echo SITE_URL; ?>/admin/viewUser/<?php echo $user->id; ?>" style="background: #3b82f6; color: white; padding: 0.5rem; border-radius: 8px; text-decoration: none; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if ($user->id != $_SESSION['user_id']): ?>
                            <button type="button" onclick="openChatWithUser(<?php echo $user->id; ?>, '<?php echo htmlspecialchars($user->name, ENT_QUOTES); ?>')" style="background: #10b981; color: white; padding: 0.5rem; border: none; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer;" title="Nhắn tin">
                                <i class="fas fa-comments"></i>
                            </button>
                            <form method="POST" action="<?php echo SITE_URL; ?>/admin/deleteUser/<?php echo $user->id; ?>" style="display: inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa user này? Hành động này không thể hoàn tác!');">
                                <button type="submit" style="background: #dc2626; color: white; padding: 0.5rem; border: none; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer;" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; margin-top: 2rem; flex-wrap: wrap;">
            <?php if ($current_page > 1): ?>
                <a href="<?php echo SITE_URL; ?>/admin/users?page=<?php echo $current_page - 1; ?>&role=<?php echo $role_filter; ?>&status=<?php echo $status_filter; ?>" style="background: white; color: #3b82f6; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-chevron-left"></i> Trước
                </a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                <a href="<?php echo SITE_URL; ?>/admin/users?page=<?php echo $i; ?>&role=<?php echo $role_filter; ?>&status=<?php echo $status_filter; ?>" style="background: <?php echo $i == $current_page ? '#3b82f6' : 'white'; ?>; color: <?php echo $i == $current_page ? 'white' : '#3b82f6'; ?>; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="<?php echo SITE_URL; ?>/admin/users?page=<?php echo $current_page + 1; ?>&role=<?php echo $role_filter; ?>&status=<?php echo $status_filter; ?>" style="background: white; color: #3b82f6; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Sau <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 4rem 2rem;">
            <i class="fas fa-users" style="font-size: 4rem; color: #e2e8f0; margin-bottom: 1rem;"></i>
            <h3 style="color: #64748b; margin-bottom: 0.5rem;">Không tìm thấy user nào</h3>
            <p style="color: #94a3b8;">Hãy thử thay đổi bộ lọc hoặc <a href="<?php echo SITE_URL; ?>/admin/createUser" style="color: #3b82f6; text-decoration: none; font-weight: 600;">tạo user mới</a></p>
        </div>
    <?php endif; ?>
</div>

<script>
// Hàm mở khung chat với user cụ thể
function openChatWithUser(userId, userName) {
    const messengerWidget = document.getElementById('messenger-widget');
    if (!messengerWidget) {
        alert('Messenger widget không khả dụng. Vui lòng tải lại trang.');
        return;
    }
    
    // Set currentChatUserId để messenger widget biết đang chat với ai
    // Sử dụng window để có thể truy cập từ messenger widget code
    window.currentChatUserId = userId;
    window.isAdminChatting = true;
    
    // Cập nhật header với tên user
    const messengerHeaderInfo = messengerWidget.querySelector('.messenger-header-info');
    if (messengerHeaderInfo) {
        const titleElement = messengerHeaderInfo.querySelector('h4');
        if (titleElement) {
            titleElement.textContent = 'Chat với ' + userName;
        }
    }
    
    // Mở messenger widget
    messengerWidget.classList.add('active');
    
    // Focus vào input
    const messengerInput = document.getElementById('messenger-input');
    if (messengerInput) {
        setTimeout(() => messengerInput.focus(), 100);
    }
    
    // Dispatch custom event để messenger widget code xử lý
    const event = new CustomEvent('messenger-open-with-user', { 
        detail: { 
            userId: userId,
            userName: userName
        } 
    });
    window.dispatchEvent(event);
    
    // Nếu có function toggleMessengerWidget, gọi nó
    if (typeof window.toggleMessengerWidget === 'function') {
        window.toggleMessengerWidget(true);
    }
}
</script>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

