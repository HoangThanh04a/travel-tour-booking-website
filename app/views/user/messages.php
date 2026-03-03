<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title><?php echo $title ?? 'Tin nhắn - TripAI'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/public/css/user-bookings.css">
    <style>
        .chat-container {
            height: 600px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
        }
        
        .chat-sidebar {
            width: 300px;
            border-right: 1px solid #ddd;
            overflow-y: auto;
        }
        
        .chat-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .chat-item:hover {
            background: #f8f9fa;
        }
        
        .chat-item.active {
            background: #e7f3ff;
        }
        
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            background: #f8f9fa;
        }
        
        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }
        
        .message {
            margin-bottom: 15px;
            display: flex;
        }
        
        .message.sent {
            justify-content: flex-end;
        }
        
        .message-content {
            max-width: 60%;
            padding: 10px 15px;
            border-radius: 10px;
        }
        
        .message.received .message-content {
            background: white;
            border: 1px solid #ddd;
        }
        
        .message.sent .message-content {
            background: #2563eb;
            color: white;
        }
        
        .chat-input {
            padding: 20px;
            border-top: 1px solid #ddd;
            background: white;
        }
        
        .chat-input-group {
            display: flex;
            gap: 10px;
        }
        
        .chat-input-group input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
        }
        
        .chat-input-group button {
            padding: 10px 25px;
            border-radius: 20px;
            border: none;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <div class="top-nav">
        <div class="container-fluid">
            <a href="<?php echo SITE_URL; ?>" class="nav-brand">
                <i class="fas fa-plane-departure"></i> TripAI
            </a>
            <a href="<?php echo SITE_URL; ?>/user/dashboard" class="btn-back">
                <i class="fas fa-arrow-left"></i> Về Dashboard
            </a>
        </div>
    </div>

    <div class="container-xl px-4 mt-4">
        <h1 class="mb-4">💬 Tin Nhắn</h1>

        <div class="chat-container">
            <!-- Sidebar - Danh sách chat -->
            <div class="chat-sidebar">
                <div class="chat-item active">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: #2563eb; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                            CS
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Hỗ trợ khách hàng</div>
                            <div style="font-size: 0.85rem; color: #666;">Chúng tôi luôn sẵn sàng giúp bạn!</div>
                        </div>
                    </div>
                </div>

                <div class="chat-item">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: #f59e0b; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                            TV
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Tour Việt</div>
                            <div style="font-size: 0.85rem; color: #666;">Cảm ơn bạn đã đặt tour!</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main chat area -->
            <div class="chat-main">
                <!-- Chat header -->
                <div class="chat-header">
                    <h5 style="margin: 0;">Hỗ trợ khách hàng</h5>
                    <small class="text-muted">Trực tuyến</small>
                </div>

                <!-- Messages -->
                <div class="chat-messages">
                    <div class="message received">
                        <div class="message-content">
                            <div>Xin chào! Chúng tôi có thể giúp gì cho bạn?</div>
                            <small style="font-size: 0.75rem; opacity: 0.7;">10:30</small>
                        </div>
                    </div>

                    <div class="message sent">
                        <div class="message-content">
                            <div>Tôi muốn hỏi về tour Đà Lạt</div>
                            <small style="font-size: 0.75rem; opacity: 0.8;">10:31</small>
                        </div>
                    </div>

                    <div class="message received">
                        <div class="message-content">
                            <div>Tour Đà Lạt của chúng tôi bao gồm 3 ngày 2 đêm với các điểm tham quan: Thác Datanla, Làng Cù Lần, Thiền viện Trúc Lâm. Giá tour là 2.990.000đ/người.</div>
                            <small style="font-size: 0.75rem; opacity: 0.7;">10:32</small>
                        </div>
                    </div>

                    <div class="message sent">
                        <div class="message-content">
                            <div>Có giảm giá cho nhóm không?</div>
                            <small style="font-size: 0.75rem; opacity: 0.8;">10:33</small>
                        </div>
                    </div>

                    <div class="message received">
                        <div class="message-content">
                            <div>Có ạ! Nhóm từ 5 người trở lên được giảm 10%. Bạn có muốn đặt tour không?</div>
                            <small style="font-size: 0.75rem; opacity: 0.7;">10:34</small>
                        </div>
                    </div>
                </div>

                <!-- Input -->
                <div class="chat-input">
                    <div class="chat-input-group">
                        <input type="text" placeholder="Nhập tin nhắn...">
                        <button>
                            <i class="fas fa-paper-plane"></i> Gửi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

