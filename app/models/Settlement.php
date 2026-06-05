<?php
/**
 * Settlement Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Commission.php';
require_once __DIR__ . '/ChannelPartner.php';

class Settlement {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $sql = "INSERT INTO settlements (settlement_no, channel_partner_id, period_year, period_month, total_commission, total_adjustment, final_amount, status, confirmed_at, paid_at, confirmed_by, remark, created_at) 
                VALUES (:settlement_no, :channel_partner_id, :period_year, :period_month, :total_commission, :total_adjustment, :final_amount, :status, :confirmed_at, :paid_at, :confirmed_by, :remark, CURRENT_TIMESTAMP)";
        
        $params = [
            ':settlement_no' => $data['settlement_no'] ?? $this->generateSettlementNo(),
            ':channel_partner_id' => $data['channel_partner_id'],
            ':period_year' => $data['period_year'],
            ':period_month' => $data['period_month'],
            ':total_commission' => $data['total_commission'] ?? 0.00,
            ':total_adjustment' => $data['total_adjustment'] ?? 0.00,
            ':final_amount' => $data['final_amount'] ?? 0.00,
            ':status' => $data['status'] ?? 'pending',
            ':confirmed_at' => $data['confirmed_at'] ?? null,
            ':paid_at' => $data['paid_at'] ?? null,
            ':confirmed_by' => $data['confirmed_by'] ?? null,
            ':remark' => $data['remark'] ?? null
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    public function findById($id) {
        $sql = "SELECT s.*, cp.company_name, cp.contact_name, cp.contact_phone,
                u.username as partner_username, u.email as partner_email,
                cu.username as confirmed_by_name
                FROM settlements s 
                LEFT JOIN channel_partners cp ON s.channel_partner_id = cp.user_id
                LEFT JOIN users u ON s.channel_partner_id = u.id
                LEFT JOIN users cu ON s.confirmed_by = cu.id
                WHERE s.id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }
    
    public function findBySettlementNo($settlementNo) {
        $sql = "SELECT s.*, cp.company_name, cp.contact_name, cp.contact_phone,
                u.username as partner_username, u.email as partner_email,
                cu.username as confirmed_by_name
                FROM settlements s 
                LEFT JOIN channel_partners cp ON s.channel_partner_id = cp.user_id
                LEFT JOIN users u ON s.channel_partner_id = u.id
                LEFT JOIN users cu ON s.confirmed_by = cu.id
                WHERE s.settlement_no = :settlement_no";
        return $this->db->fetchOne($sql, [':settlement_no' => $settlementNo]);
    }
    
    public function findByChannelPartnerId($channelPartnerId, $limit = 100, $offset = 0, $status = null) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        
        $where = ' WHERE s.channel_partner_id = :channel_partner_id';
        $params = [':channel_partner_id' => $channelPartnerId];
        
        if ($status) {
            $where .= ' AND s.status = :status';
            $params[':status'] = $status;
        }
        
        $sql = "SELECT s.*, cp.company_name
                FROM settlements s 
                LEFT JOIN channel_partners cp ON s.channel_partner_id = cp.user_id
                {$where}
                ORDER BY s.period_year DESC, s.period_month DESC, s.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function findAll($limit = 100, $offset = 0, $status = null, $periodYear = null, $periodMonth = null, $channelPartnerId = null) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        
        $where = '';
        $params = [];
        
        $conditions = [];
        if ($status) {
            $conditions[] = 's.status = :status';
            $params[':status'] = $status;
        }
        if ($periodYear) {
            $conditions[] = 's.period_year = :period_year';
            $params[':period_year'] = $periodYear;
        }
        if ($periodMonth) {
            $conditions[] = 's.period_month = :period_month';
            $params[':period_month'] = $periodMonth;
        }
        if ($channelPartnerId) {
            $conditions[] = 's.channel_partner_id = :channel_partner_id';
            $params[':channel_partner_id'] = $channelPartnerId;
        }
        
        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $sql = "SELECT s.*, cp.company_name, u.username as partner_username, u.email as partner_email
                FROM settlements s 
                LEFT JOIN channel_partners cp ON s.channel_partner_id = cp.user_id
                LEFT JOIN users u ON s.channel_partner_id = u.id
                {$where}
                ORDER BY s.period_year DESC, s.period_month DESC, s.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function count($status = null, $periodYear = null, $periodMonth = null, $channelPartnerId = null) {
        $where = '';
        $params = [];
        
        $conditions = [];
        if ($status) {
            $conditions[] = 'status = :status';
            $params[':status'] = $status;
        }
        if ($periodYear) {
            $conditions[] = 'period_year = :period_year';
            $params[':period_year'] = $periodYear;
        }
        if ($periodMonth) {
            $conditions[] = 'period_month = :period_month';
            $params[':period_month'] = $periodMonth;
        }
        if ($channelPartnerId) {
            $conditions[] = 'channel_partner_id = :channel_partner_id';
            $params[':channel_partner_id'] = $channelPartnerId;
        }
        
        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $sql = "SELECT COUNT(*) as count FROM settlements{$where}";
        $result = $this->db->fetchOne($sql, $params);
        return $result['count'] ?? 0;
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
        }
        if (isset($data['total_commission'])) {
            $fields[] = "total_commission = :total_commission";
            $params[':total_commission'] = $data['total_commission'];
        }
        if (isset($data['total_adjustment'])) {
            $fields[] = "total_adjustment = :total_adjustment";
            $params[':total_adjustment'] = $data['total_adjustment'];
        }
        if (isset($data['final_amount'])) {
            $fields[] = "final_amount = :final_amount";
            $params[':final_amount'] = $data['final_amount'];
        }
        if (isset($data['confirmed_at'])) {
            $fields[] = "confirmed_at = :confirmed_at";
            $params[':confirmed_at'] = $data['confirmed_at'];
        }
        if (isset($data['paid_at'])) {
            $fields[] = "paid_at = :paid_at";
            $params[':paid_at'] = $data['paid_at'];
        }
        if (isset($data['confirmed_by'])) {
            $fields[] = "confirmed_by = :confirmed_by";
            $params[':confirmed_by'] = $data['confirmed_by'];
        }
        if (isset($data['remark'])) {
            $fields[] = "remark = :remark";
            $params[':remark'] = $data['remark'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $sql = "UPDATE settlements SET " . implode(', ', $fields) . " WHERE id = :id";
        $this->db->execute($sql, $params);
        return true;
    }
    
    public function addAdjustment($settlementId, $data) {
        $sql = "INSERT INTO settlement_adjustments (settlement_id, commission_id, adjusted_by, adjustment_type, amount, reason, created_at) 
                VALUES (:settlement_id, :commission_id, :adjusted_by, :adjustment_type, :amount, :reason, CURRENT_TIMESTAMP)";
        
        $params = [
            ':settlement_id' => $settlementId,
            ':commission_id' => $data['commission_id'] ?? null,
            ':adjusted_by' => $data['adjusted_by'],
            ':adjustment_type' => $data['adjustment_type'],
            ':amount' => $data['amount'],
            ':reason' => $data['reason']
        ];
        
        $this->db->execute($sql, $params);
        $adjustmentId = $this->db->lastInsertId();
        
        $this->recalculateSettlement($settlementId);
        
        return $adjustmentId;
    }
    
    public function getAdjustments($settlementId) {
        $sql = "SELECT sa.*, u.username as adjusted_by_name,
                c.license_id, c.order_type as commission_type
                FROM settlement_adjustments sa 
                LEFT JOIN users u ON sa.adjusted_by = u.id
                LEFT JOIN commissions c ON sa.commission_id = c.id
                WHERE sa.settlement_id = :settlement_id
                ORDER BY sa.created_at DESC";
        return $this->db->fetchAll($sql, [':settlement_id' => $settlementId]);
    }
    
    public function getCommissions($settlementId) {
        $sql = "SELECT c.*, l.license_key, l.product_name, l.final_amount,
                u.username as customer_name, u.email as customer_email
                FROM commissions c 
                LEFT JOIN licenses l ON c.license_id = l.id
                LEFT JOIN users u ON l.user_id = u.id
                WHERE c.settlement_id = :settlement_id
                ORDER BY c.created_at DESC";
        return $this->db->fetchAll($sql, [':settlement_id' => $settlementId]);
    }
    
    public function recalculateSettlement($settlementId) {
        $sql = "SELECT COALESCE(SUM(commission_amount), 0) as total_commission 
                FROM commissions WHERE settlement_id = :settlement_id";
        $result = $this->db->fetchOne($sql, [':settlement_id' => $settlementId]);
        $totalCommission = $result['total_commission'] ?? 0;
        
        $sql = "SELECT 
                    COALESCE(SUM(CASE WHEN adjustment_type = 'increase' THEN amount ELSE -amount END), 0) as total_adjustment
                FROM settlement_adjustments WHERE settlement_id = :settlement_id";
        $result = $this->db->fetchOne($sql, [':settlement_id' => $settlementId]);
        $totalAdjustment = $result['total_adjustment'] ?? 0;
        
        $finalAmount = $totalCommission + $totalAdjustment;
        
        $this->update($settlementId, [
            'total_commission' => $totalCommission,
            'total_adjustment' => $totalAdjustment,
            'final_amount' => $finalAmount
        ]);
        
        return $finalAmount;
    }
    
    public function generateMonthlySettlements($year = null, $month = null) {
        if ($year === null) {
            $year = date('Y');
        }
        if ($month === null) {
            $month = date('n');
        }
        
        $commissionModel = new Commission();
        
        $sql = "SELECT DISTINCT channel_partner_id 
                FROM commissions 
                WHERE status = 'pending' 
                AND period_year = :year 
                AND period_month = :month";
        $partners = $this->db->fetchAll($sql, [':year' => $year, ':month' => $month]);
        
        if (empty($partners)) {
            return [
                'success' => true,
                'message' => '没有待结算的佣金记录',
                'settlements' => []
            ];
        }
        
        $createdSettlements = [];
        
        foreach ($partners as $partner) {
            $partnerId = $partner['channel_partner_id'];
            
            $pendingCommissions = $commissionModel->findPendingCommissions($partnerId, $year, $month);
            
            if (empty($pendingCommissions)) {
                continue;
            }
            
            $totalCommission = 0;
            foreach ($pendingCommissions as $comm) {
                $totalCommission += $comm['commission_amount'];
            }
            
            $settlementId = $this->create([
                'channel_partner_id' => $partnerId,
                'period_year' => $year,
                'period_month' => $month,
                'total_commission' => $totalCommission,
                'total_adjustment' => 0,
                'final_amount' => $totalCommission,
                'status' => 'pending'
            ]);
            
            $commissionIds = array_column($pendingCommissions, 'id');
            $commissionModel->bulkUpdateSettlement($commissionIds, $settlementId, 'settled');
            
            $createdSettlements[] = [
                'id' => $settlementId,
                'settlement_no' => $this->getSettlementNo($settlementId),
                'channel_partner_id' => $partnerId,
                'final_amount' => $totalCommission,
                'commission_count' => count($pendingCommissions)
            ];
        }
        
        return [
            'success' => true,
            'message' => '成功生成 ' . count($createdSettlements) . ' 份结算单',
            'settlements' => $createdSettlements
        ];
    }
    
    private function getSettlementNo($settlementId) {
        $sql = "SELECT settlement_no FROM settlements WHERE id = :id";
        $result = $this->db->fetchOne($sql, [':id' => $settlementId]);
        return $result['settlement_no'] ?? '';
    }
    
    public function confirm($id, $confirmedBy) {
        return $this->update($id, [
            'status' => 'confirmed',
            'confirmed_at' => date('Y-m-d H:i:s'),
            'confirmed_by' => $confirmedBy
        ]);
    }
    
    public function markPaid($id) {
        return $this->update($id, [
            'status' => 'paid',
            'paid_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function flagDispute($id, $remark = null) {
        $data = ['status' => 'disputed'];
        if ($remark) {
            $data['remark'] = $remark;
        }
        return $this->update($id, $data);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM settlements WHERE id = :id";
        $this->db->execute($sql, [':id' => $id]);
        return true;
    }
    
    private function generateSettlementNo() {
        return 'SET' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6));
    }
}
