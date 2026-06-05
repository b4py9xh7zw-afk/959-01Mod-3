<?php
$pageTitle = '生成月度结算单 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-3xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            生成月度结算单
        </h1>
        <p class="text-gray-500 mt-1">批量生成本月所有渠道商的待结算清单</p>
    </div>

    <?php if (!empty($pendingSummary)): ?>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h2 class="text-lg font-bold text-blue-800 mb-4">待结算数据预览</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="bg-white rounded-lg p-4">
                    <p class="text-sm text-blue-600">待结算渠道商</p>
                    <p class="text-2xl font-bold text-blue-800"><?php echo $pendingSummary['partner_count']; ?> 家</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <p class="text-sm text-green-600">待结算佣金笔数</p>
                    <p class="text-2xl font-bold text-green-800"><?php echo $pendingSummary['commission_count']; ?> 笔</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <p class="text-sm text-purple-600">待结算佣金总额</p>
                    <p class="text-2xl font-bold text-purple-800">¥<?php echo number_format($pendingSummary['total_amount'], 2); ?></p>
                </div>
            </div>

            <?php if (!empty($pendingSummary['partners'])): ?>
                <div class="bg-white rounded-lg border border-blue-100">
                    <div class="p-3 border-b border-blue-100 bg-blue-50/50">
                        <p class="text-sm font-medium text-blue-800">渠道商明细</p>
                    </div>
                    <div class="divide-y divide-blue-50 max-h-64 overflow-y-auto">
                        <?php foreach ($pendingSummary['partners'] as $p): ?>
                            <div class="flex justify-between items-center p-3 hover:bg-blue-50/30">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($p['company_name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo $p['commission_count']; ?> 笔佣金</p>
                                </div>
                                <p class="font-bold text-green-600">¥<?php echo number_format($p['total_amount'], 2); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">结算参数</h2>
        </div>
        <form method="POST" action="/settlements/generate" class="p-6">
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">结算年份 *</label>
                        <select name="year" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg">
                            <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo (isset($_POST['year']) && $_POST['year'] == $y) ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>年
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">结算月份 *</label>
                        <select name="month" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg">
                            <?php 
                            $currentMonth = date('n');
                            for ($m = 1; $m <= 12; $m++): 
                            ?>
                                <option value="<?php echo $m; ?>" <?php echo $m == $currentMonth ? 'selected' : ''; ?>>
                                    <?php echo $m; ?>月
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">备注 (可选)</label>
                    <textarea name="remark" rows="2"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="例如：2024年3月正常结算..."></textarea>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">生成说明</p>
                            <ul class="text-sm text-yellow-700 mt-1 space-y-1 list-disc list-inside">
                                <li>系统将自动为每个有未结算佣金的渠道商生成一份结算单</li>
                                <li>只有状态为"待结算"的佣金会被纳入本月结算</li>
                                <li>已生成过结算单的佣金不会重复结算</li>
                                <li>生成后结算单状态为"待确认"，财务确认后生效</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <?php if (empty($pendingSummary) || $pendingSummary['partner_count'] == 0): ?>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-gray-600 font-medium">当前没有待结算的佣金数据</p>
                        <p class="text-sm text-gray-500 mt-1">请先添加带有渠道商信息的授权订单</p>
                    </div>
                <?php endif; ?>

                <div class="flex justify-end space-x-4 pt-4">
                    <a href="/settlements" 
                       class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors font-medium">
                        返回列表
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all font-medium transform hover:scale-105 shadow-lg"
                            <?php if (empty($pendingSummary) || $pendingSummary['partner_count'] == 0) echo 'disabled'; ?>>
                        🚀 生成月度结算单
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
