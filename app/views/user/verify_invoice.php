<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Verify Hóa đơn Blockchain</h1>
        <p>Xác minh tính hợp lệ của hóa đơn trên Blockchain</p>
    </div>
</section>

<!-- Verify Section -->
<section class="section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container" style="max-width: 800px;">
        
        <!-- Verify Form -->
            <div style="background: white; border-radius: 16px; padding: 2.5rem; margin-bottom: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    <i class="fab fa-ethereum" style="font-size: 2.5rem; color: white;"></i>
                </div>
                <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5rem; font-size: 1.5rem;">
                    Verify Transaction Hash
                </h3>
                <p style="color: #64748b; margin: 0; font-size: 0.9375rem;">
                    Nhập transaction hash để xác minh tính hợp lệ của hóa đơn trên Blockchain
                </p>
            </div>
            
            <?php if (!empty($hash)): ?>
            <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e2e8f0 100%); padding: 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; border: 2px dashed #cbd5e1;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-hashtag" style="color: #667eea; font-size: 1.125rem;"></i>
                    <span style="color: #64748b; font-size: 0.875rem; font-weight: 600;">Transaction Hash hiện tại:</span>
                </div>
                <div style="font-family: 'Courier New', monospace; font-size: 0.875rem; color: #1e293b; word-break: break-all; background: white; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <?php echo htmlspecialchars($hash); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="GET" action="<?php echo SITE_URL; ?>/user/verifyInvoice" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="display: block; color: #1e293b; font-weight: 600; margin-bottom: 0.75rem; font-size: 0.9375rem;">
                        <i class="fas fa-key" style="color: #667eea; margin-right: 0.5rem;"></i>
                        Transaction Hash
                    </label>
                    <input type="text" 
                           name="hash" 
                           value="<?php echo htmlspecialchars($hash ?? ''); ?>"
                           placeholder="Nhập hoặc dán transaction hash (0x...)"
                           required
                           style="width: 100%; padding: 1rem 1.25rem; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.9375rem; font-family: 'Courier New', monospace; transition: all 0.3s;"
                           onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';"
                           onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                </div>
                <button type="submit" 
                        style="width: 100%; padding: 1rem 1.5rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); display: flex; align-items: center; justify-content: center; gap: 0.75rem;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(16, 185, 129, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.3)';">
                    <i class="fas fa-check-circle" style="font-size: 1.125rem;"></i>
                    <span>Verify Transaction</span>
                </button>
            </form>
        </div>

        <!-- Result -->
        <?php if (isset($result)): ?>
            <?php if ($result['success'] && $result['verified']): ?>
            <!-- Success -->
            <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; padding: 3rem 2.5rem; margin-bottom: 2rem; color: white; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3); position: relative; overflow: hidden;">
                <!-- Decorative circles -->
                <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                
                <div style="text-align: center; margin-bottom: 2rem; position: relative; z-index: 1;">
                    <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; backdrop-filter: blur(10px); border: 3px solid rgba(255,255,255,0.3);">
                        <i class="fas fa-check-circle" style="font-size: 3.5rem;"></i>
                    </div>
                    <h2 style="color: white; font-weight: 700; font-size: 2rem; margin-bottom: 0.75rem;">
                        Hóa đơn hợp lệ!
                    </h2>
                    <p style="color: rgba(255,255,255,0.95); margin: 0; font-size: 1.125rem;">
                        <i class="fas fa-shield-alt" style="margin-right: 0.5rem;"></i>
                        Hóa đơn này đã được xác minh trên Blockchain
                    </p>
                </div>
                
                <div style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 12px; padding: 2rem; margin-top: 1.5rem; border: 1px solid rgba(255,255,255,0.2); position: relative; z-index: 1;">
                    <h3 style="color: white; font-weight: 700; margin-bottom: 1.5rem; font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-info-circle"></i> 
                        <span>Thông tin Hóa đơn</span>
                    </h3>
                    <div style="display: grid; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 8px;">
                            <span style="opacity: 0.95; font-weight: 500;">
                                <i class="fas fa-hashtag" style="margin-right: 0.5rem;"></i>Transaction Hash:
                            </span>
                            <strong style="font-family: 'Courier New', monospace; font-size: 0.875rem; word-break: break-all; max-width: 60%; text-align: right;">
                                <?php echo htmlspecialchars($hash); ?>
                            </strong>
                        </div>
                        <?php if (isset($result['transaction'])): ?>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                            <div style="padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 8px;">
                                <div style="opacity: 0.9; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-ticket-alt" style="margin-right: 0.5rem;"></i>Booking ID
                                </div>
                                <strong style="font-size: 1.125rem;">#<?php echo $result['transaction']->booking_id; ?></strong>
                            </div>
                            <div style="padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 8px;">
                                <div style="opacity: 0.9; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-money-bill-wave" style="margin-right: 0.5rem;"></i>Số tiền
                                </div>
                                <strong style="font-size: 1.125rem;"><?php echo number_format($result['transaction']->amount); ?>đ</strong>
                            </div>
                            <div style="padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 8px;">
                                <div style="opacity: 0.9; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Ngày tạo
                                </div>
                                <strong style="font-size: 1.125rem;"><?php echo date('d/m/Y H:i', strtotime($result['transaction']->created_at)); ?></strong>
                            </div>
                            <div style="padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 8px;">
                                <div style="opacity: 0.9; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-check-double" style="margin-right: 0.5rem;"></i>Trạng thái
                                </div>
                                <strong style="background: rgba(255,255,255,0.3); padding: 0.375rem 0.875rem; border-radius: 12px; font-size: 0.875rem; display: inline-block;">
                                    <?php echo strtoupper($result['transaction']->status); ?>
                                </strong>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isset($result['transaction'])): ?>
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.2);">
                        <?php 
                        require_once APP_PATH . 'helpers/BlockchainInvoice.php';
                        $network = BlockchainInvoice::detectNetwork();
                        $etherscanUrl = BlockchainInvoice::getEtherscanUrl($hash, $network);
                        ?>
                        <a href="<?php echo $etherscanUrl; ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           style="display: flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 1rem; background: rgba(255,255,255,0.2); border-radius: 10px; color: white; text-decoration: none; font-weight: 600; transition: all 0.3s; border: 1px solid rgba(255,255,255,0.3);"
                           onmouseover="this.style.background='rgba(255,255,255,0.3)'; this.style.transform='translateY(-2px)';"
                           onmouseout="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(0)';">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Xem trên Etherscan</span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php else: ?>
            <!-- Failed -->
            <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; color: white; box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3);">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <i class="fas fa-times-circle" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                    <h2 style="color: white; font-weight: 700; font-size: 1.5rem; margin-bottom: 0.5rem;">
                        Hóa đơn không hợp lệ!
                    </h2>
                    <p style="color: rgba(255,255,255,0.9); margin: 0;">
                        <?php echo htmlspecialchars($result['message'] ?? 'Không tìm thấy hóa đơn trên Blockchain'); ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Info -->
        <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
            <h3 style="color: #92400e; font-weight: 700; margin-bottom: 0.75rem; font-size: 1.125rem;">
                <i class="fas fa-info-circle"></i> Về tính năng Verify
            </h3>
            <ul style="color: #92400e; margin: 0; padding-left: 1.5rem; line-height: 1.8;">
                <li>Verify hóa đơn giúp xác minh tính hợp pháp và tính toàn vẹn của hóa đơn</li>
                <li>Transaction Hash được tạo bằng thuật toán SHA256, đảm bảo tính duy nhất</li>
                <li>Hóa đơn đã được lưu trên Blockchain không thể bị thay đổi hoặc xóa</li>
                <li>Bạn có thể sử dụng Transaction Hash để tra cứu lại hóa đơn bất cứ lúc nào</li>
            </ul>
        </div>

        <!-- Back Button -->
        <div style="text-align: center;">
            <a href="<?php echo SITE_URL; ?>/user/invoices" 
               style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #f3f4f6; color: #374151; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
               onmouseover="this.style.background='#e5e7eb';"
               onmouseout="this.style.background='#f3f4f6';">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách hóa đơn
            </a>
        </div>
    </div>
</section>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

