<?php require_once APP_PATH . 'views/layouts/user_header.php'; ?>

<!-- Dashboard Section -->
<section class="section" style="padding: 120px 0; background: var(--light-color);">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            
            <!-- Welcome Card -->
            <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h1 style="color: var(--primary-color); margin-bottom: 1rem;">👋 Chào mừng, <?php echo htmlspecialchars($user->name ?? 'Người dùng'); ?>!</h1>
                <p style="color: var(--text-color); font-size: 1.1rem;">Quản lý chuyến đi và trải nghiệm du lịch của bạn tại đây</p>
            </div>

            <!-- Quick Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🎫</div>
                    <h3 style="color: var(--primary-color); font-size: 2rem; margin-bottom: 0.5rem;">5</h3>
                    <p style="color: var(--text-color);">Chuyến đi</p>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💰</div>
                    <h3 style="color: var(--secondary-color); font-size: 2rem; margin-bottom: 0.5rem;">1,250</h3>
                    <p style="color: var(--text-color);">Điểm thưởng</p>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">⭐</div>
                    <h3 style="color: var(--success-color); font-size: 2rem; margin-bottom: 0.5rem;">4.8</h3>
                    <p style="color: var(--text-color);">Đánh giá</p>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🏆</div>
                    <h3 style="color: var(--danger-color); font-size: 2rem; margin-bottom: 0.5rem;">Gold</h3>
                    <p style="color: var(--text-color);">Thành viên</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h2 style="color: var(--dark-color); margin-bottom: 1.5rem;">Thao tác nhanh</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <a href="<?php echo SITE_URL; ?>/tour" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px; text-decoration: none; transition: all 0.3s ease;">
                        <div style="font-size: 2rem;">🔍</div>
                        <div>
                            <h4 style="color: var(--dark-color); margin: 0;">Tìm tour</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">Khám phá điểm đến</p>
                        </div>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/user/bookings" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px; text-decoration: none; transition: all 0.3s ease;">
                        <div style="font-size: 2rem;">📅</div>
                        <div>
                            <h4 style="color: var(--dark-color); margin: 0;">Đặt tour</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">Xem lịch trình</p>
                        </div>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/user/profile" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px; text-decoration: none; transition: all 0.3s ease;">
                        <div style="font-size: 2rem;">👤</div>
                        <div>
                            <h4 style="color: var(--dark-color); margin: 0;">Hồ sơ</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">Cập nhật thông tin</p>
                        </div>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/review" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px; text-decoration: none; transition: all 0.3s ease;">
                        <div style="font-size: 2rem;">💬</div>
                        <div>
                            <h4 style="color: var(--dark-color); margin: 0;">Đánh giá</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">Chia sẻ trải nghiệm</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: var(--shadow);">
                <h2 style="color: var(--dark-color); margin-bottom: 1.5rem;">Hoạt động gần đây</h2>
                <div style="space-y: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px; margin-bottom: 1rem;">
                        <div style="font-size: 2rem;">🏖️</div>
                        <div style="flex: 1;">
                            <h4 style="color: var(--dark-color); margin: 0;">Đặt tour Phú Quốc</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">2 ngày trước</p>
                        </div>
                        <span style="background: var(--success-color); color: white; padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem;">Hoàn thành</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px; margin-bottom: 1rem;">
                        <div style="font-size: 2rem;">⭐</div>
                        <div style="flex: 1;">
                            <h4 style="color: var(--dark-color); margin: 0;">Đánh giá tour Đà Lạt</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">5 ngày trước</p>
                        </div>
                        <span style="background: var(--secondary-color); color: white; padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem;">5 sao</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--light-color); border-radius: 10px;">
                        <div style="font-size: 2rem;">🎁</div>
                        <div style="flex: 1;">
                            <h4 style="color: var(--dark-color); margin: 0;">Nhận điểm thưởng</h4>
                            <p style="color: var(--text-color); margin: 0; font-size: 0.9rem;">1 tuần trước</p>
                        </div>
                        <span style="background: var(--primary-color); color: white; padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem;">+100 điểm</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>
