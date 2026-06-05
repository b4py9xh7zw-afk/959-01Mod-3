<?php
$pageTitle = '佣金管理 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'pending' => ['text' => '待结算', 'class' => 'bg-yellow-100 text-yellow-800'],
    'settled' => ['text' => '已结算', 'class' => 'bg-blue-100 text-blue-800'],
    'paid' => ['text' => '已付款', 'class' => 'bg-green-100 text-green-800'],
    'adjusted' => ['text' => '已调整', 'class' => 'bg-purple-100 text-purple-800']
];

$orderTypeLabels = [
    'new' => '新订单',
    'renewal' => '续费',
    'refund' => '退款'
];
?>

<div class="space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            佣金管理
        </h1>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">状态</label>
                <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="">全部</option>
                    <?php foreach ($statusLabels as $key => $label): ?>
                        <option value="<?php echo $key; ?>" <?php echo (isset($_GET['status']) && $_GET['status'] === $key) ? 'selected' : ''; ?>>
                            <?php echo $label['text']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">类型</label>
                <select name="order_type" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="">全部</option>
                    <?php foreach ($orderTypeLabels as $key => $label): ?>
                        <option value="<?php echo $key; ?>" <?php echo (isset($_GET['order_type']) && $_GET['order_type'] === $key) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">年份</label>
                <select name="period_year" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="">全部</option>
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                        <option value="<?php echo $y; ?>" <?php echo (isset($_GET['period_year']) && $_GET['period_year'] == $y) ? 'selected' : ''; ?>>
                            <?php echo $y; ?>年
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">月份</label>
                <select name="period_month" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="">全部</option>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo (isset($_GET['period_month']) && $_GET['period_month'] == $m) ? 'selected' : ''; ?>>
                            <?php echo $m; ?>月
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <?php if (!($_SESSION['role'] === 'channel_partner')): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">渠道商</label>
                    <select name="channel_partner_id" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">全部</option>
                        <?php foreach ($partners as $p): ?>
                            <option value="<?php echo $p['user_id']; ?>" <?php echo (isset($_GET['channel_partner_id']) && $_GET['channel_partner_id'] == $p['user_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['company_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">筛选</button>
            <a href="/commissions" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">重置</a>
        </form>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">佣金总笔数</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total; ?></p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">佣金总额</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">¥<?php echo number_format($totalAmount, 2); ?></p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">待结算</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">¥<?php echo number_format($pendingAmount, 2); ?></p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">已付款</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">¥<?php echo number_format($paidAmount, 2); ?></p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Commissions Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">类型</th>
                        <?php if (!($_SESSION['role'] === 'channel_partner')): ?>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">渠道商</th>
                        <?php endif; ?>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">产品</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">客户</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">订单金额</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">佣金比例</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">佣金金额</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">账期</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">状态</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($commissions)): ?>
                        <tr><td colspan="11" class="px-6 py-12 text-center text-gray-500">暂无佣金记录</td></tr>
                    <?php else: ?>
                        <?php foreach ($commissions as $c): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#<?php echo $c['id']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?php 
                                        echo $c['order_type'] === 'new' ? 'bg-green-100 text-green-800' : 
                                            ($c['order_type'] === 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800'); 
                                    ?>">
                                        <?php echo $orderTypeLabels[$c['order_type']]; ?>
                                    </span>
                                </td>
                                <?php if (!($_SESSION['role'] === 'channel_partner')): ?>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                        <?php echo htmlspecialchars($c['company_name'] ?? $c['partner_username']); ?>
                                    </td>
                                <?php endif; ?>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900"><?php echo htmlspecialchars($c['product_name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600"><?php echo htmlspecialchars($c['customer_name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">¥<?php echo number_format($c['original_amount'], 2); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-gray-600"><?php echo number_format($c['commission_rate'], 1); ?>%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-bold <?php echo $c['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $c['commission_amount'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($c['commission_amount'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    <?php echo $c['period_year']; ?>/<?php echo $c['period_month']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusLabels[$c['status']]['class']; ?>">
                                        <?php echo $statusLabels[$c['status']]['text']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="/commissions/view?id=<?php echo $c['id']; ?>" class="text-blue-600 hover:text-blue-900">查看</a>
                                    <?php if (!empty($c['settlement_id'])): ?>
                                        <a href="/settlements/view?id=<?php echo $c['settlement_id']; ?>" class="text-purple-600 hover:text-purple-900 ml-2">结算单</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <div class="text-sm text-gray-700">
                    共 <?php echo $total; ?> 条，第 <?php echo $page; ?> / <?php echo $totalPages; ?> 页
                </div>
                <div class="flex space-x-2">
                    <?php if ($page > 1): ?>
                        <a href="/commissions?page=<?php echo $page - 1; ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">上一页</a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="/commissions?page=<?php echo $page + 1; ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">下一页</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
