<?php $pageTitle = '我的佣金'; require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">我的佣金</h1>
    <p class="text-gray-600">查看您的所有佣金记录和统计数据</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">总佣金</p>
                <p class="text-3xl font-bold text-gray-800">¥<?php echo number_format($totalAmount, 2); ?></p>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">待结算</p>
                <p class="text-3xl font-bold text-yellow-600">¥<?php echo number_format($pendingAmount, 2); ?></p>
            </div>
            <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">已结算</p>
                <p class="text-3xl font-bold text-green-600">¥<?php echo number_format($settledAmount, 2); ?></p>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
</div>

<?php if ($partner): ?>
<div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">佣金比例</h3>
    <div class="flex items-center space-x-4">
        <div class="flex-1">
            <div class="w-full bg-gray-200 rounded-full h-4">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-4 rounded-full transition-all duration-500" style="width: <?php echo min(100, $partner['commission_rate']); ?>%"></div>
            </div>
        </div>
        <span class="text-2xl font-bold text-blue-600"><?php echo $partner['commission_rate']; ?>%</span>
    </div>
</div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
    <div class="p-6 border-b border-gray-100">
        <div class="flex flex-wrap gap-4 items-center justify-between">
            <form method="GET" action="/commissions/my" class="flex flex-wrap gap-4 items-center">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">状态</label>
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">全部</option>
                        <option value="pending" <?php echo ($status ?? '') === 'pending' ? 'selected' : ''; ?>>待结算</option>
                        <option value="settled" <?php echo ($status ?? '') === 'settled' ? 'selected' : ''; ?>>已结算</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">年份</label>
                    <select name="period_year" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">全部</option>
                        <?php foreach (range(date('Y'), date('Y') - 2) as $y): ?>
                            <option value="<?php echo $y; ?>" <?php echo ($periodYear ?? '') == $y ? 'selected' : ''; ?>><?php echo $y; ?>年</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">月份</label>
                    <select name="period_month" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">全部</option>
                        <?php foreach (range(1, 12) as $m): ?>
                            <option value="<?php echo $m; ?>" <?php echo ($periodMonth ?? '') == $m ? 'selected' : ''; ?>><?php echo $m; ?>月</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="self-end">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">筛选</button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($commissions)): ?>
    <div class="p-12 text-center">
        <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
        <p class="text-gray-500 text-lg">暂无佣金记录</p>
        <p class="text-gray-400 mt-1">当您的客户购买或续费许可证时，将自动生成佣金记录</p>
    </div>
    <?php else: ?>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">订单号</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">产品</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">类型</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">订单金额</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">佣金比例</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">佣金金额</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">账期</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">状态</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($commissions as $comm): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono text-gray-900"><?php echo htmlspecialchars($comm['license_key'] ?? '-'); ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-900"><?php echo htmlspecialchars($comm['product_name'] ?? '-'); ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php
                        $typeMap = [
                            'new' => ['label' => '新购', 'class' => 'bg-blue-100 text-blue-800'],
                            'renewal' => ['label' => '续费', 'class' => 'bg-green-100 text-green-800'],
                            'refund' => ['label' => '退款', 'class' => 'bg-red-100 text-red-800']
                        ];
                        $type = $typeMap[$comm['order_type']] ?? ['label' => $comm['order_type'], 'class' => 'bg-gray-100 text-gray-800'];
                        ?>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full <?php echo $type['class']; ?>">
                            <?php echo $type['label']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-900">¥<?php echo number_format($comm['original_amount'], 2); ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600"><?php echo $comm['commission_rate']; ?>%</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-bold <?php echo $comm['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            ¥<?php echo number_format($comm['commission_amount'], 2); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-600"><?php echo $comm['period_year']; ?>年<?php echo $comm['period_month']; ?>月</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php
                        $statusMap = [
                            'pending' => ['label' => '待结算', 'class' => 'bg-yellow-100 text-yellow-800'],
                            'settled' => ['label' => '已结算', 'class' => 'bg-green-100 text-green-800']
                        ];
                        $statusInfo = $statusMap[$comm['status']] ?? ['label' => $comm['status'], 'class' => 'bg-gray-100 text-gray-800'];
                        ?>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full <?php echo $statusInfo['class']; ?>">
                            <?php echo $statusInfo['label']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="/commissions/view?id=<?php echo $comm['id']; ?>" class="text-blue-600 hover:text-blue-900">详情</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <div class="text-sm text-gray-600">
            共 <?php echo $total; ?> 条记录，第 <?php echo $page; ?> / <?php echo $totalPages; ?> 页
        </div>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?>
                <a href="/commissions/my?page=<?php echo $page - 1; ?><?php echo $status ? '&status=' . urlencode($status) : ''; ?><?php echo $periodYear ? '&period_year=' . $periodYear : ''; ?><?php echo $periodMonth ? '&period_month=' . $periodMonth : ''; ?>" 
                   class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">上一页</a>
            <?php endif; ?>
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <a href="/commissions/my?page=<?php echo $i; ?><?php echo $status ? '&status=' . urlencode($status) : ''; ?><?php echo $periodYear ? '&period_year=' . $periodYear : ''; ?><?php echo $periodMonth ? '&period_month=' . $periodMonth : ''; ?>" 
                   class="px-4 py-2 rounded-lg <?php echo $i == $page ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="/commissions/my?page=<?php echo $page + 1; ?><?php echo $status ? '&status=' . urlencode($status) : ''; ?><?php echo $periodYear ? '&period_year=' . $periodYear : ''; ?><?php echo $periodMonth ? '&period_month=' . $periodMonth : ''; ?>" 
                   class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">下一页</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
