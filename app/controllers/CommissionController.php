<?php
/**
 * Commission Controller
 */

require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../models/Commission.php';
require_once __DIR__ . '/../models/ChannelPartner.php';

class CommissionController {
    private $authController;
    private $commissionModel;
    private $channelPartnerModel;
    
    public function __construct() {
        $this->authController = new AuthController();
        $this->commissionModel = new Commission();
        $this->channelPartnerModel = new ChannelPartner();
    }
    
    public function index() {
        $this->authController->requireAuth();
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $status = $_GET['status'] ?? null;
        $periodYear = $_GET['period_year'] ?? null;
        $periodMonth = $_GET['period_month'] ?? null;
        $channelPartnerId = null;
        
        if ($this->authController->isChannelPartner()) {
            $channelPartnerId = $_SESSION['user_id'];
        } else {
            $channelPartnerId = $_GET['channel_partner_id'] ?? null;
        }
        
        $commissions = $this->commissionModel->findAll($perPage, $offset, $status, $periodYear, $periodMonth, $channelPartnerId);
        $total = $this->commissionModel->count($status, $periodYear, $periodMonth, $channelPartnerId);
        $totalPages = ceil($total / $perPage);
        
        $totalAmount = $this->commissionModel->sumCommissionAmount($status, $periodYear, $periodMonth, $channelPartnerId);
        
        $partners = [];
        if (!$this->authController->isChannelPartner()) {
            $partners = $this->channelPartnerModel->findAll(1000, 0, 'active');
        }
        
        require_once __DIR__ . '/../views/commissions/index.php';
    }
    
    public function view() {
        $this->authController->requireAuth();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '佣金记录ID是必填项';
            header('Location: /commissions');
            exit;
        }
        
        $commission = $this->commissionModel->findById($id);
        if (!$commission) {
            $_SESSION['error'] = '佣金记录不存在';
            header('Location: /commissions');
            exit;
        }
        
        if ($this->authController->isChannelPartner() && $commission['channel_partner_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = '访问被拒绝';
            header('Location: /commissions');
            exit;
        }
        
        require_once __DIR__ . '/../views/commissions/view.php';
    }
    
    public function myCommissions() {
        $this->authController->requireChannelPartner();
        
        $partnerId = $_SESSION['user_id'];
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $status = $_GET['status'] ?? null;
        $periodYear = $_GET['period_year'] ?? null;
        $periodMonth = $_GET['period_month'] ?? null;
        
        $commissions = $this->commissionModel->findByChannelPartnerId($partnerId, $perPage, $offset, $status, $periodYear, $periodMonth);
        $total = $this->commissionModel->count($status, $periodYear, $periodMonth, $partnerId);
        $totalPages = ceil($total / $perPage);
        
        $totalAmount = $this->commissionModel->sumCommissionAmount($status, $periodYear, $periodMonth, $partnerId);
        $pendingAmount = $this->commissionModel->sumCommissionAmount('pending', null, null, $partnerId);
        $settledAmount = $this->commissionModel->sumCommissionAmount('settled', null, null, $partnerId);
        
        $partner = $this->channelPartnerModel->findByUserId($partnerId);
        
        require_once __DIR__ . '/../views/commissions/my.php';
    }
    
    public function pending() {
        $this->authController->requireAuth();
        
        $channelPartnerId = null;
        if ($this->authController->isChannelPartner()) {
            $channelPartnerId = $_SESSION['user_id'];
        } else {
            $channelPartnerId = $_GET['channel_partner_id'] ?? null;
        }
        
        $periodYear = $_GET['period_year'] ?? null;
        $periodMonth = $_GET['period_month'] ?? null;
        
        $commissions = $this->commissionModel->findPendingCommissions($channelPartnerId, $periodYear, $periodMonth);
        
        $totalAmount = 0;
        foreach ($commissions as $comm) {
            $totalAmount += $comm['commission_amount'];
        }
        
        require_once __DIR__ . '/../views/commissions/pending.php';
    }
}
