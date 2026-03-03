<?php 
$page_title = 'Chi tiết User';
require_once APP_PATH . 'views/layouts/admin_header.php'; 
?>

<div style="max-width: 1000px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <a href="<?php echo SITE_URL; ?>/admin/users" style="color: #3b82f6; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
        <h2 style="font-size: 1.75rem; font-weight: 700; color: #1e293b;">
            <i class="fas fa-user" style="color: #3b82f6; margin-right: 0.5rem;"></i> Chi tiết User
        </h2>
    </div>

    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem;">
        <!-- User Info Card -->
        <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); height: fit-content;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #3b82f6 0%, #1e3a8a 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: bold; margin: 0 auto 1rem;">
                    <?php echo strtoupper(substr($user->name, 0, 1)); ?>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($user->name); ?>
                </h3>
                <span style="background: <?php echo $user->role === 'admin' ? '#dc2626' : ($user->role === 'guide' ? '#10b981' : ($user->role === 'hotel_owner' ? '#0ea5e9' : '#3b82f6')); ?>; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">
                    <?php echo strtoupper(str_replace('_', ' ', $user->role)); ?>
                </span>
            </div>

            <div style="border-top: 1px solid #e2e8f0; padding-top: 1.5rem;">
                <div style="margin-bottom: 1rem;">
                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Email</p>
                    <p style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($user->email); ?></p>
                </div>
                <?php if ($user->phone): ?>
                <div style="margin-bottom: 1rem;">
                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Số điện thoại</p>
                    <p style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($user->phone); ?></p>
                </div>
                <?php endif; ?>
                <?php if ($user->address): ?>
                <div style="margin-bottom: 1rem;">
                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Địa chỉ</p>
                    <p style="color: #1e293b; font-weight: 600;"><?php echo htmlspecialchars($user->address); ?></p>
                </div>
                <?php endif; ?>
                <div style="margin-bottom: 1rem;">
                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Trạng thái</p>
                    <span style="background: <?php echo $user->status === 'active' ? '#10b981' : '#f59e0b'; ?>; color: white; padding: 0.375rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">
                        <?php echo ucfirst($user->status); ?>
                    </span>
                </div>
                <div>
                    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Ngày tạo</p>
                    <p style="color: #1e293b; font-weight: 600;"><?php echo date('d/m/Y H:i', strtotime($user->created_at)); ?></p>
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;">
                <i class="fas fa-cog" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thao tác
            </h3>

            <?php if ($user->id != $_SESSION['user_id']): ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <!-- Change Role -->
                <div style="border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px;">
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-user-tag" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thay đổi Role
                    </label>
                    <form method="POST" action="<?php echo SITE_URL; ?>/admin/updateRole/<?php echo $user->id; ?>" style="display: flex; gap: 1rem; align-items: end;">
                        <select name="role" style="flex: 1; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            <option value="user" <?php echo $user->role === 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="guide" <?php echo $user->role === 'guide' ? 'selected' : ''; ?>>Guide</option>
                            <option value="hotel_owner" <?php echo $user->role === 'hotel_owner' ? 'selected' : ''; ?>>Hotel Owner</option>
                            <option value="admin" <?php echo $user->role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                        <button type="submit" style="background: #3b82f6; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                    </form>
                </div>

                <!-- Toggle Status -->
                <div style="border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px;">
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1e293b;">
                        <i class="fas fa-toggle-on" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thay đổi Trạng thái
                    </label>
                    <form method="POST" action="<?php echo SITE_URL; ?>/admin/toggleStatus/<?php echo $user->id; ?>">
                        <button type="submit" style="background: <?php echo $user->status === 'active' ? '#f59e0b' : '#10b981'; ?>; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%;">
                            <i class="fas fa-<?php echo $user->status === 'active' ? 'lock' : 'unlock'; ?>"></i>
                            <?php echo $user->status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'; ?>
                        </button>
                    </form>
                </div>

                <!-- Delete User -->
                <div style="border: 1px solid #fee2e2; padding: 1.5rem; border-radius: 12px; background: #fef2f2;">
                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #dc2626;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i> Xóa tài khoản
                    </label>
                    <p style="color: #991b1b; font-size: 0.875rem; margin-bottom: 1rem;">Hành động này không thể hoàn tác. Tất cả dữ liệu của user sẽ bị xóa vĩnh viễn.</p>
                    <form method="POST" action="<?php echo SITE_URL; ?>/admin/deleteUser/<?php echo $user->id; ?>" onsubmit="return confirm('Bạn có chắc chắn muốn xóa user này? Hành động này không thể hoàn tác!');">
                        <button type="submit" style="background: #dc2626; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%;">
                            <i class="fas fa-trash"></i> Xóa tài khoản
                        </button>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <div style="background: #fef2f2; border: 1px solid #fee2e2; padding: 1.5rem; border-radius: 12px;">
                <p style="color: #991b1b; margin-bottom: 0;">
                    <i class="fas fa-info-circle"></i> Bạn không thể thay đổi thông tin của chính mình tại đây.
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

