<?php
$pageTitle = '调整结算单 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-4xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            调整结算单
        </h1>
        <p class="text-gray-500 mt-1">结算单号: <?php echo htmlspecialchars($settlement['settlement_no']); ?></p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">当前结算信息</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">渠道商</p>
                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($settlement['company_name']); ?></p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">账期</p>
                    <p class="font-medium text-gray-900">
                        <?php echo $settlement['period_year']; ?>年<?php echo $settlement['period_month']; ?>月
                    </p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">佣金总额</p>
                    <p class="font-bold text-green-600">¥<?php echo number_format($settlement['total_commission'], 2); ?></p>
                </div>
                <div class="bg-purple-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500">当前应付</p>
                    <p class="font-bold text-purple-600">¥<?php echo number_format($settlement['final_amount'], 2); ?></p>
                </div>
            </div>

            <?php if (!empty($commissions)): ?>
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-3">可调整的佣金明细</h3>
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="rounded">
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">类型</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">产品</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">客户</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">订单金额</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">佣金金额</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($commissions as $c): ?>
                                    <tr class="hover:bg-gray-50 commission-row" data-id="<?php echo $c['id']; ?>">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" class="commission-checkbox rounded" 
                                                   value="<?php echo $c['id']; ?>"
                                                   onchange="updateSelectedCommission()">
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?php 
                                                echo $c['order_type'] === 'new' ? 'bg-green-100 text-green-800' : 
                                                    ($c['order_type'] === 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800'); 
                                            ?>">
                                                <?php echo $c['order_type'] === 'new' ? '新订单' : ($c['order_type'] === 'renewal' ? '续费' : '退款'); ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-900"><?php echo htmlspecialchars($c['product_name']); ?></td>
                                        <td class="px-4 py-3 text-gray-600"><?php echo htmlspecialchars($c['customer_name']); ?></td>
                                        <td class="px-4 py-3 text-right text-gray-900">¥<?php echo number_format($c['original_amount'], 2); ?></td>
                                        <td class="px-4 py-3 text-right font-medium <?php echo $c['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                            ¥<?php echo number_format($c['commission_amount'], 2); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">
                        已选择 <span id="selectedCount" class="font-bold text-blue-600">0</span> 条佣金记录
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-orange-50 to-red-50 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">调整信息</h2>
        </div>
        <form method="POST" action="/settlements/adjust" class="p-6">
            <input type="hidden" name="id" value="<?php echo $settlement['id']; ?>">
            <input type="hidden" name="commission_ids" id="commissionIdsInput" value="">

            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">调整类型 *</label>
                        <select name="adjustment_type" id="adjustmentType" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-lg">
                            <option value="">请选择调整类型</option>
                            <option value="increase">增加佣金</option>
                            <option value="decrease">扣除佣金</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">调整金额 (¥) *</label>
                        <input type="number" name="amount" id="amountInput" step="0.01" min="0.01" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-lg"
                               placeholder="请输入调整金额">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">调整原因 *</label>
                    <textarea name="reason" rows="4" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                              placeholder="请详细描述调整原因，该原因将永久记录在对账单中，渠道商可见..."></textarea>
                    <p class="text-sm text-red-500 mt-1">⚠️ 调整原因必须填写，且会作为审计记录永久保存</p>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">调整预览</p>
                            <p class="text-sm text-yellow-700 mt-1">
                                当前应付: <span class="font-bold">¥<?php echo number_format($settlement['final_amount'], 2); ?></span>
                                <span id="adjustPreview" class="ml-2"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-4">
                    <a href="/settlements/view?id=<?php echo $settlement['id']; ?>" 
                       class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors font-medium">
                        取消
                    </a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg hover:from-orange-600 hover:to-red-600 transition-all font-medium transform hover:scale-105 shadow-lg">
                        确认调整
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function toggleSelectAll() {
    const checkboxes = document.querySelectorAll('.commission-checkbox');
    const selectAll = document.getElementById('selectAll');
    checkboxes.forEach(cb => {
        cb.checked = selectAll.checked;
    });
    updateSelectedCommission();
}

function updateSelectedCommission() {
    const checkboxes = document.querySelectorAll('.commission-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    document.getElementById('commissionIdsInput').value = ids.join(',');
    document.getElementById('selectedCount').textContent = ids.length;
}

document.getElementById('amountInput').addEventListener('input', updatePreview);
document.getElementById('adjustmentType').addEventListener('change', updatePreview);

function updatePreview() {
    const type = document.getElementById('adjustmentType').value;
    const amount = parseFloat(document.getElementById('amountInput').value) || 0;
    const current = <?php echo $settlement['final_amount']; ?>;
    const previewEl = document.getElementById('adjustPreview');

    if (type && amount > 0) {
        const newAmount = type === 'increase' ? current + amount : current - amount;
        const sign = type === 'increase' ? '+' : '-';
        previewEl.innerHTML = `→ ${sign}¥${amount.toFixed(2)} = <span class="font-bold">¥${newAmount.toFixed(2)}</span>`;
    } else {
        previewEl.innerHTML = '';
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
