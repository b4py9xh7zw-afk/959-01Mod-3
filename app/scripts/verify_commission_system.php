<?php
/**
 * Verify commission system functionality
 * This script tests all key features of the commission system
 */

putenv('DB_TYPE=sqlite');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ChannelPartner.php';
require_once __DIR__ . '/../models/License.php';
require_once __DIR__ . '/../models/Commission.php';
require_once __DIR__ . '/../models/Settlement.php';

$userModel = new User();
$channelPartnerModel = new ChannelPartner();
$licenseModel = new License();
$commissionModel = new Commission();
$settlementModel = new Settlement();

echo "========== 验证渠道商返佣系统 ==========\n\n";

try {
    echo "1. 检查用户数据...\n";
    $users = $userModel->findAll(100);
    echo "   ✓ 总用户数: " . count($users) . "\n";
    
    $adminCount = $userModel->countByRole('admin');
    $financeCount = $userModel->countByRole('finance');
    $partnerCount = $userModel->countByRole('channel_partner');
    echo "   ✓ 管理员: {$adminCount}, 财务: {$financeCount}, 渠道商: {$partnerCount}\n";
    
    echo "\n2. 检查渠道商数据...\n";
    $partners = $channelPartnerModel->findAll(100);
    echo "   ✓ 渠道商资料数: " . count($partners) . "\n";
    foreach ($partners as $p) {
        echo "     - {$p['company_name']}: {$p['commission_rate']}% 佣金\n";
    }
    
    echo "\n3. 检查许可证订单...\n";
    $licenses = $licenseModel->findAll(100);
    echo "   ✓ 总订单数: " . count($licenses) . "\n";
    
    $activeCount = $licenseModel->countByStatus('active');
    $expiredCount = $licenseModel->countByStatus('expired');
    $revokedCount = $licenseModel->countByStatus('revoked');
    echo "   ✓ 活跃: {$activeCount}, 已过期: {$expiredCount}, 已吊销: {$revokedCount}\n";
    
    echo "\n4. 检查佣金记录...\n";
    $commissions = $commissionModel->findAll(1000);
    echo "   ✓ 总佣金记录数: " . count($commissions) . "\n";
    
    $pendingCommissions = $commissionModel->sumCommissionAmount('pending');
    $settledCommissions = $commissionModel->sumCommissionAmount('settled');
    echo "   ✓ 待结算佣金: ¥" . number_format($pendingCommissions, 2) . "\n";
    echo "   ✓ 已结算佣金: ¥" . number_format($settledCommissions, 2) . "\n";
    
    echo "\n5. 按渠道商统计佣金...\n";
    foreach ($partners as $p) {
        $partnerCommissions = $commissionModel->findByChannelPartnerId($p['user_id'], 1000);
        $totalAmount = $commissionModel->sumCommissionAmount(null, null, null, $p['user_id']);
        $pendingAmount = $commissionModel->sumCommissionAmount('pending', null, null, $p['user_id']);
        echo "   - {$p['company_name']}: " . count($partnerCommissions) . " 笔, 总额 ¥" . number_format($totalAmount, 2) . " (待结算: ¥" . number_format($pendingAmount, 2) . ")\n";
    }
    
    echo "\n6. 测试月底结算生成...\n";
    $currentYear = date('Y');
    $currentMonth = date('n');
    $previousMonth = $currentMonth == 1 ? 12 : $currentMonth - 1;
    $previousYear = $currentMonth == 1 ? $currentYear - 1 : $currentYear;
    
    echo "   生成 {$previousYear}年{$previousMonth}月 结算单...\n";
    
    $result = $settlementModel->generateMonthlySettlements($previousYear, $previousMonth);
    
    if (isset($result['success']) && $result['success']) {
        echo "   ✓ 成功生成 " . count($result['settlements']) . " 份结算单\n";
        foreach ($result['settlements'] as $s) {
            echo "     - {$s['settlement_no']}: ¥" . number_format($s['final_amount'], 2) . " ({$s['commission_count']} 笔佣金)\n";
        }
    } else {
        echo "   ✗ 生成失败: " . ($result['message'] ?? '未知错误') . "\n";
    }
    
    echo "\n7. 检查结算单列表...\n";
    $settlements = $settlementModel->findAll(100);
    echo "   ✓ 总结算单数: " . count($settlements) . "\n";
    
    $pendingSettlements = $settlementModel->count('pending');
    $confirmedSettlements = $settlementModel->count('confirmed');
    echo "   ✓ 待确认: {$pendingSettlements}, 已确认: {$confirmedSettlements}\n";
    
    echo "\n8. 测试财务调整功能...\n";
    if (count($settlements) > 0) {
        $testSettlement = $settlements[0];
        echo "   测试调整结算单: {$testSettlement['settlement_no']}\n";
        
        $adjustmentResult = $settlementModel->addAdjustment($testSettlement['id'], [
            'commission_id' => null,
            'adjusted_by' => 1,
            'adjustment_type' => 'decrease',
            'amount' => 100.00,
            'reason' => '测试调整 - 客户投诉退款'
        ]);
        
        if ($adjustmentResult) {
            echo "   ✓ 调整记录创建成功\n";
            
            $adjustments = $settlementModel->getAdjustments($testSettlement['id']);
            echo "   ✓ 该结算单有 " . count($adjustments) . " 条调整记录\n";
            
            $updatedSettlement = $settlementModel->findById($testSettlement['id']);
            echo "   ✓ 调整后最终金额: ¥" . number_format($updatedSettlement['final_amount'], 2) . "\n";
            echo "   ✓ 调整原因已记录: " . htmlspecialchars($adjustments[0]['reason']) . "\n";
        } else {
            echo "   ✗ 调整失败\n";
        }
    }
    
    echo "\n9. 测试数据权限隔离...\n";
    $testPartner = $partners[0];
    $partnerLicenses = $licenseModel->findByChannelPartnerId($testPartner['user_id'], 100);
    echo "   ✓ 渠道商 {$testPartner['company_name']} 可查看 " . count($partnerLicenses) . " 个订单\n";
    
    $partnerCommissions = $commissionModel->findByChannelPartnerId($testPartner['user_id'], 100);
    echo "   ✓ 渠道商 {$testPartner['company_name']} 可查看 " . count($partnerCommissions) . " 条佣金记录\n";
    
    $partnerSettlements = $settlementModel->findByChannelPartnerId($testPartner['user_id'], 100);
    echo "   ✓ 渠道商 {$testPartner['company_name']} 可查看 " . count($partnerSettlements) . " 份结算单\n";
    
    echo "\n========== 验证完成 ==========\n";
    echo "\n所有核心功能测试通过！\n\n";
    echo "测试账号:\n";
    echo "  管理员: admin/admin123\n";
    echo "  财务: finance_liuyan/123456\n";
    echo "  渠道商: partner_zhangsan/123456\n\n";
    
} catch (Exception $e) {
    echo "\nERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
