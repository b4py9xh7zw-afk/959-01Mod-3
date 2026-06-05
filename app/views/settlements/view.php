<?php
$pageTitle = '结算单详情 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'pending' => ['text' => '待确认', 'class' => 'bg-yellow-100 text-yellow-800'],
    'confirmed' => ['text' => '已确认', 'class' => 'bg-blue-100 text-blue-800'],
    'paid' => ['text' => '已付款', 'class' => 'bg-green-100 text-green-800'],
    'disputed' => ['text' => '有争议', 'class' => 'bg-red-100 text-red-800']
];

$orderTypeLabels = [
    'new' => '新订单',
    'renewal' => '续费',
    'refund' => '退款'
];
?>

<div class="space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                结算单详情
            </h1>
            <p class="text-gray-500 mt-1">单号: <?php echo htmlspecialchars($settlement['settlement_no']); ?></p>
        </div>
        <div class="space-x-2">
            <a href="/settlements" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">返回列表</a>
            <?php if (($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance') && $settlement['status'] === 'pending'): ?>
                <form method="POST" action="/settlements/confirm" class="inline">
                    <input type="hidden" name="id" value="<?php echo $settlement['id']; ?>">
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                        确认结算
                    </button>
                </form>
            <?php endif; ?>
            <?php if (($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance') && $settlement['status'] === 'confirmed'): ?>
                <form method="POST" action="/settlements/paid" class="inline">
                    <input type="hidden" name="id" value="<?php echo $settlement['id']; ?>">
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                        标记已付款
                    </button>
                </form>
            <?php endif; ?>
            <?php if (($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance') && $settlement['status'] !== 'paid'): ?>
                <a href="/settlements/adjust?id=<?php echo $settlement['id']; ?>" 
                   class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
                    调整金额
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Settlement Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">基本信息</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">账期</p>
                        <p class="text-lg font-medium text-gray-900">
                            <?php echo $settlement['period_year']; ?>年<?php echo $settlement['period_month']; ?>月
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">状态</p>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusLabels[$settlement['status']]['class']; ?>">
                            <?php echo $statusLabels[$settlement['status']]['text']; ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">创建时间</p>
                        <p class="text-gray-900"><?php echo date('Y-m-d H:i:s', strtotime($settlement['created_at'])); ?></p>
                    </div>
                    <?php if (!empty($settlement['confirmed_at'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">确认时间</p>
                            <p class="text-gray-900"><?php echo date('Y-m-d H:i:s', strtotime($settlement['confirmed_at'])); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($settlement['paid_at'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">付款时间</p>
                            <p class="text-gray-900"><?php echo date('Y-m-d H:i:s', strtotime($settlement['paid_at'])); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($settlement['confirmed_by_name'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">确认人</p>
                            <p class="text-gray-900"><?php echo htmlspecialchars($settlement['confirmed_by_name']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($settlement['remark'])): ?>
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">备注</p>
                            <p class="text-gray-900"><?php echo htmlspecialchars($settlement['remark']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Amount Summary -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <h2 class="text-xl font-bold mb-4">金额汇总</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-white/10 backdrop-blur rounded-lg p-4">
                        <p class="text-blue-100 text-sm">佣金总额</p>
                        <p class="text-3xl font-bold mt-1">¥<?php echo number_format($settlement['total_commission'], 2); ?></p>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-lg p-4">
                        <p class="text-blue-100 text-sm">调整金额</p>
                        <p class="text-3xl font-bold mt-1 <?php echo $settlement['total_adjustment'] >= 0 ? 'text-green-300' : 'text-red-300'; ?>">
                            <?php echo $settlement['total_adjustment'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($settlement['total_adjustment'], 2); ?>
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-lg p-4">
                        <p class="text-blue-100 text-sm">应付金额</p>
                        <p class="text-3xl font-bold mt-1">¥<?php echo number_format($settlement['final_amount'], 2); ?></p>
                    </div>
                </div>
            </div>

            <!-- Commission Details -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">佣金明细 (<?php echo count($commissions); ?> 条)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">类型</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">许可证</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">产品</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">客户</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">订单金额</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">佣金比例</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">佣金金额</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (empty($commissions)): ?>
                                <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">暂无佣金记录</td></tr>
                            <?php else: ?>
                                <?php foreach ($commissions as $c): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?php 
                                                echo $c['order_type'] === 'new' ? 'bg-green-100 text-green-800' : 
                                                    ($c['order_type'] === 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800'); 
                                            ?>">
                                                <?php echo $orderTypeLabels[$c['order_type']]; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">
                                            <a href="/licenses/view?id=<?php echo $c['license_id']; ?>" class="text-blue-600 hover:text-blue-900">
                                                <?php echo htmlspecialchars(substr($c['license_key'], 0, 12)) . '...'; ?>
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-900"><?php echo htmlspecialchars($c['product_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600"><?php echo htmlspecialchars($c['customer_name']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">¥<?php echo number_format($c['original_amount'], 2); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600"><?php echo number_format($c['commission_rate'], 2); ?>%</td>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold <?php echo $c['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                            <?php echo $c['commission_amount'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($c['commission_amount'], 2); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Adjustment History -->
            <?php if (!empty($adjustments)): ?>
                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-800">调整记录 (<?php echo count($adjustments); ?> 条)</h2>
                    </div>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($adjustments as $adj): ?>
                            <div class="p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?php 
                                                echo $adj['adjustment_type'] === 'increase' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; 
                                            ?>">
                                                <?php echo $adj['adjustment_type'] === 'increase' ? '增加' : '扣除'; ?>
                                            </span>
                                            <span class="text-lg font-bold <?php echo $adj['adjustment_type'] === 'increase' ? 'text-green-600' : 'text-red-600'; ?>">
                                                <?php echo $adj['adjustment_type'] === 'increase' ? '+' : '-'; ?>¥<?php echo number_format($adj['amount'], 2); ?>
                                            </span>
                                        </div>
                                        <p class="text-gray-700 text-sm"><strong>调整原因:</strong> <?php echo htmlspecialchars($adj['reason']); ?></p>
                                        <p class="text-gray-500 text-xs mt-1">
                                            操作人: <?php echo htmlspecialchars($adj['adjusted_by_name']); ?> | 
                                            时间: <?php echo date('Y-m-d H:i:s', strtotime($adj['created_at'])); ?>
                                            <?php if (!empty($adj['commission_id'])): ?>
                                                | 关联佣金: #<?php echo $adj['commission_id']; ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Partner Info Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">渠道商信息</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">公司名称</p>
                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($settlement['company_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">联系人</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($settlement['contact_name'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">联系电话</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($settlement['contact_phone'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">开户银行</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($settlement['bank_name'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">银行账号</p>
                        <p class="font-mono text-gray-900"><?php echo htmlspecialchars($settlement['bank_account'] ?? '-'); ?></p>
                    </div>
                </div>
            </div>

            <?php if ($_SESSION['role'] === 'channel_partner' && $settlement['status'] !== 'paid'): ?>
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">提交争议</h2>
                    <form method="POST" action="/settlements/dispute">
                        <input type="hidden" name="id" value="<?php echo $settlement['id']; ?>">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">争议原因</label>
                            <textarea name="remark" rows="4" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                                      placeholder="请详细描述您对该结算单的争议原因..."></textarea>
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                            提交争议
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
