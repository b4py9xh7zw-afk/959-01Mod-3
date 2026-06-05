#!/usr/bin/env php
<?php
/**
 * 生成测试数据脚本
 * 
 * 功能：为渠道商返佣系统生成完整的测试数据，包括：
 *   - 渠道商用户账号
 *   - 财务用户账号
 *   - 测试授权订单（新订单、续费、退款）
 *   - 佣金记录
 * 
 * 使用方法：
 *   php app/scripts/generate_test_data.php
 * 
 * 警告：请勿在生产环境使用！
 */

define('APP_PATH', dirname(dirname(__DIR__)) . '/app');
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/ChannelPartner.php';
require_once APP_PATH . '/models/License.php';
require_once APP_PATH . '/models/Commission.php';

$userModel = new User();
$channelPartnerModel = new ChannelPartner();
$licenseModel = new License();
$commissionModel = new Commission();

echo "========== 生成测试数据 ==========\n\n";

try {
    $pdo = getDBConnection();
    $pdo->beginTransaction();

    $adminData = [
        'username' => 'admin',
        'email' => 'admin@example.com',
        'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ];
    
    $adminId = $userModel->create($adminData);
    echo "✓ 创建管理员: admin/admin123\n";

    $partnerData = [
        [
            'username' => 'partner_zhangsan',
            'email' => 'zhangsan@partner.com',
            'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'channel_partner',
            'company_name' => '北京科技创新有限公司',
            'contact_name' => '张三',
            'contact_phone' => '13800138001',
            'commission_rate' => 25.00,
            'bank_name' => '中国工商银行北京分行',
            'bank_account' => '6222 0200 1234 5678 001',
            'tax_id' => '91110000MA001ABC01'
        ],
        [
            'username' => 'partner_lisi',
            'email' => 'lisi@partner.com',
            'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'channel_partner',
            'company_name' => '上海软件服务有限公司',
            'contact_name' => '李四',
            'contact_phone' => '13800138002',
            'commission_rate' => 20.00,
            'bank_name' => '中国建设银行上海分行',
            'bank_account' => '6227 0012 1234 5678 002',
            'tax_id' => '91310000MA001ABC02'
        ],
        [
            'username' => 'partner_wangwu',
            'email' => 'wangwu@partner.com',
            'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'channel_partner',
            'company_name' => '广州数码科技有限公司',
            'contact_name' => '王五',
            'contact_phone' => '13800138003',
            'commission_rate' => 30.00,
            'bank_name' => '招商银行广州分行',
            'bank_account' => '6226 0900 1234 5678 003',
            'tax_id' => '91440000MA001ABC03'
        ]
    ];

    $financeData = [
        [
            'username' => 'finance_liuyan',
            'email' => 'liuyan@finance.com',
            'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'finance'
        ]
    ];

    $partnerIds = [];
    foreach ($partnerData as $data) {
        $userId = $userModel->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role']
        ]);

        if ($userId) {
            $partnerId = $channelPartnerModel->create([
                'user_id' => $userId,
                'company_name' => $data['company_name'],
                'contact_name' => $data['contact_name'],
                'contact_phone' => $data['contact_phone'],
                'commission_rate' => $data['commission_rate'],
                'bank_name' => $data['bank_name'],
                'bank_account' => $data['bank_account'],
                'tax_id' => $data['tax_id'],
                'status' => 'active'
            ]);
            $partnerIds[] = ['user_id' => $userId, 'partner_id' => $partnerId, 'rate' => $data['commission_rate']];
            echo "✓ 创建渠道商: {$data['company_name']} ({$data['username']}/123456) - 佣金比例: {$data['commission_rate']}%\n";
        }
    }

    foreach ($financeData as $data) {
        $userId = $userModel->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role']
        ]);
        echo "✓ 创建财务人员: {$data['username']}/123456\n";
    }

    $products = [
        '企业版ERP系统', 'CRM客户管理系统', 'OA办公自动化系统',
        '项目管理软件', '财务记账系统', '人力资源管理系统'
    ];

    $customerNames = [
        ['name' => '阿里巴巴集团', 'email' => 'contact@alibaba.com', 'company' => '阿里巴巴集团控股有限公司'],
        ['name' => '腾讯科技', 'email' => 'contact@tencent.com', 'company' => '腾讯科技(深圳)有限公司'],
        ['name' => '百度在线', 'email' => 'contact@baidu.com', 'company' => '百度在线网络技术有限公司'],
        ['name' => '字节跳动', 'email' => 'contact@bytedance.com', 'company' => '北京字节跳动科技有限公司'],
        ['name' => '京东集团', 'email' => 'contact@jd.com', 'company' => '北京京东世纪贸易有限公司'],
        ['name' => '美团点评', 'email' => 'contact@meituan.com', 'company' => '北京三快在线科技有限公司'],
        ['name' => '小米科技', 'email' => 'contact@xiaomi.com', 'company' => '北京小米科技有限责任公司'],
        ['name' => '华为技术', 'email' => 'contact@huawei.com', 'company' => '华为技术有限公司'],
        ['name' => '网易公司', 'email' => 'contact@netease.com', 'company' => '网易(杭州)网络有限公司'],
        ['name' => '携程旅游', 'email' => 'contact@ctrip.com', 'company' => '携程计算机技术(上海)有限公司']
    ];

    $licenseCount = 0;
    $commissionCount = 0;

    for ($i = 0; $i < 30; $i++) {
        $partner = $partnerIds[array_rand($partnerIds)];
        $customer = $customerNames[array_rand($customerNames)];
        $product = $products[array_rand($products)];
        $originalAmount = rand(1000, 20000);
        $discountRate = rand(0, 30);
        $finalAmount = $originalAmount * (1 - $discountRate / 100);
        $isRenewal = (rand(0, 100) > 70) ? 1 : 0;
        $renewalAmount = $isRenewal ? $finalAmount * 0.9 : 0;

        $monthsAgo = rand(0, 3);
        $createdAt = date('Y-m-d H:i:s', strtotime("-" . $monthsAgo . " months"));
        $startDate = date('Y-m-d', strtotime($createdAt));
        $endDate = date('Y-m-d', strtotime("+1 year", strtotime($startDate)));

        $licenseTypes = ['annual', 'subscription', 'perpetual'];
        $licenseType = $licenseTypes[array_rand($licenseTypes)];

        $statuses = ['active', 'active', 'active', 'active', 'expired', 'revoked'];
        $status = $statuses[array_rand($statuses)];

        $licenseData = [
            'product_name' => $product,
            'license_type' => $licenseType,
            'user_id' => $partner['user_id'],
            'status' => $status,
            'start_date' => $startDate,
            'end_date' => $licenseType === 'perpetual' ? null : $endDate,
            'expires_at' => $licenseType === 'perpetual' ? null : $endDate,
            'channel_partner_id' => $partner['user_id'],
            'customer_owner_id' => $partner['user_id'],
            'original_amount' => $originalAmount,
            'discount_rate' => $discountRate,
            'final_amount' => $finalAmount,
            'is_renewal' => $isRenewal,
            'renewal_amount' => $renewalAmount,
            'refund_amount' => 0,
            'customer_name' => $customer['name'],
            'customer_email' => $customer['email'],
            'customer_company' => $customer['company'],
            'created_at' => $createdAt
        ];

        $licenseId = $licenseModel->create($licenseData);

        if ($licenseId) {
            $licenseCount++;

            $orderType = $isRenewal ? 'renewal' : 'new';
            $commissionAmount = $commissionModel->calculateCommission($finalAmount, $partner['rate']);

            $commissionId = $commissionModel->createFromLicense([
                'id' => $licenseId,
                'created_at' => $createdAt,
                'original_amount' => $finalAmount,
                'final_amount' => $finalAmount,
                'channel_partner_id' => $partner['user_id']
            ], $orderType);

            if ($commissionId) {
                $commissionCount++;
            }

            if ($status === 'revoked' && rand(0, 100) > 50) {
                $refundAmount = $finalAmount * (rand(50, 100) / 100);
                $licenseModel->processRefund($licenseId, $refundAmount, '测试退款');
                echo "  ↳ 退款订单 #{$licenseId}: ¥" . number_format($refundAmount, 2) . "\n";
            }
        }
    }

    echo "\n✓ 生成授权订单: {$licenseCount} 笔\n";
    echo "✓ 生成佣金记录: {$commissionCount} 笔\n";

    $pdo->commit();

    echo "\n========== 测试数据生成完成 ==========\n\n";
    echo "测试账号:\n";
    echo "  管理员: admin/admin123\n";
    echo "  财务: finance_liuyan/123456\n";
    echo "  渠道商1: partner_zhangsan/123456 (25%佣金)\n";
    echo "  渠道商2: partner_lisi/123456 (20%佣金)\n";
    echo "  渠道商3: partner_wangwu/123456 (30%佣金)\n\n";

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
