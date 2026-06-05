<?php
$pageTitle = '佣金详情 - 许可证管理平台';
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

<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            佣金详情
        </h1>
        <div class="space-x-2">
            <a href="/commissions" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                返回列表
            </a>
            <?php if (!empty($commission['settlement_id'])): ?>
                <a href="/settlements/view?id=<?php echo $commission['settlement_id']; ?>"
                   class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                    查看结算单
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full <?php
                            echo $commission['order_type'] === 'new' ? 'bg-green-100 text-green-800' :
                                ($commission['order_type'] === 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800');
                        ?>">
                            <?php echo $orderTypeLabels[$commission['order_type']]; ?>
                        </span>
                        <span class="ml-2 px-3 py-1 inline-flex text-sm font-semibold rounded-full <?php echo $statusLabels[$commission['status']]['class']; ?>">
                            <?php echo $statusLabels[$commission['status']]['text']; ?>
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">佣金金额</p>
                        <p class="text-3xl font-bold <?php echo $commission['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo $commission['commission_amount'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($commission['commission_amount'], 2); ?>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">佣金ID</p>
                        <p class="text-gray-900 font-medium">#<?php echo $commission['id']; ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">账期</p>
                        <p class="text-gray-900"><?php echo $commission['period_year']; ?>年<?php echo $commission['period_month']; ?>月</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">订单金额</p>
                        <p class="text-gray-900">¥<?php echo number_format($commission['original_amount'], 2); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">佣金比例</p>
                        <p class="text-gray-900"><?php echo number_format($commission['commission_rate'], 1); ?>%</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">创建时间</p>
                        <p class="text-gray-900"><?php echo date('Y-m-d H:i:s', strtotime($commission['created_at'])); ?></p>
                    </div>
                    <?php if (!empty($commission['settlement_id'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">关联结算单</p>
                            <a href="/settlements/view?id=<?php echo $commission['settlement_id']; ?>"
                               class="text-blue-600 hover:underline font-medium">
                                #<?php echo $commission['settlement_id']; ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance'): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-4">调整佣金</h2>
                <form method="POST" action="/commissions/adjust" class="space-y-4">
                    <input type="hidden" name="id" value="<?php echo $commission['id']; ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">调整类型</label>
                            <select name="adjustment_type" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                                <option value="increase">增加佣金</option>
                                <option value="decrease">扣除佣金</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">调整金额 (¥)</label>
                            <input type="number" name="amount" step="0.01" min="0.01" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">调整原因 *</label>
                        <textarea name="reason" rows="2" required class="w-full border border-gray-300 rounded-lg px-4 py-2"
                                  placeholder="请填写调整原因，该原因将记录在案..."></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
                            提交调整
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">关联许可证</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">产品名称</p>
                        <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($commission['product_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">许可证密钥</p>
                        <a href="/licenses/view?id=<?php echo $commission['license_id']; ?>"
                           class="text-blue-600 hover:underline font-mono text-sm">
                            <?php echo htmlspecialchars(substr($commission['license_key'], 0, 20)) . '...'; ?>
                        </a>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">客户</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($commission['customer_name'] ?? 'N/A'); ?></p>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($commission['customer_email'] ?? ''); ?></p>
                    </div>
                </div>
            </div>

            <?php if (($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance') && !empty($commission['partner_name'])): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">渠道商信息</h3>
                <div class="space-y-2">
                    <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($commission['partner_name']); ?></p>
                    <a href="/channel-partners/view?id=<?php echo $commission['channel_partner_id']; ?>"
                       class="text-blue-600 text-sm hover:underline">查看渠道商详情 →</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
