<?php
/**
 * Dashboard Controller
 */

require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/License.php';
require_once __DIR__ . '/../models/Commission.php';
require_once __DIR__ . '/../models/Settlement.php';
require_once __DIR__ . '/../models/ChannelPartner.php';

class DashboardController {
    private $authController;
    private $userModel;
    private $licenseModel;
    private $commissionModel;
    private $settlementModel;
    private $channelPartnerModel;
    
    public function __construct() {
        $this->authController = new AuthController();
        $this->userModel = new User();
        $this->licenseModel = new License();
        $this->commissionModel = new Commission();
        $this->settlementModel = new Settlement();
        $this->channelPartnerModel = new ChannelPartner();
    }
    
    public function index() {
        $this->authController->requireAuth();
        
        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];
        
        $stats = [];
        
        if ($this->authController->isChannelPartner()) {
            $stats = [
                'my_customers' => $this->licenseModel->countByChannelPartnerId($userId),
                'total_commission' => $this->commissionModel->sumCommissionAmount(null, null, null, $userId),
                'pending_commission' => $this->commissionModel->sumCommissionAmount('pending', null, null, $userId),
                'settled_commission' => $this->commissionModel->sumCommissionAmount('settled', null, null, $userId),
                'pending_settlements' => $this->settlementModel->count('pending', null, null, $userId)
            ];
            $recentLicenses = $this->licenseModel->findByChannelPartnerId($userId, 10, 0);
        } elseif ($this->authController->isFinance() || $this->authController->isAdmin()) {
            $stats = [
                'total_licenses' => $this->licenseModel->count(),
                'active_licenses' => $this->licenseModel->countByStatus('active'),
                'total_users' => $this->userModel->count(),
                'total_channel_partners' => $this->channelPartnerModel->count('active'),
                'total_commission' => $this->commissionModel->sumCommissionAmount(),
                'pending_settlements' => $this->settlementModel->count('pending'),
                'pending_commissions' => $this->commissionModel->count('pending')
            ];
            $recentLicenses = $this->licenseModel->findAll(10, 0);
        } else {
            $stats = [
                'my_licenses' => $this->licenseModel->countByUserId($userId),
                'active_licenses' => $this->licenseModel->countByStatus('active'),
            ];
            $recentLicenses = $this->licenseModel->findByUserId($userId, 10, 0);
        }
        
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
    
    public function licenses() {
        $this->authController->requireAuth();
        
        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        if ($this->authController->isAdmin() || $this->authController->isFinance()) {
            $licenses = $this->licenseModel->findAll($limit, $offset);
            $total = $this->licenseModel->count();
        } elseif ($this->authController->isChannelPartner()) {
            $licenses = $this->licenseModel->findByChannelPartnerId($userId, $limit, $offset);
            $total = $this->licenseModel->countByChannelPartnerId($userId);
        } else {
            $licenses = $this->licenseModel->findByUserId($userId, $limit, $offset);
            $total = $this->licenseModel->countByUserId($userId);
        }
        
        $totalPages = ceil($total / $limit);
        
        require_once __DIR__ . '/../views/dashboard/licenses.php';
    }
    
    public function users() {
        $this->authController->requireAdmin();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $users = $this->userModel->findAll($limit, $offset);
        $total = $this->userModel->count();
        $totalPages = ceil($total / $limit);
        
        require_once __DIR__ . '/../views/dashboard/users.php';
    }
}
