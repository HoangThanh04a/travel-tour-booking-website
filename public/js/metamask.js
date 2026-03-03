/**
 * MetaMask Integration
 * Xử lý kết nối và giao dịch với MetaMask
 */

class MetaMask {
    constructor() {
        this.provider = null;
        this.web3 = null;
        this.account = null;
    }
    
    /**
     * Kiểm tra MetaMask đã cài đặt chưa
     */
    async checkMetaMask() {
        if (typeof window.ethereum !== 'undefined') {
            this.provider = window.ethereum;
            return true;
        }
        return false;
    }
    
    /**
     * Kết nối MetaMask
     */
    async connect() {
        try {
            if (!await this.checkMetaMask()) {
                throw new Error('MetaMask chưa được cài đặt. Vui lòng cài đặt MetaMask extension.');
            }
            
            // Yêu cầu kết nối
            const accounts = await this.provider.request({ 
                method: 'eth_requestAccounts' 
            });
            
            if (accounts.length === 0) {
                throw new Error('Không có tài khoản nào được kết nối.');
            }
            
            this.account = accounts[0];
            return this.account;
        } catch (error) {
            console.error('MetaMask connection error:', error);
            throw error;
        }
    }
    
    /**
     * Lấy địa chỉ ví hiện tại
     */
    async getAccount() {
        if (!await this.checkMetaMask()) {
            throw new Error('MetaMask chưa được cài đặt.');
        }
        
        const accounts = await this.provider.request({ 
            method: 'eth_accounts' 
        });
        
        if (accounts.length > 0) {
            this.account = accounts[0];
            return this.account;
        }
        
        return null;
    }
    
    /**
     * Ký message
     * @param {string} message Message cần ký
     * @param {string} account Địa chỉ ví
     */
    async signMessage(message, account = null) {
        try {
            if (!await this.checkMetaMask()) {
                throw new Error('MetaMask chưa được cài đặt.');
            }
            
            const address = account || this.account || await this.getAccount();
            if (!address) {
                throw new Error('Chưa kết nối ví.');
            }
            
            // Ký message
            const signature = await this.provider.request({
                method: 'personal_sign',
                params: [message, address]
            });
            
            return {
                address: address,
                message: message,
                signature: signature
            };
        } catch (error) {
            console.error('Sign message error:', error);
            throw error;
        }
    }
    
    /**
     * Gửi transaction ETH
     * @param {string} to Địa chỉ nhận
     * @param {string} amount Số lượng ETH (dạng string, ví dụ: "0.001")
     * @param {object} options Tùy chọn (gas, gasPrice, etc.)
     */
    async sendTransaction(to, amount, options = {}) {
        try {
            if (!await this.checkMetaMask()) {
                throw new Error('MetaMask chưa được cài đặt.');
            }
            
            const address = this.account || await this.getAccount();
            if (!address) {
                throw new Error('Chưa kết nối ví.');
            }
            
            // Validate địa chỉ nhận
            if (!this.isValidAddress(to)) {
                throw new Error('Địa chỉ nhận không hợp lệ.');
            }
            
            // Convert ETH sang Wei
            const amountWei = this.ethToWei(amount);
            
            // Lấy chain ID hiện tại
            const chainId = await this.provider.request({ method: 'eth_chainId' });
            
            // Lấy gas price từ network (nếu không được chỉ định)
            let gasPrice = options.gasPrice;
            if (!gasPrice) {
                try {
                    const gasPriceHex = await this.provider.request({
                        method: 'eth_gasPrice'
                    });
                    gasPrice = gasPriceHex;
                } catch (e) {
                    // Fallback: Sử dụng gas price mặc định
                    // Testnet thường có gas price thấp hơn
                    const isTestnet = chainId === '0xaa36a7' || chainId === '0x5'; // Sepolia hoặc Goerli
                    gasPrice = isTestnet ? '0x3b9aca00' : '0x4a817c800'; // 1 gwei (testnet) hoặc 20 gwei (mainnet)
                }
            }
            
            // Estimate gas limit (nếu không được chỉ định)
            let gasLimit = options.gas || options.gasLimit;
            if (!gasLimit) {
                try {
                    const estimatedGas = await this.provider.request({
                        method: 'eth_estimateGas',
                        params: [{
                            from: address,
                            to: to,
                            value: amountWei
                        }]
                    });
                    gasLimit = estimatedGas;
                } catch (e) {
                    // Fallback: Sử dụng gas limit mặc định cho transfer ETH (21000)
                    gasLimit = '0x5208';
                }
            }
            
            // Gửi transaction
            const txHash = await this.provider.request({
                method: 'eth_sendTransaction',
                params: [{
                    from: address,
                    to: to,
                    value: amountWei,
                    gas: gasLimit,
                    gasPrice: gasPrice,
                    chainId: chainId
                }]
            });
            
            // Đảm bảo transaction hash hợp lệ
            if (!txHash || !txHash.startsWith('0x') || txHash.length !== 66) {
                throw new Error('Transaction hash không hợp lệ: ' + txHash);
            }
            
            console.log('Transaction sent:', {
                hash: txHash,
                from: address,
                to: to,
                amount: amount,
                amountWei: amountWei,
                chainId: chainId
            });
            
            return txHash;
        } catch (error) {
            console.error('Send transaction error:', error);
            
            // Xử lý lỗi cụ thể
            if (error.code === 4001) {
                throw new Error('Người dùng đã từ chối transaction.');
            } else if (error.code === -32602) {
                throw new Error('Tham số transaction không hợp lệ.');
            } else if (error.code === -32603) {
                throw new Error('Lỗi nội bộ của MetaMask.');
            } else if (error.message) {
                throw error;
            } else {
                throw new Error('Lỗi không xác định khi gửi transaction: ' + JSON.stringify(error));
            }
        }
    }
    
    /**
     * Validate địa chỉ Ethereum
     * @param {string} address
     * @returns {boolean}
     */
    isValidAddress(address) {
        return /^0x[a-fA-F0-9]{40}$/.test(address);
    }
    
    /**
     * Convert ETH sang Wei
     * @param {string|number} ethAmount
     * @returns {string} Wei (hex)
     */
    ethToWei(ethAmount) {
        const wei = BigInt(Math.floor(parseFloat(ethAmount) * 1e18));
        return '0x' + wei.toString(16);
    }
    
    /**
     * Lắng nghe sự kiện thay đổi tài khoản
     */
    onAccountsChanged(callback) {
        if (this.provider) {
            this.provider.on('accountsChanged', callback);
        }
    }
    
    /**
     * Lắng nghe sự kiện thay đổi network
     */
    onChainChanged(callback) {
        if (this.provider) {
            this.provider.on('chainChanged', callback);
        }
    }
}

// Tạo instance global
const metaMask = new MetaMask();

// Định nghĩa function ngay lập tức (trước khi được gọi)
// Hàm helper để đăng nhập bằng MetaMask
// Đảm bảo function được định nghĩa trong global scope
window.loginWithMetaMask = async function() {
    try {
        const loginBtn = document.getElementById('metamask-login-btn');
        if (loginBtn) {
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kết nối...';
        }
        
        // Kết nối MetaMask
        const address = await metaMask.connect();
        
        // Lấy nonce từ server
        const nonceResponse = await fetch(SITE_URL + '/user/metamaskNonce', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ address: address })
        });
        
        // Kiểm tra response
        if (!nonceResponse.ok) {
            const errorText = await nonceResponse.text();
            throw new Error('HTTP error! status: ' + nonceResponse.status + ' - ' + errorText.substring(0, 100));
        }
        
        // Kiểm tra content type
        const contentType = nonceResponse.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await nonceResponse.text();
            console.error('Non-JSON response:', text);
            throw new Error('Server trả về dữ liệu không phải JSON. Có thể do lỗi PHP.');
        }
        
        const nonceData = await nonceResponse.json();
        
        if (!nonceData.success) {
            throw new Error(nonceData.message || 'Không thể lấy nonce từ server.');
        }
        
        // Tạo message để ký
        const message = nonceData.message;
        
        // Ký message
        const signed = await metaMask.signMessage(message, address);
        
        // Gửi signature lên server để xác thực
        const loginResponse = await fetch(SITE_URL + '/user/metamaskLogin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                address: signed.address,
                message: signed.message,
                signature: signed.signature
            })
        });
        
        // Kiểm tra response
        if (!loginResponse.ok) {
            const errorText = await loginResponse.text();
            throw new Error('HTTP error! status: ' + loginResponse.status + ' - ' + errorText.substring(0, 100));
        }
        
        // Kiểm tra content type
        const loginContentType = loginResponse.headers.get('content-type');
        if (!loginContentType || !loginContentType.includes('application/json')) {
            const text = await loginResponse.text();
            console.error('Non-JSON response:', text);
            throw new Error('Server trả về dữ liệu không phải JSON. Có thể do lỗi PHP. Kiểm tra console để xem chi tiết.');
        }
        
        const loginData = await loginResponse.json();
        
        if (loginData.success) {
            // Đăng nhập thành công, redirect
            window.location.href = loginData.redirect || SITE_URL;
        } else {
            throw new Error(loginData.message || 'Đăng nhập thất bại.');
        }
    } catch (error) {
        console.error('Login error:', error);
        alert('Lỗi: ' + error.message);
        
        const loginBtn = document.getElementById('metamask-login-btn');
        if (loginBtn) {
            loginBtn.disabled = false;
            loginBtn.innerHTML = '<i class="fab fa-ethereum"></i> Đăng nhập với MetaMask';
        }
    }
}

// Hàm helper để thanh toán bằng MetaMask
// Đảm bảo function được định nghĩa trong global scope ngay từ đầu
window.payWithMetaMask = async function(bookingId, amount, bookingType = 'tour') {
    try {
        const payBtn = document.getElementById('metamask-pay-btn');
        if (payBtn) {
            payBtn.disabled = true;
            payBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
        }
        
        // Kiểm tra test mode
        const isTestMode = window.METAMASK_TEST_MODE === 'true' || window.METAMASK_TEST_MODE === true;
        
        // Kiểm tra đã kết nối ví chưa
        let address = null;
        if (!isTestMode) {
            address = await metaMask.getAccount();
            if (!address) {
                // Nếu chưa kết nối, yêu cầu kết nối
                address = await metaMask.connect();
            }
        } else {
            // Test mode: Sử dụng địa chỉ giả
            address = '0x' + '1'.repeat(40);
        }
        
        // Lấy địa chỉ ví nhận tiền từ server
        const paymentInfoResponse = await fetch(SITE_URL + '/payment/metamaskInfo', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                booking_id: bookingId,
                booking_type: bookingType
            })
        });
        
        const paymentInfo = await paymentInfoResponse.json();
        
        if (!paymentInfo.success) {
            throw new Error(paymentInfo.message || 'Không thể lấy thông tin thanh toán.');
        }
        
        // Convert VND sang ETH
        const ethAmount = paymentInfo.eth_amount;
        
        // Xác nhận thanh toán
        let confirmMessage = `Bạn có chắc chắn muốn thanh toán?\n\n` +
            `Số tiền: ${paymentInfo.amount_vnd.toLocaleString('vi-VN')} VND\n` +
            `Tương đương: ${ethAmount} ETH\n\n`;
        
        if (isTestMode) {
            confirmMessage += `🧪 CHẾ ĐỘ TEST - Không cần ETH thật\n` +
                `Địa chỉ nhận: ${paymentInfo.receiver_address}\n\n` +
                `Lưu ý: Đây là chế độ test, không cần gửi ETH thật.`;
        } else {
            confirmMessage += `Địa chỉ nhận: ${paymentInfo.receiver_address}\n\n` +
                `Lưu ý: Đảm bảo bạn đang ở mạng Testnet (Sepolia/Goerli) để test.`;
        }
        
        const confirmResult = confirm(confirmMessage);
        
        if (!confirmResult) {
            if (payBtn) {
                payBtn.disabled = false;
                payBtn.innerHTML = '<i class="fab fa-ethereum"></i> Thanh toán bằng MetaMask';
            }
            return;
        }
        
        // Gửi transaction
        let txHash;
        if (isTestMode) {
            // Test mode: Tạo fake transaction hash
            txHash = '0x' + Array.from({length: 64}, () => Math.floor(Math.random() * 16).toString(16)).join('');
            console.log('🧪 TEST MODE: Simulating transaction:', txHash);
            console.log('🧪 TEST MODE: Amount would be:', ethAmount, 'ETH');
        } else {
            // Production: Gửi transaction thật trên blockchain
            try {
                console.log('Sending real blockchain transaction...');
                console.log('Receiver:', paymentInfo.receiver_address);
                console.log('Amount:', ethAmount, 'ETH');
                
                txHash = await metaMask.sendTransaction(
                    paymentInfo.receiver_address,
                    ethAmount.toString()
                );
                
                console.log('✅ Transaction sent successfully:', txHash);
                
                // Hiển thị link Etherscan nếu có thể
                const chainId = await metaMask.provider.request({ method: 'eth_chainId' });
                let explorerUrl = '';
                if (chainId === '0xaa36a7') {
                    // Sepolia testnet
                    explorerUrl = `https://sepolia.etherscan.io/tx/${txHash}`;
                } else if (chainId === '0x1') {
                    // Mainnet
                    explorerUrl = `https://etherscan.io/tx/${txHash}`;
                } else if (chainId === '0x5') {
                    // Goerli testnet
                    explorerUrl = `https://goerli.etherscan.io/tx/${txHash}`;
                }
                
                if (explorerUrl) {
                    console.log('View transaction on Etherscan:', explorerUrl);
                }
            } catch (error) {
                console.error('Transaction error:', error);
                throw error;
            }
        }
        
        // Gửi transaction hash lên server
        const confirmResponse = await fetch(SITE_URL + '/payment/metamaskConfirm', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                booking_id: bookingId,
                booking_type: bookingType,
                tx_hash: txHash,
                from_address: address,
                test_mode: isTestMode
            })
        });
        
        const confirmData = await confirmResponse.json();
        
        if (confirmData.success) {
            alert('Thanh toán thành công! Transaction hash: ' + txHash);
            window.location.href = confirmData.redirect || SITE_URL;
        } else {
            throw new Error(confirmData.message || 'Xác nhận thanh toán thất bại.');
        }
    } catch (error) {
        console.error('Payment error:', error);
        alert('Lỗi: ' + error.message);
        
        const payBtn = document.getElementById('metamask-pay-btn');
        if (payBtn) {
            payBtn.disabled = false;
            payBtn.innerHTML = '<i class="fab fa-ethereum"></i> Thanh toán bằng MetaMask';
        }
    }
};

// Đảm bảo function có thể gọi trực tiếp (backward compatibility)
if (typeof loginWithMetaMask === 'undefined') {
    var loginWithMetaMask = window.loginWithMetaMask;
}

// Đảm bảo payWithMetaMask cũng có thể gọi trực tiếp (backward compatibility)
if (typeof payWithMetaMask === 'undefined') {
    var payWithMetaMask = window.payWithMetaMask;
}

