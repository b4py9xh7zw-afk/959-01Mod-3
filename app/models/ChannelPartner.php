<?php
/**
 * ChannelPartner Model
 */

require_once __DIR__ . '/../config/database.php';

class ChannelPartner {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $sql = "INSERT INTO channel_partners (user_id, company_name, contact_name, contact_phone, commission_rate, bank_account, bank_name, tax_id, status, created_at) 
                VALUES (:user_id, :company_name, :contact_name, :contact_phone, :commission_rate, :bank_account, :bank_name, :tax_id, :status, CURRENT_TIMESTAMP)";
        
        $params = [
            ':user_id' => $data['user_id'],
            ':company_name' => $data['company_name'],
            ':contact_name' => $data['contact_name'] ?? null,
            ':contact_phone' => $data['contact_phone'] ?? null,
            ':commission_rate' => $data['commission_rate'] ?? 10.00,
            ':bank_account' => $data['bank_account'] ?? null,
            ':bank_name' => $data['bank_name'] ?? null,
            ':tax_id' => $data['tax_id'] ?? null,
            ':status' => $data['status'] ?? 'active'
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    public function findById($id) {
        $sql = "SELECT cp.*, u.username, u.email, u.role 
                FROM channel_partners cp 
                LEFT JOIN users u ON cp.user_id = u.id 
                WHERE cp.id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }
    
    public function findByUserId($userId) {
        $sql = "SELECT cp.*, u.username, u.email, u.role 
                FROM channel_partners cp 
                LEFT JOIN users u ON cp.user_id = u.id 
                WHERE cp.user_id = :user_id";
        return $this->db->fetchOne($sql, [':user_id' => $userId]);
    }
    
    public function findAll($limit = 100, $offset = 0, $status = null) {
        $limit = max(1, min(1000, (int)$limit));
        $offset = max(0, (int)$offset);
        
        $where = '';
        $params = [];
        if ($status) {
            $where = ' WHERE cp.status = :status';
            $params[':status'] = $status;
        }
        
        $sql = "SELECT cp.*, u.username, u.email, u.role 
                FROM channel_partners cp 
                LEFT JOIN users u ON cp.user_id = u.id 
                {$where}
                ORDER BY cp.created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }
    
    public function count($status = null) {
        $where = '';
        $params = [];
        if ($status) {
            $where = ' WHERE status = :status';
            $params[':status'] = $status;
        }
        $sql = "SELECT COUNT(*) as count FROM channel_partners{$where}";
        $result = $this->db->fetchOne($sql, $params);
        return $result['count'] ?? 0;
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        if (isset($data['company_name'])) {
            $fields[] = "company_name = :company_name";
            $params[':company_name'] = $data['company_name'];
        }
        if (isset($data['contact_name'])) {
            $fields[] = "contact_name = :contact_name";
            $params[':contact_name'] = $data['contact_name'];
        }
        if (isset($data['contact_phone'])) {
            $fields[] = "contact_phone = :contact_phone";
            $params[':contact_phone'] = $data['contact_phone'];
        }
        if (isset($data['commission_rate'])) {
            $fields[] = "commission_rate = :commission_rate";
            $params[':commission_rate'] = $data['commission_rate'];
        }
        if (isset($data['bank_account'])) {
            $fields[] = "bank_account = :bank_account";
            $params[':bank_account'] = $data['bank_account'];
        }
        if (isset($data['bank_name'])) {
            $fields[] = "bank_name = :bank_name";
            $params[':bank_name'] = $data['bank_name'];
        }
        if (isset($data['tax_id'])) {
            $fields[] = "tax_id = :tax_id";
            $params[':tax_id'] = $data['tax_id'];
        }
        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $sql = "UPDATE channel_partners SET " . implode(', ', $fields) . " WHERE id = :id";
        $this->db->execute($sql, $params);
        return true;
    }
    
    public function delete($id) {
        $sql = "DELETE FROM channel_partners WHERE id = :id";
        $this->db->execute($sql, [':id' => $id]);
        return true;
    }
    
    public function getCommissionRate($userId) {
        $sql = "SELECT commission_rate FROM channel_partners WHERE user_id = :user_id AND status = 'active'";
        $result = $this->db->fetchOne($sql, [':user_id' => $userId]);
        return $result['commission_rate'] ?? 10.00;
    }
}
