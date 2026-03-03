<?php 
$page_title = 'Blockchain Transactions';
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
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1 style="font-size: 2rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
            <i class="fab fa-ethereum" style="color: #667eea; margin-right: 0.5rem;"></i>
            Blockchain Transactions
        </h1>
        <p style="color: #64748b;">Quản lý và theo dõi tất cả giao dịch blockchain</p>
    </div>
</div>

<!-- Stats Cards -->
<?php if (isset($blockchain_stats)): ?>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tổng Transactions</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: #1e293b;"><?php echo number_format($blockchain_stats['total_transactions'] ?? 0); ?></h3>
    </div>
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Tổng giá trị</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: #10b981;"><?php echo number_format($blockchain_stats['total_amount'] ?? 0); ?>đ</h3>
    </div>
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Đã xác nhận</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: #3b82f6;"><?php echo number_format($blockchain_stats['status_counts']['confirmed'] ?? 0); ?></h3>
    </div>
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Đang chờ</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: #f59e0b;"><?php echo number_format($blockchain_stats['status_counts']['pending'] ?? 0); ?></h3>
    </div>
</div>
<?php endif; ?>

<!-- Filter -->
<div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <form method="GET" action="<?php echo SITE_URL; ?>/admin/blockchainTransactions" style="display: flex; gap: 1rem; align-items: end;">
        <div style="flex: 1;">
            <label style="display: block; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem; font-weight: 600;">Trạng thái</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                <option value="">Tất cả</option>
                <option value="pending" <?php echo ($status_filter === 'pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="confirmed" <?php echo ($status_filter === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                <option value="failed" <?php echo ($status_filter === 'failed') ? 'selected' : ''; ?>>Failed</option>
            </select>
        </div>
        <button type="submit" style="padding: 0.75rem 1.5rem; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="<?php echo SITE_URL; ?>/admin/blockchainTransactions" style="padding: 0.75rem 1.5rem; background: #64748b; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block;">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

<!-- Transactions Table -->
<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">
            <i class="fas fa-list" style="color: #667eea; margin-right: 0.5rem;"></i>
            Danh sách Transactions (<?php echo number_format($total); ?>)
        </h2>
    </div>
    
    <?php if (empty($transactions)): ?>
        <div style="text-align: center; padding: 3rem;">
            <i class="fab fa-ethereum" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <h3 style="color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Chưa có transaction nào</h3>
            <p style="color: #94a3b8;">Các giao dịch blockchain sẽ hiển thị ở đây</p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0; background: #f8f9fa;">
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Transaction Hash</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">User</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Booking</th>
                        <th style="padding: 1rem; text-align: right; color: #64748b; font-weight: 600;">Số tiền</th>
                        <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Trạng thái</th>
                        <th style="padding: 1rem; text-align: left; color: #64748b; font-weight: 600;">Ngày tạo</th>
                        <th style="padding: 1rem; text-align: center; color: #64748b; font-weight: 600;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tx): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem;">
                            <div style="font-family: monospace; font-size: 0.75rem; color: #1e293b; word-break: break-all; max-width: 200px;">
                                <?php echo htmlspecialchars($tx->transaction_hash); ?>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div>
                                <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($tx->user_name ?? 'N/A'); ?></div>
                                <div style="font-size: 0.875rem; color: #64748b;"><?php echo htmlspecialchars($tx->user_email ?? ''); ?></div>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div>
                                <span style="background: <?php echo $tx->booking_type === 'tour' ? '#dbeafe' : '#fef3c7'; ?>; color: <?php echo $tx->booking_type === 'tour' ? '#1e40af' : '#92400e'; ?>; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">
                                    <?php echo $tx->booking_type; ?>
                                </span>
                                <div style="font-size: 0.875rem; color: #64748b; margin-top: 0.25rem;">
                                    <?php echo htmlspecialchars($tx->tour_name ?? $tx->hotel_name ?? 'N/A'); ?>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <div style="font-weight: 700; color: #10b981;">
                                <?php echo number_format($tx->amount); ?>đ
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <?php
                            $statusColors = [
                                'confirmed' => ['bg' => '#d1fae5', 'text' => '#065f46'],
                                'pending' => ['bg' => '#fef3c7', 'text' => '#92400e'],
                                'failed' => ['bg' => '#fee2e2', 'text' => '#991b1b']
                            ];
                            $statusColor = $statusColors[$tx->status] ?? $statusColors['pending'];
                            ?>
                            <span style="background: <?php echo $statusColor['bg']; ?>; color: <?php echo $statusColor['text']; ?>; padding: 0.375rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600; text-transform: uppercase;">
                                <?php echo $tx->status; ?>
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="font-size: 0.875rem; color: #64748b;">
                                <?php echo date('d/m/Y H:i', strtotime($tx->created_at)); ?>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <?php 
                            require_once APP_PATH . 'helpers/BlockchainInvoice.php';
                            $network = BlockchainInvoice::detectNetwork();
                            $etherscanUrl = BlockchainInvoice::getEtherscanUrl($tx->transaction_hash, $network);
                            ?>
                            <a href="<?php echo $etherscanUrl; ?>" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               style="padding: 0.5rem 1rem; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem; font-weight: 600; display: inline-block;"
                               title="Xem trên Etherscan">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; margin-top: 2rem;">
            <?php if ($current_page > 1): ?>
                <a href="?page=<?php echo $current_page - 1; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                   style="padding: 0.5rem 1rem; background: #f3f4f6; color: #374151; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-chevron-left"></i> Trước
                </a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                <a href="?page=<?php echo $i; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                   style="padding: 0.5rem 1rem; background: <?php echo $i === $current_page ? '#3b82f6' : '#f3f4f6'; ?>; color: <?php echo $i === $current_page ? 'white' : '#374151'; ?>; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="?page=<?php echo $current_page + 1; ?><?php echo $status_filter ? '&status=' . $status_filter : ''; ?>" 
                   style="padding: 0.5rem 1rem; background: #f3f4f6; color: #374151; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Sau <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . 'views/layouts/admin_footer.php'; ?>

