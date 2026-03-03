<?php require_once APP_PATH . 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-link" style="margin-right: 0.5rem;"></i> Hóa đơn Blockchain</h1>
        <p>Xem và quản lý các hóa đơn điện tử đã được lưu trên Blockchain</p>
    </div>
</section>

<!-- Invoices Section -->
<section class="section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <!-- Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #10b981;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Info Box -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; color: white;">
            <h3 style="color: white; font-weight: 700; margin-bottom: 0.75rem; font-size: 1.125rem;">
                <i class="fas fa-info-circle"></i> Về Hóa đơn Blockchain
            </h3>
            <p style="margin: 0; font-size: 0.9375rem; opacity: 0.95;">
                Tất cả hóa đơn của bạn đã được lưu trữ trên Blockchain với <strong>Transaction Hash</strong> duy nhất. 
                Hóa đơn không thể bị thay đổi hoặc xóa, đảm bảo tính minh bạch và bảo mật.
            </p>
        </div>

        <!-- Verify Form -->
        <div style="background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 1rem; font-size: 1.125rem;">
                <i class="fas fa-search" style="color: #dc2626; margin-right: 0.5rem;"></i>
                Verify hóa đơn
            </h3>
            <form method="GET" action="<?php echo SITE_URL; ?>/user/verifyInvoice" style="display: flex; gap: 1rem;">
                <input type="text" 
                       name="hash" 
                       placeholder="Nhập Transaction Hash để verify"
                       required
                       style="flex: 1; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; font-family: monospace;"
                       onfocus="this.style.borderColor='#dc2626';"
                       onblur="this.style.borderColor='#e2e8f0';">
                <button type="submit" 
                        style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
                        onmouseover="this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.transform='translateY(0)';">
                    <i class="fas fa-check-circle"></i> Verify
                </button>
            </form>
        </div>

        <!-- Invoices List -->
        <?php if (empty($invoices)): ?>
        <div style="background: white; border-radius: 12px; padding: 3rem; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <i class="fas fa-receipt" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <h3 style="color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Chưa có hóa đơn nào</h3>
            <p style="color: #94a3b8; margin: 0;">Bạn sẽ thấy hóa đơn ở đây sau khi thanh toán thành công.</p>
        </div>
        <?php else: ?>
        <div style="display: grid; gap: 1.5rem;">
            <?php foreach ($invoices as $invoice): ?>
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: all 0.3s;"
                 onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.15)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)';">
                
                <!-- Header -->
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 2px solid #f1f5f9;">
                    <div>
                        <h3 style="color: #1e293b; font-weight: 700; margin-bottom: 0.5rem; font-size: 1.125rem;">
                            <?php echo htmlspecialchars($invoice->tour_name ?? 'N/A'); ?>
                        </h3>
                        <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;">
                            <?php echo strtoupper($invoice->status ?? 'pending'); ?>
                        </span>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.25rem;">Số tiền</div>
                        <div style="color: #dc2626; font-weight: 700; font-size: 1.25rem;">
                            <?php echo number_format($invoice->amount ?? 0); ?>đ
                        </div>
                    </div>
                </div>

                <!-- Details -->
                <div style="display: grid; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #64748b; font-size: 0.875rem;">
                            <i class="fas fa-hashtag" style="margin-right: 0.5rem;"></i>Booking ID:
                        </span>
                        <strong style="color: #1e293b;">#<?php echo $invoice->booking_id; ?></strong>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #64748b; font-size: 0.875rem;">
                            <i class="fas fa-calendar" style="margin-right: 0.5rem;"></i>Ngày tạo:
                        </span>
                        <span style="color: #1e293b;">
                            <?php echo date('d/m/Y H:i', strtotime($invoice->created_at)); ?>
                        </span>
                    </div>
                    
                    <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px; margin-top: 0.5rem;">
                        <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-link" style="margin-right: 0.5rem;"></i>Transaction Hash:
                        </div>
                        <div style="font-family: monospace; font-size: 0.75rem; color: #1e293b; word-break: break-all; background: white; padding: 0.75rem; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="flex: 1;"><?php echo htmlspecialchars($invoice->transaction_hash); ?></span>
                            <?php 
                            require_once APP_PATH . 'helpers/BlockchainInvoice.php';
                            $network = BlockchainInvoice::detectNetwork();
                            $etherscanUrl = BlockchainInvoice::getEtherscanUrl($invoice->transaction_hash, $network);
                            ?>
                            <a href="<?php echo $etherscanUrl; ?>" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               style="padding: 0.375rem 0.75rem; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none; font-size: 0.75rem; font-weight: 600; white-space: nowrap; transition: all 0.3s;"
                               onmouseover="this.style.background='#2563eb';"
                               onmouseout="this.style.background='#3b82f6';"
                               title="Xem trên Etherscan">
                                <i class="fas fa-external-link-alt"></i> Etherscan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div style="display: flex; gap: 0.75rem; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
                    <a href="<?php echo SITE_URL; ?>/user/verifyInvoice/<?php echo urlencode($invoice->transaction_hash); ?>" 
                       style="flex: 1; padding: 0.625rem; background: #dbeafe; color: #1e40af; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; font-size: 0.875rem; transition: all 0.3s;"
                       onmouseover="this.style.background='#bfdbfe';"
                       onmouseout="this.style.background='#dbeafe';">
                        <i class="fas fa-check-circle"></i> Verify
                    </a>
                    <button onclick="copyHash('<?php echo htmlspecialchars($invoice->transaction_hash, ENT_QUOTES); ?>')"
                            style="flex: 1; padding: 0.625rem; background: #f3f4f6; color: #374151; border: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.3s;"
                            onmouseover="this.style.background='#e5e7eb';"
                            onmouseout="this.style.background='#f3f4f6';">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                    <button onclick="showQRCode('<?php echo htmlspecialchars($invoice->transaction_hash, ENT_QUOTES); ?>')"
                            style="flex: 1; padding: 0.625rem; background: #fef3c7; color: #92400e; border: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.3s;"
                            onmouseover="this.style.background='#fde68a';"
                            onmouseout="this.style.background='#fef3c7';">
                        <i class="fas fa-qrcode"></i> QR
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
function copyHash(hash) {
    navigator.clipboard.writeText(hash).then(function() {
        alert('Đã copy Transaction Hash!');
    }, function() {
        // Fallback cho trình duyệt cũ
        const textarea = document.createElement('textarea');
        textarea.value = hash;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('Đã copy Transaction Hash!');
    });
}

function showQRCode(hash) {
    // Tạo modal để hiển thị QR code
    const modal = document.createElement('div');
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 10000; display: flex; align-items: center; justify-content: center;';
    modal.onclick = function(e) {
        if (e.target === modal) {
            document.body.removeChild(modal);
        }
    };
    
    const content = document.createElement('div');
    content.style.cssText = 'background: white; padding: 2rem; border-radius: 12px; text-align: center; max-width: 400px;';
    
    const title = document.createElement('h3');
    title.textContent = 'Transaction Hash QR Code';
    title.style.cssText = 'margin-bottom: 1rem; color: #1e293b;';
    
    const qrCanvas = document.createElement('canvas');
    qrCanvas.id = 'qrcode';
    qrCanvas.style.cssText = 'margin: 1rem 0;';
    
    const hashText = document.createElement('p');
    hashText.textContent = hash;
    hashText.style.cssText = 'font-family: monospace; font-size: 0.75rem; color: #64748b; word-break: break-all; margin-top: 1rem; padding: 0.75rem; background: #f8f9fa; border-radius: 6px;';
    
    const closeBtn = document.createElement('button');
    closeBtn.textContent = 'Đóng';
    closeBtn.style.cssText = 'margin-top: 1rem; padding: 0.625rem 1.5rem; background: #dc2626; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;';
    closeBtn.onclick = function() {
        document.body.removeChild(modal);
    };
    
    content.appendChild(title);
    content.appendChild(qrCanvas);
    content.appendChild(hashText);
    content.appendChild(closeBtn);
    modal.appendChild(content);
    document.body.appendChild(modal);
    
    // Generate QR code
    QRCode.toCanvas(qrCanvas, hash, {
        width: 256,
        margin: 2,
        color: {
            dark: '#000000',
            light: '#FFFFFF'
        }
    }, function (error) {
        if (error) {
            console.error('QR Code generation error:', error);
            alert('Không thể tạo QR code');
            document.body.removeChild(modal);
        }
    });
}
</script>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>

