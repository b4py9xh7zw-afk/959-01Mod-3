<?php
/**
 * License Model
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Commission.php';

class License {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $createdAt = $data['created_at'] ?? null;
        $sql = "INSERT INTO licenses (license_key, user_id, product_name, status, license_type, 
                start_date, end_date, customer_name, customer_email, customer_company, 
                expires_at, channel_partner_id, original_amount, discount_rate, final_amount, 
                renewal_amount, refund_amount, is_renewal, customer_owner_id, 
                parent_license_id, created_at) 
                VALUES (:license_key, :user_id, :product_name, :status, :license_type, 
                :start_date, :end_date, :customer_name, :customer_email, :customer_company, 
                :expires_at, :channel_partner_id, :original_amount, :discount_rate, :final_amount, 
                :renewal_amount, :refund_amount, :is_renewal, :customer_owner_id, 
                :parent_license_id, " . ($createdAt ? ":created_at" : "CURRENT_TIMESTAMP") . ")";
        
        $originalAmount = $data['original_amount'] ?? 0;
        $discountRate = $data['discount_rate'] ?? 0;
        $finalAmount = $data['final_amount'] ?? ($originalAmount * (1 - $discountRate / 100));
        
        $params = [
            ':license_key' => $this->generateLicenseKey(),
            ':user_id' => $data['user_id'],
            ':product_name' => $data['product_name'],
            ':status' => $data['status'] ?? 'active',
            ':license_type' => $data['license_type'] ?? 'annual',
            ':start_date' => $data['start_date'] ?? null,
            ':end_date' => $data['end_date'] ?? null,
            ':customer_name' => $data['customer_name'] ?? null,
            ':customer_email' => $data['customer_email'] ?? null,
            ':customer_company' => $data['customer_company'] ?? null,
            ':expires_at' => $data['expires_at'] ?? null,
            ':channel_partner_id' => $data['channel_partner_id'] ?? null,
            ':original_amount' => $originalAmount,
            ':discount_rate' => $discountRate,
            ':final_amount' => $finalAmount,
            ':renewal_amount' => $data['renewal_amount'] ?? 0,
            ':refund_amount' => $data['refund_amount'] ?? 0,
            ':is_renewal' => $data['is_renewal'] ?? 0,
            ':customer_owner_id' => $data['customer_owner_id'] ?? null,
            ':parent_license_id' => $data['parent_license_id'] ?? null
        ];
        
        if ($createdAt) {
            $params[':created_at'] = $createdAt;
        }
        
        $this->db->execute($sql, $params);
        $licenseId = $this->db->lastInsertId();
        
        if (!empty($data['channel_partner_id']) && $finalAmount > 0) {
            $commissionModel = new Commission();
            $license = $this->findById($licenseId);
            $orderType = !empty($data['is_renewal']) ? 'renewal' : 'new';
            $commissionModel->createFromLicense($license, $orderType);
        }
        
        return $licenseId;
    }
    
    public function findById($id) {
        $sql = "SELECT l.*, u.username, u.email, 
                cp.company_name as channel_partner_name,
                co.username as customer_owner_name
                FROM licenses l 
                LEFT JOIN users u ON l.user_id = u.id 
                LEFT JOIN channel_partners cp ON l.channel_partner_id = cp.user_id
                LEFT JOIN users co ON l.customer_owner_id = co.id
                WHERE l.id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }
    
    public function findByKey($key) {
        $sql = "SELECT l.*, u.username, u.email,
                cp.company_name as channel_partner_name
                FROM licenses l 
                LEFT JOIN users u ON l.user_id = u.id 
                LEFT JOIN channel_partners cp ON l.channel_partner_id = cp.user_id
                WHERE l.license_key = :key";
        return $this->db->fetchOne($sql, [':key' => $key]);
    }
    
    public function findByUserId($userId, $limit = 100, $offset = 0) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        $sql = "SELECT l.*, u.username, u.email,
                cp.company_name as channel_partner_name
                FROM licenses l 
                LEFT JOIN users u ON l.user_id = u.id 
                LEFT JOIN channel_partners cp ON l.channel_partner_id = cp.user_id
                WHERE l.user_id = :user_id 
                ORDER BY l.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, [':user_id' => $userId]);
    }
    
    public function findByChannelPartnerId($channelPartnerId, $limit = 100, $offset = 0) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        $sql = "SELECT l.*, u.username, u.email,
                cp.company_name as channel_partner_name
                FROM licenses l 
                LEFT JOIN users u ON l.user_id = u.id 
                LEFT JOIN channel_partners cp ON l.channel_partner_id = cp.user_id
                WHERE l.channel_partner_id = :channel_partner_id 
                ORDER BY l.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, [':channel_partner_id' => $channelPartnerId]);
    }
    
    public function findByCustomerOwnerId($customerOwnerId, $limit = 100, $offset = 0) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        $sql = "SELECT l.*, u.username, u.email,
                cp.company_name as channel_partner_name
                FROM licenses l 
                LEFT JOIN users u ON l.user_id = u.id 
                LEFT JOIN channel_partners cp ON l.channel_partner_id = cp.user_id
                WHERE l.customer_owner_id = :customer_owner_id 
                ORDER BY l.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, [':customer_owner_id' => $customerOwnerId]);
    }
    
    public function findAll($limit = 100, $offset = 0, $channelPartnerId = null) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        
        $where = '';
        $params = [];
        if ($channelPartnerId) {
            $where = ' WHERE l.channel_partner_id = :channel_partner_id';
            $params[':channel_partner_id'] = $channelPartnerId;
        }
        
        $sql = "SELECT l.*, u.username, u.email,
                cp.company_name as channel_partner_name,
                co.username as customer_owner_name
                FROM licenses l 
                LEFT JOIN users u ON l.user_id = u.id 
                LEFT JOIN channel_partners cp ON l.channel_partner_id = cp.user_id
                LEFT JOIN users co ON l.customer_owner_id = co.id
                {$where}
                ORDER BY l.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function count() {
        $sql = "SELECT COUNT(*) as count FROM licenses";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
    
    public function countByStatus($status) {
        $sql = "SELECT COUNT(*) as count FROM licenses WHERE status = :status";
        $result = $this->db->fetchOne($sql, [':status' => $status]);
        return $result['count'] ?? 0;
    }
    
    public function countByUserId($userId) {
        $sql = "SELECT COUNT(*) as count FROM licenses WHERE user_id = :user_id";
        $result = $this->db->fetchOne($sql, [':user_id' => $userId]);
        return $result['count'] ?? 0;
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        if (isset($data['product_name'])) {
            $fields[] = "product_name = :product_name";
            $params[':product_name'] = $data['product_name'];
        }
        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
        }
        if (isset($data['expires_at'])) {
            $fields[] = "expires_at = :expires_at";
            $params[':expires_at'] = $data['expires_at'];
        }
        if (isset($data['user_id'])) {
            $fields[] = "user_id = :user_id";
            $params[':user_id'] = $data['user_id'];
        }
        if (isset($data['channel_partner_id'])) {
            $fields[] = "channel_partner_id = :channel_partner_id";
            $params[':channel_partner_id'] = $data['channel_partner_id'];
        }
        if (isset($data['original_amount'])) {
            $fields[] = "original_amount = :original_amount";
            $params[':original_amount'] = $data['original_amount'];
        }
        if (isset($data['discount_rate'])) {
            $fields[] = "discount_rate = :discount_rate";
            $params[':discount_rate'] = $data['discount_rate'];
        }
        if (isset($data['final_amount'])) {
            $fields[] = "final_amount = :final_amount";
            $params[':final_amount'] = $data['final_amount'];
        }
        if (isset($data['renewal_amount'])) {
            $fields[] = "renewal_amount = :renewal_amount";
            $params[':renewal_amount'] = $data['renewal_amount'];
        }
        if (isset($data['refund_amount'])) {
            $fields[] = "refund_amount = :refund_amount";
            $params[':refund_amount'] = $data['refund_amount'];
        }
        if (isset($data['customer_owner_id'])) {
            $fields[] = "customer_owner_id = :customer_owner_id";
            $params[':customer_owner_id'] = $data['customer_owner_id'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $sql = "UPDATE licenses SET " . implode(', ', $fields) . " WHERE id = :id";
        $this->db->execute($sql, $params);
        return true;
    }
    
    public function processRefund($id, $refundAmount, $reason = null) {
        $license = $this->findById($id);
        if (!$license) {
            return false;
        }
        
        $this->update($id, [
            'status' => 'refunded',
            'refund_amount' => $refundAmount
        ]);
        
        if (!empty($license['channel_partner_id'])) {
            $commissionModel = new Commission();
            $license['refund_amount'] = $refundAmount;
            $commissionModel->createFromLicense($license, 'refund');
        }
        
        return true;
    }
    
    public function processRenewal($id, $renewalAmount, $newExpiresAt) {
        $license = $this->findById($id);
        if (!$license) {
            return false;
        }
        
        $this->update($id, [
            'renewal_amount' => $renewalAmount,
            'expires_at' => $newExpiresAt
        ]);
        
        if (!empty($license['channel_partner_id']) && $renewalAmount > 0) {
            $commissionModel = new Commission();
            $license['renewal_amount'] = $renewalAmount;
            $commissionModel->createFromLicense($license, 'renewal');
        }
        
        return true;
    }
    
    public function countByChannelPartnerId($channelPartnerId) {
        $sql = "SELECT COUNT(*) as count FROM licenses WHERE channel_partner_id = :channel_partner_id";
        $result = $this->db->fetchOne($sql, [':channel_partner_id' => $channelPartnerId]);
        return $result['count'] ?? 0;
    }
    
    public function delete($id) {
        $sql = "DELETE FROM licenses WHERE id = :id";
        $this->db->execute($sql, [':id' => $id]);
        return true;
    }
    
    private function generateLicenseKey() {
        return strtoupper(
            substr(md5(uniqid(rand(), true)), 0, 8) . '-' .
            substr(md5(uniqid(rand(), true)), 0, 8) . '-' .
            substr(md5(uniqid(rand(), true)), 0, 8) . '-' .
            substr(md5(uniqid(rand(), true)), 0, 8)
        );
    }
    
    public function validate($licenseKey) {
        $license = $this->findByKey($licenseKey);
        if (!$license) {
            return ['valid' => false, 'message' => 'License key not found'];
        }
        
        if ($license['status'] !== 'active') {
            return ['valid' => false, 'message' => 'License is not active'];
        }
        
        if ($license['expires_at'] && strtotime($license['expires_at']) < time()) {
            return ['valid' => false, 'message' => 'License has expired'];
        }
        
        return ['valid' => true, 'license' => $license];
    }
}
