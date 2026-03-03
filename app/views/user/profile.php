<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Profile Section -->
<section class="page-banner-area pt-50 pb-35 rel z-1 bgs-cover" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
    <div class="container">
        <div class="banner-inner text-white text-center">
            <h2 class="page-title mb-10">Thông tin tài khoản</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-20">
                    <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Trang chủ</a></li>
                    <li class="breadcrumb-item active text-white">Tài khoản</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<section class="section" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            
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
            
            <!-- Profile Header -->
            <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <div style="display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;">
                    <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: bold; flex-shrink: 0;">
                        <?php echo strtoupper(substr($user->name, 0, 1)); ?>
                    </div>
                    <div style="flex: 1;">
                        <h1 style="font-size: 2rem; color: #1e293b; margin-bottom: 0.5rem; font-weight: 700;">
                            <?php echo htmlspecialchars($user->name); ?>
                        </h1>
                        <p style="color: #64748b; margin-bottom: 0.5rem; font-size: 1.1rem;">
                            <i class="fas fa-envelope" style="color: #3b82f6; margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($user->email); ?>
                        </p>
                        <?php if ($user->phone): ?>
                        <p style="color: #64748b; margin-bottom: 0.5rem; font-size: 1.1rem;">
                            <i class="fas fa-phone" style="color: #3b82f6; margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($user->phone); ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($user->address): ?>
                        <p style="color: #64748b; margin-bottom: 0.5rem; font-size: 1.1rem;">
                            <i class="fas fa-map-marker-alt" style="color: #3b82f6; margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($user->address); ?>
                        </p>
                        <?php endif; ?>
                        <div style="margin-top: 1rem;">
                            <span style="background: <?php echo $user->role === 'admin' ? '#dc2626' : '#3b82f6'; ?>; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; display: inline-block;">
                                <?php echo $user->role === 'admin' ? 'ADMIN' : 'USER'; ?>
                            </span>
                            <span style="background: #10b981; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600; margin-left: 0.5rem; display: inline-block;">
                                <?php echo ucfirst($user->status ?? 'active'); ?>
                            </span>
                        </div>
                    </div>
                    <div style="flex-shrink: 0; display: flex; flex-direction: column; gap: 0.75rem;">
                        <a href="<?php echo SITE_URL; ?>/user/changePassword" class="btn btn-primary" style="padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: inline-block; background: #3b82f6; color: white; font-weight: 600; transition: all 0.3s;">
                            <i class="fas fa-key"></i> Đổi mật khẩu
                        </a>
                        <?php if ($user->role === 'user'): ?>
                            <?php if (isset($pendingRequest) && $pendingRequest): ?>
                                <div style="padding: 0.75rem 1.5rem; border-radius: 8px; background: #fef3c7; color: #92400e; border: 1px solid #fbbf24; font-weight: 500; text-align: center;">
                                    <i class="fas fa-clock"></i> Đang chờ duyệt: <?php echo $pendingRequest->requested_role === 'guide' ? 'Guide' : 'Hotel Owner'; ?>
                                </div>
                            <?php else: ?>
                                <button type="button" onclick="openRoleUpgradeModal()" class="btn btn-success" style="padding: 0.75rem 1.5rem; border-radius: 8px; border: none; background: #10b981; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                                    <i class="fas fa-arrow-up"></i> Xin nâng cấp role
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                
                <!-- Edit Profile Form -->
                <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                    <h2 style="font-size: 1.75rem; color: #1e293b; margin-bottom: 1.5rem; font-weight: 700;">
                        <i class="fas fa-edit" style="color: #3b82f6; margin-right: 0.5rem;"></i> Chỉnh sửa thông tin
                    </h2>
                    
                    <form method="POST" action="<?php echo SITE_URL; ?>/user/profile">
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-user" style="color: #3b82f6; margin-right: 0.5rem;"></i> Họ và tên
                            </label>
                            <input type="text" id="name" name="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($user->name); ?>" required
                                   style="padding: 0.875rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem; width: 100%; transition: border-color 0.3s;">
                        </div>

                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-phone" style="color: #3b82f6; margin-right: 0.5rem;"></i> Số điện thoại
                            </label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($user->phone ?? ''); ?>"
                                   style="padding: 0.875rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem; width: 100%; transition: border-color 0.3s;">
                        </div>

                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-map-marker-alt" style="color: #3b82f6; margin-right: 0.5rem;"></i> Địa chỉ
                            </label>
                            <textarea id="address" name="address" class="form-control" rows="3"
                                      style="padding: 0.875rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem; resize: vertical; width: 100%; transition: border-color 0.3s;"><?php echo htmlspecialchars($user->address ?? ''); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; border-radius: 8px; background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer; transition: background 0.3s;">
                            <i class="fas fa-save"></i> Cập nhật thông tin
                        </button>
                    </form>
                </div>

                <!-- Account Stats -->
                <div style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h2 style="font-size: 1.75rem; color: #1e293b; margin-bottom: 1.5rem; font-weight: 700;">
                        <i class="fas fa-chart-bar" style="color: #3b82f6; margin-right: 0.5rem;"></i> Thống kê tài khoản
                    </h2>
                    
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8f9fa; border-radius: 10px; margin-bottom: 1rem;">
                            <div>
                                <i class="fas fa-calendar" style="color: #3b82f6; margin-right: 0.5rem;"></i>
                                <span style="font-weight: 600; color: #1e293b;">Ngày tham gia:</span>
                            </div>
                            <span style="color: #64748b; font-weight: 500;">
                                <?php echo date('d/m/Y', strtotime($user->created_at)); ?>
                            </span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8f9fa; border-radius: 10px; margin-bottom: 1rem;">
                            <div>
                                <i class="fas fa-clock" style="color: #3b82f6; margin-right: 0.5rem;"></i>
                                <span style="font-weight: 600; color: #1e293b;">Cập nhật cuối:</span>
                            </div>
                            <span style="color: #64748b; font-weight: 500;">
                                <?php echo date('d/m/Y H:i', strtotime($user->updated_at)); ?>
                            </span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8f9fa; border-radius: 10px; margin-bottom: 1rem;">
                            <div>
                                <i class="fas fa-star" style="color: #fbbf24; margin-right: 0.5rem;"></i>
                                <span style="font-weight: 600; color: #1e293b;">Đánh giá đã viết:</span>
                            </div>
                            <span style="color: #64748b; font-weight: 500;">0</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8f9fa; border-radius: 10px; margin-bottom: 1rem;">
                            <div>
                                <i class="fas fa-shopping-cart" style="color: #3b82f6; margin-right: 0.5rem;"></i>
                                <span style="font-weight: 600; color: #1e293b;">Tour đã đặt:</span>
                            </div>
                            <span style="color: #64748b; font-weight: 500;">0</span>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e2e8f0;">
                        <h3 style="font-size: 1.5rem; color: #1e293b; margin-bottom: 1.5rem; font-weight: 700;">
                            <i class="fas fa-bolt" style="color: #f59e0b; margin-right: 0.5rem;"></i> Thao tác nhanh
                        </h3>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                            <!-- My Bookings -->
                            <a href="<?php echo SITE_URL; ?>/user/bookings" 
                               style="padding: 1.25rem; text-align: center; text-decoration: none; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 12px; color: white; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);"
                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(59, 130, 246, 0.4)';"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(59, 130, 246, 0.3)';">
                                <i class="fas fa-calendar-check" style="font-size: 1.75rem;"></i>
                                <span style="font-size: 0.875rem;">Đơn đặt của tôi</span>
                            </a>
                            
                            <!-- Blockchain Invoices -->
                            

                            <!-- Book Tour -->
                            <a href="<?php echo SITE_URL; ?>/tour" 
                               style="padding: 1.25rem; text-align: center; text-decoration: none; background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); border-radius: 12px; color: white; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px rgba(14, 165, 233, 0.3);"
                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(14, 165, 233, 0.4)';"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(14, 165, 233, 0.3)';">
                                <i class="fas fa-plane" style="font-size: 1.75rem;"></i>
                                <span style="font-size: 0.875rem;">Đặt tour</span>
                            </a>

                            <!-- Book Hotel -->
                            <a href="<?php echo SITE_URL; ?>/hotel" 
                               style="padding: 1.25rem; text-align: center; text-decoration: none; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 12px; color: white; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px rgba(139, 92, 246, 0.3);"
                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(139, 92, 246, 0.4)';"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(139, 92, 246, 0.3)';">
                                <i class="fas fa-bed" style="font-size: 1.75rem;"></i>
                                <span style="font-size: 0.875rem;">Đặt khách sạn</span>
                            </a>
                             <a href="<?php echo SITE_URL; ?>/review" 
                               style="padding: 1.25rem; text-align: center; text-decoration: none; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 12px; color: white; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px rgba(139, 92, 246, 0.3);"
                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(139, 92, 246, 0.4)';"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(139, 92, 246, 0.3)';">
                                <i class="fas fa-bed" style="font-size: 1.75rem;"></i>
                                <span style="font-size: 0.875rem;">Viết đánh giá</span>
                            </a>
                            <!-- Write Review -->
                        
                            <a href="<?php echo SITE_URL; ?>/user/invoices" 
                               style="grid-column: span 2; padding: 1.25rem; text-align: center; text-decoration: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; color: white; font-weight: 600; transition: all 0.3s; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px rgba(102, 126, 234, 0.3);"
                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(102, 126, 234, 0.4)';"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(102, 126, 234, 0.3)';">
                                <i class="fab fa-ethereum" style="font-size: 1.75rem;"></i>
                                <span style="font-size: 0.875rem;">Hóa đơn Blockchain</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Xin nâng cấp role -->
<div id="roleUpgradeModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 15px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.75rem; color: #1e293b; font-weight: 700; margin: 0;">
                <i class="fas fa-arrow-up" style="color: #10b981; margin-right: 0.5rem;"></i> Xin nâng cấp role
            </h2>
            <button onclick="closeRoleUpgradeModal()" style="background: none; border: none; font-size: 1.5rem; color: #64748b; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form method="POST" action="<?php echo SITE_URL; ?>/user/requestRoleUpgrade">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-user-tag" style="color: #3b82f6; margin-right: 0.5rem;"></i> Chọn role muốn nâng cấp
                </label>
                <select name="requested_role" required style="padding: 0.875rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem; width: 100%;">
                    <option value="">-- Chọn role --</option>
                    <option value="guide">Guide (Hướng dẫn viên)</option>
                    <option value="hotel_owner">Hotel Owner (Chủ khách sạn)</option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b;">
                    <i class="fas fa-comment" style="color: #3b82f6; margin-right: 0.5rem;"></i> Lý do xin nâng cấp (tùy chọn)
                </label>
                <textarea name="reason" rows="4" placeholder="Vui lòng mô tả lý do bạn muốn nâng cấp role..." style="padding: 0.875rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem; resize: vertical; width: 100%;"></textarea>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success" style="flex: 1; padding: 1rem; font-size: 1.1rem; border-radius: 8px; background: #10b981; color: white; border: none; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-paper-plane"></i> Gửi yêu cầu
                </button>
                <button type="button" onclick="closeRoleUpgradeModal()" class="btn btn-secondary" style="flex: 1; padding: 1rem; font-size: 1.1rem; border-radius: 8px; background: #64748b; color: white; border: none; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-times"></i> Hủy
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRoleUpgradeModal() {
    document.getElementById('roleUpgradeModal').style.display = 'flex';
}

function closeRoleUpgradeModal() {
    document.getElementById('roleUpgradeModal').style.display = 'none';
}

// Đóng modal khi click bên ngoài
document.getElementById('roleUpgradeModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRoleUpgradeModal();
    }
});
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
