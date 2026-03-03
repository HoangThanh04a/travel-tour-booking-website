<?php 
$page_title = 'Dashboard';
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

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tổng số Users</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($stats['total_users'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #1e3a8a 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-users" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/admin/users" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem tất cả <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Users (Admin)</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($stats['users_by_role']['admin'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-shield" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/admin/users?role=admin" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem chi tiết <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Guide</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($stats['users_by_role']['guide'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-tie" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/admin/users?role=guide" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem chi tiết <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tài khoản khóa</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($stats['users_by_status']['inactive'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-lock" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/admin/users?status=inactive" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem chi tiết <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Users mới (tháng này)</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($stats['new_users_this_month'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-plus" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/admin/users" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
            Xem tất cả <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    
    <!-- Blockchain Stats Card -->
    <?php if (isset($blockchain_stats)): ?>
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); color: white;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem; margin-bottom: 0.5rem;">Blockchain Transactions</p>
                <h3 style="font-size: 2rem; font-weight: 700; color: white;"><?php echo number_format($blockchain_stats['total_transactions'] ?? 0); ?></h3>
            </div>
            <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                <i class="fab fa-ethereum" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
        <div style="display: flex; gap: 1rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.2);">
            <div style="flex: 1;">
                <p style="color: rgba(255,255,255,0.8); font-size: 0.75rem; margin-bottom: 0.25rem;">Tổng giá trị</p>
                <p style="font-weight: 700; font-size: 1.125rem;"><?php echo number_format($blockchain_stats['total_amount'] ?? 0); ?>đ</p>
            </div>
            <div style="flex: 1;">
                <p style="color: rgba(255,255,255,0.8); font-size: 0.75rem; margin-bottom: 0.25rem;">Đã xác nhận</p>
                <p style="font-weight: 700; font-size: 1.125rem;"><?php echo number_format($blockchain_stats['status_counts']['confirmed'] ?? 0); ?></p>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/admin/blockchainTransactions" style="display: block; margin-top: 1rem; color: white; text-decoration: none; font-size: 0.875rem; font-weight: 600; text-align: center; padding: 0.5rem; background: rgba(255,255,255,0.2); border-radius: 8px; transition: all 0.3s;"
           onmouseover="this.style.background='rgba(255,255,255,0.3)';"
           onmouseout="this.style.background='rgba(255,255,255,0.2)';">
            Xem tất cả transactions <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #1e293b;">
        <i class="fas fa-bolt" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thao tác nhanh
    </h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="<?php echo SITE_URL; ?>/admin/createUser" style="background: #3b82f6; color: white; padding: 1rem; border-radius: 12px; text-decoration: none; text-align: center; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
            <i class="fas fa-user-plus" style="font-size: 2rem;"></i>
            <span>Tạo tài khoản mới</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/admin/users" style="background: #10b981; color: white; padding: 1rem; border-radius: 12px; text-decoration: none; text-align: center; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
            <i class="fas fa-users-cog" style="font-size: 2rem;"></i>
            <span>Quản lý Users</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/admin/roleUpgrades" style="background: #f59e0b; color: white; padding: 1rem; border-radius: 12px; text-decoration: none; text-align: center; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; position: relative;">
            <i class="fas fa-user-tag" style="font-size: 2rem;"></i>
            <span>Nâng cấp role</span>
            <?php 
            require_once APP_PATH . 'models/RoleUpgradeModel.php';
            $roleUpgradeModel = new RoleUpgradeModel();
            $pendingCount = $roleUpgradeModel->countPendingRequests();
            if ($pendingCount > 0): 
            ?>
                <span style="position: absolute; top: 0.5rem; right: 0.5rem; background: #dc2626; color: white; padding: 0.25rem 0.5rem; border-radius: 50%; font-size: 0.75rem; font-weight: 700; min-width: 1.5rem; height: 1.5rem; display: flex; align-items: center; justify-content: center;">
                    <?php echo $pendingCount; ?>
                </span>
            <?php endif; ?>
        </a>
    
    
    </div>
</div>

<!-- Recent Users -->
<div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">
            <i class="fas fa-clock" style="color: #3b82f6; margin-right: 0.5rem;"></i> Users gần đây
        </h2>
        <a href="<?php echo SITE_URL; ?>/admin/users" style="color: #3b82f6; text-decoration: none; font-weight: 600;">
            Xem tất cả <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <?php 
    $recentUsers = array_slice($stats['users'] ?? [], 0, 5);
    if (!empty($recentUsers)): ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Tên</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Email</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Role</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Trạng thái</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentUsers as $user): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 1rem;"><?php echo htmlspecialchars($user->name); ?></td>
                        <td style="padding: 1rem;"><?php echo htmlspecialchars($user->email); ?></td>
                        <td style="padding: 1rem;">
                            <span style="background: <?php echo $user->role === 'admin' ? '#dc2626' : ($user->role === 'guide' ? '#10b981' : '#3b82f6'); ?>; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <?php echo strtoupper($user->role); ?>
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="background: <?php echo $user->status === 'active' ? '#10b981' : '#f59e0b'; ?>; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                <?php echo ucfirst($user->status); ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; color: #64748b;">
                            <?php echo date('d/m/Y', strtotime($user->created_at)); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="text-align: center; color: #64748b; padding: 2rem;">Chưa có user nào</p>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

