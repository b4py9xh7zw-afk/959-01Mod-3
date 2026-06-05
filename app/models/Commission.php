<?php
/**
 * Commission Model
 */

require_once __DIR__ . '/../config/database.php';

class Commission {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $sql = "INSERT INTO commissions (license_id, channel_partner_id, order_type, original_amount, commission_rate, commission_amount, settlement_id, status, period_year, period_month, created_at) 
                VALUES (:license_id, :channel_partner_id, :order_type, :original_amount, :commission_rate, :commission_amount, :settlement_id, :status, :period_year, :period_month, CURRENT_TIMESTAMP)";
        
        $params = [
            ':license_id' => $data['license_id'],
            ':channel_partner_id' => $data['channel_partner_id'],
            ':order_type' => $data['order_type'],
            ':original_amount' => $data['original_amount'] ?? 0.00,
            ':commission_rate' => $data['commission_rate'] ?? 10.00,
            ':commission_amount' => $data['commission_amount'] ?? 0.00,
            ':settlement_id' => $data['settlement_id'] ?? null,
            ':status' => $data['status'] ?? 'pending',
            ':period_year' => $data['period_year'] ?? date('Y'),
            ':period_month' => $data['period_month'] ?? date('n')
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    public function findById($id) {
        $sql = "SELECT c.*, l.license_key, l.product_name, l.final_amount, l.user_id as customer_id,
                u.username as customer_name, u.email as customer_email,
                cp.company_name, s.settlement_no
                FROM commissions c 
                LEFT JOIN licenses l ON c.license_id = l.id
                LEFT JOIN users u ON l.user_id = u.id
                LEFT JOIN channel_partners cp ON c.channel_partner_id = cp.user_id
                LEFT JOIN settlements s ON c.settlement_id = s.id
                WHERE c.id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }
    
    public function findByLicenseId($licenseId) {
        $sql = "SELECT c.*, cp.company_name, s.settlement_no
                FROM commissions c 
                LEFT JOIN channel_partners cp ON c.channel_partner_id = cp.id
                LEFT JOIN settlements s ON c.settlement_id = s.id
                WHERE c.license_id = :license_id
                ORDER BY c.created_at DESC";
        return $this->db->fetchAll($sql, [':license_id' => $licenseId]);
    }
    
    public function findByChannelPartnerId($channelPartnerId, $limit = 100, $offset = 0, $status = null, $periodYear = null, $periodMonth = null) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        
        $where = ' WHERE c.channel_partner_id = :channel_partner_id';
        $params = [':channel_partner_id' => $channelPartnerId];
        
        if ($status) {
            $where .= ' AND c.status = :status';
            $params[':status'] = $status;
        }
        if ($periodYear) {
            $where .= ' AND c.period_year = :period_year';
            $params[':period_year'] = $periodYear;
        }
        if ($periodMonth) {
            $where .= ' AND c.period_month = :period_month';
            $params[':period_month'] = $periodMonth;
        }
        
        $sql = "SELECT c.*, l.license_key, l.product_name, l.final_amount, l.user_id as customer_id,
                u.username as customer_name, u.email as customer_email
                FROM commissions c 
                LEFT JOIN licenses l ON c.license_id = l.id
                LEFT JOIN users u ON l.user_id = u.id
                {$where}
                ORDER BY c.created_at DESC 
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
            $conditions[] = 'c.status = :status';
            $params[':status'] = $status;
        }
        if ($periodYear) {
            $conditions[] = 'c.period_year = :period_year';
            $params[':period_year'] = $periodYear;
        }
        if ($periodMonth) {
            $conditions[] = 'c.period_month = :period_month';
            $params[':period_month'] = $periodMonth;
        }
        if ($channelPartnerId) {
            $conditions[] = 'c.channel_partner_id = :channel_partner_id';
            $params[':channel_partner_id'] = $channelPartnerId;
        }
        
        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $sql = "SELECT c.*, l.license_key, l.product_name, l.final_amount, l.user_id as customer_id,
                u.username as customer_name, u.email as customer_email,
                cp.company_name as partner_name
                FROM commissions c 
                LEFT JOIN licenses l ON c.license_id = l.id
                LEFT JOIN users u ON l.user_id = u.id
                LEFT JOIN channel_partners cp ON c.channel_partner_id = cp.user_id
                {$where}
                ORDER BY c.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function findPendingCommissions($channelPartnerId = null, $periodYear = null, $periodMonth = null) {
        $where = ' WHERE c.status = :status';
        $params = [':status' => 'pending'];
        
        if ($channelPartnerId) {
            $where .= ' AND c.channel_partner_id = :channel_partner_id';
            $params[':channel_partner_id'] = $channelPartnerId;
        }
        if ($periodYear) {
            $where .= ' AND c.period_year = :period_year';
            $params[':period_year'] = $periodYear;
        }
        if ($periodMonth) {
            $where .= ' AND c.period_month = :period_month';
            $params[':period_month'] = $periodMonth;
        }
        
        $sql = "SELECT c.*, l.license_key, l.product_name, l.final_amount, l.user_id as customer_id,
                u.username as customer_name, u.email as customer_email
                FROM commissions c 
                LEFT JOIN licenses l ON c.license_id = l.id
                LEFT JOIN users u ON l.user_id = u.id
                {$where}
                ORDER BY c.created_at DESC";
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
        
        $sql = "SELECT COUNT(*) as count FROM commissions{$where}";
        $result = $this->db->fetchOne($sql, $params);
        return $result['count'] ?? 0;
    }
    
    public function sumCommissionAmount($status = null, $periodYear = null, $periodMonth = null, $channelPartnerId = null) {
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
        
        $sql = "SELECT COALESCE(SUM(commission_amount), 0) as total FROM commissions{$where}";
        $result = $this->db->fetchOne($sql, $params);
        return $result['total'] ?? 0;
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
        }
        if (isset($data['settlement_id'])) {
            $fields[] = "settlement_id = :settlement_id";
            $params[':settlement_id'] = $data['settlement_id'];
        }
        if (isset($data['commission_amount'])) {
            $fields[] = "commission_amount = :commission_amount";
            $params[':commission_amount'] = $data['commission_amount'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $sql = "UPDATE commissions SET " . implode(', ', $fields) . " WHERE id = :id";
        $this->db->execute($sql, $params);
        return true;
    }
    
    public function bulkUpdateSettlement($commissionIds, $settlementId, $status = 'settled') {
        if (empty($commissionIds)) {
            return false;
        }
        
        $placeholders = implode(',', array_fill(0, count($commissionIds), '?'));
        $sql = "UPDATE commissions SET settlement_id = ?, status = ? WHERE id IN ({$placeholders})";
        
        $params = array_merge([$settlementId, $status], $commissionIds);
        $this->db->execute($sql, $params);
        return true;
    }
    
    public function delete($id) {
        $sql = "DELETE FROM commissions WHERE id = :id";
        $this->db->execute($sql, [':id' => $id]);
        return true;
    }
    
    public function calculateCommission($amount, $rate) {
        return round($amount * ($rate / 100), 2);
    }
    
    public function createFromLicense($license, $orderType = 'new') {
        if (empty($license['channel_partner_id'])) {
            return null;
        }
        
        $channelPartnerModel = new ChannelPartner();
        $rate = $channelPartnerModel->getCommissionRate($license['channel_partner_id']);
        
        $amount = $license['final_amount'] ?? 0;
        if ($orderType === 'renewal') {
            $amount = $license['renewal_amount'] ?? 0;
        } elseif ($orderType === 'refund') {
            $amount = -($license['refund_amount'] ?? 0);
        }
        
        $commissionAmount = $this->calculateCommission($amount, $rate);
        
        return $this->create([
            'license_id' => $license['id'],
            'channel_partner_id' => $license['channel_partner_id'],
            'order_type' => $orderType,
            'original_amount' => $amount,
            'commission_rate' => $rate,
            'commission_amount' => $commissionAmount,
            'period_year' => date('Y', strtotime($license['created_at'] ?? date('Y-m-d'))),
            'period_month' => date('n', strtotime($license['created_at'] ?? date('Y-m-d')))
        ]);
    }
}
