<?php
$pageTitle = '我的结算单 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'pending' => ['text' => '待确认', 'class' => 'bg-yellow-100 text-yellow-800'],
    'confirmed' => ['text' => '已确认', 'class' => 'bg-blue-100 text-blue-800'],
    'paid' => ['text' => '已付款', 'class' => 'bg-green-100 text-green-800'],
    'disputed' => ['text' => '有争议', 'class' => 'bg-red-100 text-red-800']
];
?>

<div class="space-y-8">
    <div>
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            我的结算单
        </h1>
        <p class="text-gray-500 mt-1">
            渠道商: <?php echo htmlspecialchars($partner['company_name'] ?? $_SESSION['username']); ?>
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">结算单总数</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total; ?></p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">累计佣金</p>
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
                    <p class="text-3xl font-bold text-yellow-600 mt-2">¥<?php echo number_format($pendingTotal, 2); ?></p>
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
                    <p class="text-gray-600 text-sm font-medium">佣金比例</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo number_format($partner['commission_rate'] ?? 0, 1); ?>%</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>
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
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">筛选</button>
            <a href="/settlements/my" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">重置</a>
        </form>
    </div>

    <!-- Settlements List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">结算单号</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">账期</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">佣金总额</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">调整</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">应付金额</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">状态</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($settlements)): ?>
                        <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">暂无结算单</td></tr>
                    <?php else: ?>
                        <?php foreach ($settlements as $s): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-sm text-blue-600">
                                    <?php echo htmlspecialchars($s['settlement_no']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    <?php echo $s['period_year']; ?>年<?php echo $s['period_month']; ?>月
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900 font-medium">
                                    ¥<?php echo number_format($s['total_commission'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right <?php echo $s['total_adjustment'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $s['total_adjustment'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($s['total_adjustment'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-lg font-bold text-purple-600">
                                    ¥<?php echo number_format($s['final_amount'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusLabels[$s['status']]['class']; ?>">
                                        <?php echo $statusLabels[$s['status']]['text']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="/settlements/view?id=<?php echo $s['id']; ?>" class="text-blue-600 hover:text-blue-900">查看</a>
                                    <?php if ($s['status'] !== 'paid'): ?>
                                        <button onclick="document.getElementById('disputeModal-<?php echo $s['id']; ?>').classList.remove('hidden')"
                                                class="text-red-600 hover:text-red-900">争议
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div id="disputeModal-<?php echo $s['id']; ?>" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                                <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                                    <h3 class="text-xl font-bold mb-4">提交争议</h3>
                                    <form method="POST" action="/settlements/dispute">
                                        <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">争议原因</label>
                                            <textarea name="remark" rows="4" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                                                      placeholder="请详细描述您对该结算单的争议原因..."></textarea>
                                        </div>
                                        <div class="flex justify-end space-x-2">
                                            <button type="button" onclick="document.getElementById('disputeModal-<?php echo $s['id']; ?>').classList.add('hidden')"
                                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">取消
                                            </button>
                                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">提交争议</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <div class="text-sm text-gray-700">
                    共 <?php echo $total; ?> 条，第 <?php echo $page; ?> / <?php echo $totalPages; ?> 页
                </div>
                <div class="flex space-x-2">
                    <?php if ($page > 1): ?>
                        <a href="/settlements/my?page=<?php echo $page - 1; ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">上一页</a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="/settlements/my?page=<?php echo $page + 1; ?>" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">下一页</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
