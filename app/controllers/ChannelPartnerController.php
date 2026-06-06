<?php
/**
 * ChannelPartner Controller
 */

require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../models/ChannelPartner.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/License.php';
require_once __DIR__ . '/../models/Commission.php';

class ChannelPartnerController {
    private $authController;
    private $channelPartnerModel;
    private $userModel;
    private $licenseModel;
    private $commissionModel;
    
    public function __construct() {
        $this->authController = new AuthController();
        $this->channelPartnerModel = new ChannelPartner();
        $this->userModel = new User();
        $this->licenseModel = new License();
        $this->commissionModel = new Commission();
    }
    
    public function index() {
        $this->authController->requireAdminOrFinance();
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $status = $_GET['status'] ?? null;
        
        $partners = $this->channelPartnerModel->findAll($perPage, $offset, $status);
        $total = $this->channelPartnerModel->count($status);
        $totalPages = ceil($total / $perPage);
        
        require_once __DIR__ . '/../views/channel_partners/index.php';
    }
    
    public function create() {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? null;
            $companyName = $_POST['company_name'] ?? '';
            $contactName = $_POST['contact_name'] ?? null;
            $contactPhone = $_POST['contact_phone'] ?? null;
            $commissionRate = $_POST['commission_rate'] ?? 10.00;
            $bankAccount = $_POST['bank_account'] ?? null;
            $bankName = $_POST['bank_name'] ?? null;
            $taxId = $_POST['tax_id'] ?? null;
            
            if (empty($userId) || empty($companyName)) {
                $_SESSION['error'] = '用户和公司名称是必填项';
                header('Location: /channel_partners/create');
                exit;
            }
            
            try {
                $this->userModel->update($userId, ['role' => 'channel_partner']);
                
                $this->channelPartnerModel->create([
                    'user_id' => $userId,
                    'company_name' => $companyName,
                    'contact_name' => $contactName,
                    'contact_phone' => $contactPhone,
                    'commission_rate' => $commissionRate,
                    'bank_account' => $bankAccount,
                    'bank_name' => $bankName,
                    'tax_id' => $taxId,
                    'status' => 'active'
                ]);
                
                $_SESSION['success'] = '渠道商创建成功';
                header('Location: /channel_partners');
                exit;
            } catch (Exception $e) {
                error_log("ChannelPartner creation error: " . $e->getMessage());
                $_SESSION['error'] = '创建渠道商失败，请重试';
                header('Location: /channel_partners/create');
                exit;
            }
        }
        
        $users = $this->userModel->findAll(1000, 0, 'user');
        require_once __DIR__ . '/../views/channel_partners/create.php';
    }
    
    public function view() {
        $this->authController->requireAuth();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '渠道商ID是必填项';
            header('Location: /channel_partners');
            exit;
        }
        
        $partner = $this->channelPartnerModel->findById($id);
        if (!$partner) {
            $_SESSION['error'] = '渠道商不存在';
            header('Location: /channel_partners');
            exit;
        }
        
        if ($this->authController->isChannelPartner() && $partner['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = '访问被拒绝';
            header('Location: /dashboard');
            exit;
        }
        
        $licenses = $this->licenseModel->findByChannelPartnerId($partner['user_id'], 10, 0);
        $commissions = $this->commissionModel->findByChannelPartnerId($partner['user_id'], 10, 0);
        
        $totalCommission = $this->commissionModel->sumCommissionAmount(null, null, null, $partner['user_id']);
        $pendingCommission = $this->commissionModel->sumCommissionAmount('pending', null, null, $partner['user_id']);
        $settledCommission = $this->commissionModel->sumCommissionAmount('settled', null, null, $partner['user_id']);
        
        require_once __DIR__ . '/../views/channel_partners/view.php';
    }
    
    public function update() {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /channel_partners');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '渠道商ID是必填项';
            header('Location: /channel_partners');
            exit;
        }
        
        $partner = $this->channelPartnerModel->findById($id);
        if (!$partner) {
            $_SESSION['error'] = '渠道商不存在';
            header('Location: /channel_partners');
            exit;
        }
        
        try {
            $data = [];
            if (isset($_POST['company_name'])) {
                $data['company_name'] = $_POST['company_name'];
            }
            if (isset($_POST['contact_name'])) {
                $data['contact_name'] = $_POST['contact_name'];
            }
            if (isset($_POST['contact_phone'])) {
                $data['contact_phone'] = $_POST['contact_phone'];
            }
            if (isset($_POST['commission_rate'])) {
                $data['commission_rate'] = $_POST['commission_rate'];
            }
            if (isset($_POST['bank_account'])) {
                $data['bank_account'] = $_POST['bank_account'];
            }
            if (isset($_POST['bank_name'])) {
                $data['bank_name'] = $_POST['bank_name'];
            }
            if (isset($_POST['tax_id'])) {
                $data['tax_id'] = $_POST['tax_id'];
            }
            if (isset($_POST['status'])) {
                $data['status'] = $_POST['status'];
            }
            
            $this->channelPartnerModel->update($id, $data);
            $_SESSION['success'] = '渠道商更新成功';
            header('Location: /channel_partners/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("ChannelPartner update error: " . $e->getMessage());
            $_SESSION['error'] = '更新渠道商失败，请重试';
            header('Location: /channel_partners/view?id=' . $id);
            exit;
        }
    }
    
    public function customers() {
        $this->authController->requireChannelPartner();
        
        $partnerId = $_SESSION['user_id'];
        
        if ($this->authController->isAdmin()) {
            $partnerId = $_GET['partner_id'] ?? $partnerId;
        }
        
        $search = $_GET['search'] ?? null;
        $status = $_GET['status'] ?? null;
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $licenses = $this->licenseModel->findByChannelPartnerId($partnerId, 1000, 0);
        
        $customers = [];
        $customerLicenses = [];
        $totalAmount = 0;
        $totalCommission = 0;
        $totalLicenses = count($licenses);
        
        foreach ($licenses as $lic) {
            if ($status && $lic['status'] !== $status) {
                continue;
            }
            
            $matchSearch = true;
            if ($search) {
                $searchLower = strtolower($search);
                $nameMatch = stripos($lic['customer_name'] ?? '', $searchLower) !== false;
                $emailMatch = stripos($lic['customer_email'] ?? '', $searchLower) !== false;
                $companyMatch = stripos($lic['customer_company'] ?? '', $searchLower) !== false;
                $matchSearch = $nameMatch || $emailMatch || $companyMatch;
            }
            
            if (!$matchSearch) {
                continue;
            }
            
            $customerEmail = $lic['customer_email'] ?? $lic['email'];
            $customerName = $lic['customer_name'] ?? $lic['username'];
            
            if (!isset($customers[$customerEmail])) {
                $customers[$customerEmail] = [
                    'id' => md5($customerEmail),
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'customer_company' => $lic['customer_company'] ?? '',
                    'license_count' => 0,
                    'total_amount' => 0,
                    'total_commission' => 0,
                    'first_order_at' => $lic['created_at']
                ];
                $customerLicenses[md5($customerEmail)] = [];
            }
            
            $comm = $this->commissionModel->findByLicenseId($lic['id']);
            $commAmount = 0;
            foreach ($comm as $c) {
                $commAmount += $c['commission_amount'] ?? 0;
            }
            
            $customers[$customerEmail]['license_count']++;
            $customers[$customerEmail]['total_amount'] += $lic['final_amount'];
            $customers[$customerEmail]['total_commission'] += $commAmount;
            if (strtotime($lic['created_at']) < strtotime($customers[$customerEmail]['first_order_at'])) {
                $customers[$customerEmail]['first_order_at'] = $lic['created_at'];
            }
            
            $lic['commission_amount'] = $commAmount;
            $customerLicenses[md5($customerEmail)][] = $lic;
            
            $totalAmount += $lic['final_amount'];
            $totalCommission += $commAmount;
        }
        
        $totalCustomers = count($customers);
        
        $partner = $this->channelPartnerModel->findByUserId($partnerId);
        
        require_once __DIR__ . '/../views/channel_partners/customers.php';
    }
    
    public function myProfile() {
        $this->authController->requireChannelPartner();
        
        $userId = $_SESSION['user_id'];
        $partner = $this->channelPartnerModel->findByUserId($userId);
        
        if (!$partner) {
            $_SESSION['error'] = '渠道商资料不存在';
            header('Location: /dashboard');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [];
                if (isset($_POST['contact_name'])) {
                    $data['contact_name'] = $_POST['contact_name'];
                }
                if (isset($_POST['contact_phone'])) {
                    $data['contact_phone'] = $_POST['contact_phone'];
                }
                if (isset($_POST['bank_account'])) {
                    $data['bank_account'] = $_POST['bank_account'];
                }
                if (isset($_POST['bank_name'])) {
                    $data['bank_name'] = $_POST['bank_name'];
                }
                if (isset($_POST['tax_id'])) {
                    $data['tax_id'] = $_POST['tax_id'];
                }
                
                $this->channelPartnerModel->update($partner['id'], $data);
                $_SESSION['success'] = '资料更新成功';
                header('Location: /channel_partners/profile');
                exit;
            } catch (Exception $e) {
                error_log("ChannelPartner profile update error: " . $e->getMessage());
                $_SESSION['error'] = '更新失败，请重试';
                header('Location: /channel_partners/profile');
                exit;
            }
        }
        
        require_once __DIR__ . '/../views/channel_partners/profile.php';
    }
    
    public function delete() {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /channel_partners');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '渠道商ID是必填项';
            header('Location: /channel_partners');
            exit;
        }
        
        try {
            $partner = $this->channelPartnerModel->findById($id);
            $this->channelPartnerModel->delete($id);
            
            if ($partner) {
                $this->userModel->update($partner['user_id'], ['role' => 'user']);
            }
            
            $_SESSION['success'] = '渠道商删除成功';
            header('Location: /channel_partners');
            exit;
        } catch (Exception $e) {
            error_log("ChannelPartner deletion error: " . $e->getMessage());
            $_SESSION['error'] = '删除渠道商失败，请重试';
            header('Location: /channel_partners');
            exit;
        }
    }
}
