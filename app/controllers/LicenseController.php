<?php
/**
 * License Controller
 */

require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../models/License.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ChannelPartner.php';
require_once __DIR__ . '/../models/Commission.php';

class LicenseController {
    private $authController;
    private $licenseModel;
    private $userModel;
    private $channelPartnerModel;
    private $commissionModel;
    
    public function __construct() {
        $this->authController = new AuthController();
        $this->licenseModel = new License();
        $this->userModel = new User();
        $this->channelPartnerModel = new ChannelPartner();
        $this->commissionModel = new Commission();
    }
    
    public function create() {
        $this->authController->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productName = $_POST['product_name'] ?? '';
            $userId = $_POST['user_id'] ?? $_SESSION['user_id'];
            $status = $_POST['status'] ?? 'active';
            $expiresAt = $_POST['expires_at'] ?? null;
            $channelPartnerId = $_POST['channel_partner_id'] ?? null;
            $originalAmount = $_POST['original_amount'] ?? 0;
            $discountRate = $_POST['discount_rate'] ?? 0;
            $customerOwnerId = $_POST['customer_owner_id'] ?? null;
            $isRenewal = isset($_POST['is_renewal']) ? 1 : 0;
            $renewalAmount = $_POST['renewal_amount'] ?? 0;
            
            if (empty($productName)) {
                $_SESSION['error'] = '产品名称是必填项';
                header('Location: /licenses/create');
                exit;
            }
            
            if ($userId != $_SESSION['user_id'] && !$this->authController->isAdmin()) {
                $_SESSION['error'] = '访问被拒绝';
                header('Location: /dashboard');
                exit;
            }
            
            if (!empty($channelPartnerId) && !$this->authController->isAdmin() && !$this->authController->isFinance()) {
                $channelPartnerId = null;
            }
            
            try {
                $licenseId = $this->licenseModel->create([
                    'user_id' => $userId,
                    'product_name' => $productName,
                    'status' => $status,
                    'expires_at' => $expiresAt ?: null,
                    'channel_partner_id' => $channelPartnerId,
                    'original_amount' => $originalAmount,
                    'discount_rate' => $discountRate,
                    'is_renewal' => $isRenewal,
                    'renewal_amount' => $renewalAmount,
                    'customer_owner_id' => $customerOwnerId
                ]);
                
                $_SESSION['success'] = '许可证创建成功';
                header('Location: /licenses/view?id=' . $licenseId);
                exit;
            } catch (Exception $e) {
                error_log("License creation error: " . $e->getMessage());
                $_SESSION['error'] = '创建许可证失败: ' . $e->getMessage();
                header('Location: /licenses/create');
                exit;
            }
        }
        
        $users = [];
        $channelPartners = [];
        if ($this->authController->isAdmin()) {
            $users = $this->userModel->findAll(1000, 0);
            $channelPartners = $this->channelPartnerModel->findAll(1000, 0, 'active');
        }
        
        require_once __DIR__ . '/../views/licenses/create.php';
    }
    
    public function view() {
        $this->authController->requireAuth();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '许可证ID是必填项';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $license = $this->licenseModel->findById($id);
        if (!$license) {
            $_SESSION['error'] = '许可证不存在';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $canView = false;
        if ($license['user_id'] == $_SESSION['user_id']) {
            $canView = true;
        } elseif ($this->authController->isAdmin() || $this->authController->isFinance()) {
            $canView = true;
        } elseif ($this->authController->isChannelPartner()) {
            $channelPartner = $this->channelPartnerModel->findByUserId($_SESSION['user_id']);
            if ($channelPartner && $license['channel_partner_id'] == $channelPartner['id']) {
                $canView = true;
            }
        }
        
        if (!$canView) {
            $_SESSION['error'] = '访问被拒绝';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $commissions = $this->commissionModel->findByLicenseId($id);
        $channelPartner = null;
        if ($license['channel_partner_id']) {
            $channelPartner = $this->channelPartnerModel->findById($license['channel_partner_id']);
        }
        $customerOwner = null;
        if ($license['customer_owner_id']) {
            $customerOwner = $this->userModel->findById($license['customer_owner_id']);
        }
        $licenseUser = $this->userModel->findById($license['user_id']);
        
        require_once __DIR__ . '/../views/licenses/view.php';
    }
    
    public function update() {
        $this->authController->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '许可证ID是必填项';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $license = $this->licenseModel->findById($id);
        if (!$license) {
            $_SESSION['error'] = '许可证不存在';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        if (!$this->authController->isAdmin() && !$this->authController->isFinance()) {
            $_SESSION['error'] = '访问被拒绝，需要管理员或财务权限';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        try {
            $data = [];
            if (isset($_POST['product_name'])) {
                $data['product_name'] = $_POST['product_name'];
            }
            if (isset($_POST['status'])) {
                $data['status'] = $_POST['status'];
            }
            if (isset($_POST['expires_at'])) {
                $data['expires_at'] = $_POST['expires_at'] ?: null;
            }
            if (isset($_POST['user_id'])) {
                $data['user_id'] = $_POST['user_id'];
            }
            if (isset($_POST['channel_partner_id'])) {
                $data['channel_partner_id'] = $_POST['channel_partner_id'] ?: null;
            }
            if (isset($_POST['original_amount'])) {
                $data['original_amount'] = $_POST['original_amount'];
            }
            if (isset($_POST['discount_rate'])) {
                $data['discount_rate'] = $_POST['discount_rate'];
            }
            if (isset($_POST['final_amount'])) {
                $data['final_amount'] = $_POST['final_amount'];
            }
            if (isset($_POST['customer_owner_id'])) {
                $data['customer_owner_id'] = $_POST['customer_owner_id'] ?: null;
            }
            
            $this->licenseModel->update($id, $data);
            $_SESSION['success'] = '许可证更新成功';
            header('Location: /licenses/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("License update error: " . $e->getMessage());
            $_SESSION['error'] = '更新许可证失败，请重试';
            header('Location: /licenses/view?id=' . $id);
            exit;
        }
    }
    
    public function refund() {
        $this->authController->requireAdminOrFinance();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $refundAmount = $_POST['refund_amount'] ?? 0;
        $reason = $_POST['reason'] ?? '';
        
        if (!$id || empty($refundAmount)) {
            $_SESSION['error'] = '许可证ID和退款金额是必填项';
            header('Location: /licenses/view?id=' . $id);
            exit;
        }
        
        try {
            $this->licenseModel->processRefund($id, $refundAmount, $reason);
            $_SESSION['success'] = '退款处理成功，佣金已相应调整';
            header('Location: /licenses/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("License refund error: " . $e->getMessage());
            $_SESSION['error'] = '退款处理失败: ' . $e->getMessage();
            header('Location: /licenses/view?id=' . $id);
            exit;
        }
    }
    
    public function renewal() {
        $this->authController->requireAdminOrFinance();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $renewalAmount = $_POST['renewal_amount'] ?? 0;
        $newExpiresAt = $_POST['new_expires_at'] ?? null;
        
        if (!$id || empty($renewalAmount) || empty($newExpiresAt)) {
            $_SESSION['error'] = '许可证ID、续费金额和新到期日是必填项';
            header('Location: /licenses/view?id=' . $id);
            exit;
        }
        
        try {
            $this->licenseModel->processRenewal($id, $renewalAmount, $newExpiresAt);
            $_SESSION['success'] = '续费处理成功，佣金已生成';
            header('Location: /licenses/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("License renewal error: " . $e->getMessage());
            $_SESSION['error'] = '续费处理失败: ' . $e->getMessage();
            header('Location: /licenses/view?id=' . $id);
            exit;
        }
    }
    
    public function delete() {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /dashboard/licenses');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '许可证ID是必填项';
            header('Location: /dashboard/licenses');
            exit;
        }
        
        try {
            $this->licenseModel->delete($id);
            $_SESSION['success'] = '许可证删除成功';
            header('Location: /dashboard/licenses');
            exit;
        } catch (Exception $e) {
            error_log("License deletion error: " . $e->getMessage());
            $_SESSION['error'] = '删除许可证失败，请重试';
            header('Location: /dashboard/licenses');
            exit;
        }
    }
}
