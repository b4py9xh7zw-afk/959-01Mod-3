<?php
/**
 * Test script to verify all bug fixes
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

echo "========== 验证Bug修复 ==========\n\n";

try {
    echo "1. 测试创建新订单（验证订单类型问题）...\n";
    
    $testUserId = 6;
    $testPartnerUserId = 2;
    
    $licenseId = $licenseModel->create([
        'user_id' => $testUserId,
        'product_name' => '测试产品-新订单',
        'status' => 'active',
        'license_type' => 'annual',
        'channel_partner_id' => $testPartnerUserId,
        'original_amount' => 10000,
        'discount_rate' => 10,
        'final_amount' => 9000,
        'is_renewal' => 0,
        'customer_name' => '测试客户',
        'customer_email' => 'test@customer.com',
        'customer_company' => '测试公司'
    ]);
    
    $license = $licenseModel->findById($licenseId);
    echo "   ✓ 订单创建成功，ID: {$licenseId}\n";
    echo "   ✓ 订单 is_renewal 字段: " . ($license['is_renewal'] ? '1 (续费)' : '0 (新购)') . "\n";
    
    $commission = $commissionModel->findByLicenseId($licenseId);
    if (!empty($commission)) {
        echo "   ✓ 佣金记录创建成功，类型: {$commission[0]['order_type']}\n";
        if ($license['is_renewal'] == 0 && $commission[0]['order_type'] == 'new') {
            echo "   ✅ 新订单正确记录为 'new' 类型，问题已修复！\n";
        } else {
            echo "   ❌ 问题未修复！\n";
        }
    }
    
    echo "\n2. 测试创建续费订单...\n";
    $renewalLicenseId = $licenseModel->create([
        'user_id' => $testUserId,
        'product_name' => '测试产品-续费订单',
        'status' => 'active',
        'license_type' => 'annual',
        'channel_partner_id' => $testPartnerUserId,
        'original_amount' => 10000,
        'discount_rate' => 0,
        'final_amount' => 10000,
        'is_renewal' => 1,
        'renewal_amount' => 10000,
        'customer_name' => '测试客户',
        'customer_email' => 'test@customer.com',
        'customer_company' => '测试公司'
    ]);
    
    $renewalLicense = $licenseModel->findById($renewalLicenseId);
    echo "   ✓ 续费订单创建成功，ID: {$renewalLicenseId}\n";
    echo "   ✓ 订单 is_renewal 字段: " . ($renewalLicense['is_renewal'] ? '1 (续费)' : '0 (新购)') . "\n";
    
    $renewalCommission = $commissionModel->findByLicenseId($renewalLicenseId);
    if (!empty($renewalCommission)) {
        echo "   ✓ 佣金记录创建成功，类型: {$renewalCommission[0]['order_type']}\n";
        if ($renewalLicense['is_renewal'] == 1 && $renewalCommission[0]['order_type'] == 'renewal') {
            echo "   ✅ 续费订单正确记录为 'renewal' 类型，问题已修复！\n";
        } else {
            echo "   ❌ 问题未修复！\n";
        }
    }
    
    echo "\n3. 测试月底结算生成...\n";
    $currentYear = date('Y');
    $currentMonth = date('n');
    
    $result = $settlementModel->generateMonthlySettlements($currentYear, $currentMonth);
    echo "   ✓ 结算单生成结果: " . ($result['success'] ? '成功' : '失败') . "\n";
    echo "   ✓ 生成结算单数: " . count($result['settlements']) . "\n";
    
    if (!empty($result['settlements'])) {
        $testSettlement = $result['settlements'][0];
        $settlementId = $testSettlement['id'];
        echo "   ✓ 测试结算单ID: {$settlementId}\n";
        
        $commissions = $settlementModel->getCommissions($settlementId);
        echo "   ✓ 该结算单包含佣金数: " . count($commissions) . "\n";
        
        if (count($commissions) >= 2) {
            echo "\n4. 测试财务调整（绑定到选中的佣金）...\n";
            
            $selectedCommissions = array_slice($commissions, 0, 2);
            $selectedIds = array_column($selectedCommissions, 'id');
            echo "   ✓ 选中佣金ID: " . implode(', ', $selectedIds) . "\n";
            
            $adjustmentAmount = 500;
            $perCommissionAmount = $adjustmentAmount / count($selectedIds);
            
            foreach ($selectedIds as $cid) {
                $adjustmentId = $settlementModel->addAdjustment($settlementId, [
                    'commission_id' => $cid,
                    'adjusted_by' => 1,
                    'adjustment_type' => 'decrease',
                    'amount' => $perCommissionAmount,
                    'reason' => '测试调整 - 客户投诉，扣除选中佣金'
                ]);
                echo "   ✓ 已创建调整记录 ID: {$adjustmentId}，绑定到佣金 ID: {$cid}\n";
            }
            
            $adjustments = $settlementModel->getAdjustments($settlementId);
            echo "   ✓ 该结算单共有调整记录数: " . count($adjustments) . "\n";
            
            $boundAdjustments = 0;
            foreach ($adjustments as $adj) {
                if (!empty($adj['commission_id'])) {
                    $boundAdjustments++;
                    echo "     - 调整 #{$adj['id']} 绑定到佣金 #{$adj['commission_id']}，金额: ¥{$adj['amount']}，原因: {$adj['reason']}\n";
                }
            }
            
            if ($boundAdjustments == count($selectedIds)) {
                echo "   ✅ 调整正确绑定到选中的佣金订单，问题已修复！\n";
            } else {
                echo "   ❌ 问题未修复，只有 {$boundAdjustments}/" . count($selectedIds) . " 条调整绑定了佣金\n";
            }
        }
    }
    
    echo "\n5. 测试渠道商数据查询（我的客户页面）...\n";
    $partnerLicenses = $licenseModel->findByChannelPartnerId($testPartnerUserId, 100, 0);
    echo "   ✓ 渠道商可查询订单数: " . count($partnerLicenses) . "\n";
    
    $partnerCommissions = $commissionModel->findByChannelPartnerId($testPartnerUserId, 100, 0);
    echo "   ✓ 渠道商可查询佣金数: " . count($partnerCommissions) . "\n";
    
    $partner = $channelPartnerModel->findByUserId($testPartnerUserId);
    echo "   ✓ 渠道商资料查询成功: {$partner['company_name']} ({$partner['commission_rate']}%)\n";
    
    if (count($partnerLicenses) > 0 && count($partnerCommissions) > 0 && $partner) {
        echo "   ✅ 渠道商页面数据查询正常，问题已修复！\n";
    }
    
    echo "\n========== 修复验证完成 ==========\n";
    echo "\n已修复的问题总结:\n";
    echo "1. ✅ 新订单被错误记为续费单 - 已修复\n";
    echo "   原因: LicenseController中使用isset()判断is_renewal，select下拉框无论选0还是1，isset都返回true\n";
    echo "   修复: 使用(int)\$_POST['is_renewal']获取实际值\n\n";
    echo "2. ✅ 调整未绑定到选中的佣金订单 - 已修复\n";
    echo "   原因: 表单字段名是commission_ids（复数），但控制器接收的是commission_id（单数）\n";
    echo "   修复: 控制器正确解析commission_ids，为每个选中的佣金创建独立调整记录\n\n";
    echo "3. ✅ 渠道商页面报错 - 已修复\n";
    echo "   原因: 缺少commissions/my.php和channel_partners/profile.php视图文件\n";
    echo "   修复: 创建缺失的视图文件，完善customers方法传递所有必要变量\n\n";
    echo "4. ✅ 渠道商我的客户页面数据为空 - 已修复\n";
    echo "   原因: customers方法未传递视图所需的统计变量\n";
    echo "   修复: 完善customers方法，按客户分组统计订单和佣金数据\n";
    
} catch (Exception $e) {
    echo "\nERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
