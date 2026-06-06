<?php
/**
 * Settlement Controller
 */

require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../models/Settlement.php';
require_once __DIR__ . '/../models/ChannelPartner.php';

class SettlementController {
    private $authController;
    private $settlementModel;
    private $channelPartnerModel;
    
    public function __construct() {
        $this->authController = new AuthController();
        $this->settlementModel = new Settlement();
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
        
        $settlements = $this->settlementModel->findAll($perPage, $offset, $status, $periodYear, $periodMonth, $channelPartnerId);
        $total = $this->settlementModel->count($status, $periodYear, $periodMonth, $channelPartnerId);
        $totalPages = ceil($total / $perPage);
        
        $totalAmount = 0;
        $totalCommission = 0;
        foreach ($settlements as $s) {
            $totalAmount += $s['final_amount'];
            $totalCommission += $s['total_commission'];
        }
        
        $partners = [];
        if (!$this->authController->isChannelPartner()) {
            $partners = $this->channelPartnerModel->findAll(1000, 0, 'active');
        }

        $pendingCount = $this->settlementModel->count('pending', null, null, $channelPartnerId);
        
        require_once __DIR__ . '/../views/settlements/index.php';
    }
    
    public function view() {
        $this->authController->requireAuth();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '结算单ID是必填项';
            header('Location: /settlements');
            exit;
        }
        
        $settlement = $this->settlementModel->findById($id);
        if (!$settlement) {
            $_SESSION['error'] = '结算单不存在';
            header('Location: /settlements');
            exit;
        }
        
        if ($this->authController->isChannelPartner() && $settlement['channel_partner_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = '访问被拒绝';
            header('Location: /settlements');
            exit;
        }
        
        $commissions = $this->settlementModel->getCommissions($id);
        $adjustments = $this->settlementModel->getAdjustments($id);
        
        require_once __DIR__ . '/../views/settlements/view.php';
    }
    
    public function generate() {
        $this->authController->requireAdminOrFinance();

        $commissionModel = new Commission();

        $year = isset($_POST['year']) ? (int)$_POST['year'] : date('Y');
        $month = isset($_POST['month']) ? (int)$_POST['month'] : date('n');

        $pendingCommissions = $commissionModel->findPendingCommissions(null, $year, $month);
        $pendingSummary = null;

        if (!empty($pendingCommissions)) {
            $partnerGroups = [];
            foreach ($pendingCommissions as $c) {
                $partnerId = $c['channel_partner_id'];
                if (!isset($partnerGroups[$partnerId])) {
                    $partnerGroups[$partnerId] = [
                        'company_name' => $c['partner_name'] ?? '渠道商#' . $partnerId,
                        'commission_count' => 0,
                        'total_amount' => 0
                    ];
                }
                $partnerGroups[$partnerId]['commission_count']++;
                $partnerGroups[$partnerId]['total_amount'] += $c['commission_amount'];
            }

            $totalCommission = 0;
            foreach ($partnerGroups as $g) {
                $totalCommission += $g['total_amount'];
            }

            $pendingSummary = [
                'partner_count' => count($partnerGroups),
                'commission_count' => count($pendingCommissions),
                'total_amount' => $totalCommission,
                'partners' => array_values($partnerGroups)
            ];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $result = $this->settlementModel->generateMonthlySettlements($year, $month);

                if (empty($result['settlements'])) {
                    $_SESSION['error'] = $result['message'] ?? '没有待结算的佣金记录';
                    header('Location: /settlements');
                    exit;
                }

                $_SESSION['success'] = $result['message'] ?? ('成功生成 ' . count($result['settlements']) . ' 份结算单');
                header('Location: /settlements');
                exit;
            } catch (Exception $e) {
                error_log("Settlement generation error: " . $e->getMessage());
                $_SESSION['error'] = '生成结算单失败: ' . $e->getMessage();
                header('Location: /settlements');
                exit;
            }
        }

        require_once __DIR__ . '/../views/settlements/generate.php';
    }
    
    public function confirm() {
        $this->authController->requireAdminOrFinance();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settlements');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '结算单ID是必填项';
            header('Location: /settlements');
            exit;
        }
        
        try {
            $this->settlementModel->confirm($id, $_SESSION['user_id']);
            $_SESSION['success'] = '结算单已确认';
            header('Location: /settlements/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("Settlement confirm error: " . $e->getMessage());
            $_SESSION['error'] = '确认结算单失败';
            header('Location: /settlements/view?id=' . $id);
            exit;
        }
    }
    
    public function markPaid() {
        $this->authController->requireAdminOrFinance();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settlements');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '结算单ID是必填项';
            header('Location: /settlements');
            exit;
        }
        
        try {
            $this->settlementModel->markPaid($id);
            $_SESSION['success'] = '结算单已标记为已付款';
            header('Location: /settlements/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("Settlement mark paid error: " . $e->getMessage());
            $_SESSION['error'] = '标记付款失败';
            header('Location: /settlements/view?id=' . $id);
            exit;
        }
    }
    
    public function adjust() {
        $this->authController->requireAdminOrFinance();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = '结算单ID是必填项';
            header('Location: /settlements');
            exit;
        }
        
        $settlement = $this->settlementModel->findById($id);
        if (!$settlement) {
            $_SESSION['error'] = '结算单不存在';
            header('Location: /settlements');
            exit;
        }
        
        if ($settlement['status'] === 'paid') {
            $_SESSION['error'] = '已付款的结算单无法调整';
            header('Location: /settlements/view?id=' . $id);
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adjustmentType = $_POST['adjustment_type'] ?? null;
            $amount = $_POST['amount'] ?? 0;
            $reason = $_POST['reason'] ?? '';
            $commissionIds = $_POST['commission_ids'] ?? '';
            
            if (empty($adjustmentType) || empty($amount) || empty($reason)) {
                $_SESSION['error'] = '调整类型、金额和原因是必填项';
                header('Location: /settlements/adjust?id=' . $id);
                exit;
            }
            
            try {
                $commissionIdArray = [];
                if (!empty($commissionIds)) {
                    $commissionIdArray = array_filter(array_map('intval', explode(',', $commissionIds)));
                }
                
                if (empty($commissionIdArray)) {
                    $this->settlementModel->addAdjustment($id, [
                        'commission_id' => null,
                        'adjusted_by' => $_SESSION['user_id'],
                        'adjustment_type' => $adjustmentType,
                        'amount' => $amount,
                        'reason' => $reason
                    ]);
                } else {
                    $perCommissionAmount = $amount / count($commissionIdArray);
                    foreach ($commissionIdArray as $cid) {
                        $this->settlementModel->addAdjustment($id, [
                            'commission_id' => $cid,
                            'adjusted_by' => $_SESSION['user_id'],
                            'adjustment_type' => $adjustmentType,
                            'amount' => $perCommissionAmount,
                            'reason' => $reason
                        ]);
                    }
                }
                
                $adjustCount = empty($commissionIdArray) ? 1 : count($commissionIdArray);
                $_SESSION['success'] = "已添加 {$adjustCount} 条调整记录，原因已永久保存";
                header('Location: /settlements/view?id=' . $id);
                exit;
            } catch (Exception $e) {
                error_log("Settlement adjust error: " . $e->getMessage());
                $_SESSION['error'] = '添加调整失败: ' . $e->getMessage();
                header('Location: /settlements/adjust?id=' . $id);
                exit;
            }
        }
        
        $commissions = $this->settlementModel->getCommissions($id);
        $adjustments = $this->settlementModel->getAdjustments($id);
        
        require_once __DIR__ . '/../views/settlements/adjust.php';
    }
    
    public function dispute() {
        $this->authController->requireChannelPartner();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settlements');
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $remark = $_POST['remark'] ?? null;
        
        if (!$id) {
            $_SESSION['error'] = '结算单ID是必填项';
            header('Location: /settlements');
            exit;
        }
        
        $settlement = $this->settlementModel->findById($id);
        if (!$settlement) {
            $_SESSION['error'] = '结算单不存在';
            header('Location: /settlements');
            exit;
        }
        
        if ($settlement['channel_partner_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = '访问被拒绝';
            header('Location: /settlements');
            exit;
        }
        
        if ($settlement['status'] === 'paid') {
            $_SESSION['error'] = '已付款的结算单无法提出争议';
            header('Location: /settlements/view?id=' . $id);
            exit;
        }
        
        try {
            $this->settlementModel->flagDispute($id, $remark);
            $_SESSION['success'] = '争议已提交，财务会尽快处理';
            header('Location: /settlements/view?id=' . $id);
            exit;
        } catch (Exception $e) {
            error_log("Settlement dispute error: " . $e->getMessage());
            $_SESSION['error'] = '提交争议失败';
            header('Location: /settlements/view?id=' . $id);
            exit;
        }
    }
    
    public function mySettlements() {
        $this->authController->requireChannelPartner();
        
        $partnerId = $_SESSION['user_id'];
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $status = $_GET['status'] ?? null;
        
        $settlements = $this->settlementModel->findByChannelPartnerId($partnerId, $perPage, $offset, $status);
        $total = $this->settlementModel->count($status, null, null, $partnerId);
        $totalPages = ceil($total / $perPage);
        
        $totalAmount = 0;
        $pendingAmount = $this->settlementModel->count('pending', null, null, $partnerId) > 0 ? 
            $this->settlementModel->findByChannelPartnerId($partnerId, 1000, 0, 'pending') : [];
        $pendingTotal = 0;
        foreach ($pendingAmount as $s) {
            $pendingTotal += $s['final_amount'];
        }
        
        $partner = $this->channelPartnerModel->findByUserId($partnerId);
        
        require_once __DIR__ . '/../views/settlements/my.php';
    }
}
