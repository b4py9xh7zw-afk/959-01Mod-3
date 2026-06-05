<?php
$pageTitle = '许可证详情 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'active' => ['text' => '活跃', 'class' => 'bg-green-100 text-green-800'],
    'inactive' => ['text' => '未激活', 'class' => 'bg-gray-100 text-gray-800'],
    'expired' => ['text' => '已过期', 'class' => 'bg-yellow-100 text-yellow-800'],
    'revoked' => ['text' => '已吊销', 'class' => 'bg-red-100 text-red-800']
];

$typeLabels = [
    'trial' => '试用',
    'annual' => '年度',
    'perpetual' => '永久',
    'subscription' => '订阅'
];
?>

<div class="max-w-6xl mx-auto space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                许可证详情
            </h1>
            <p class="text-gray-500 mt-1">密钥: <?php echo htmlspecialchars(substr($license['license_key'], 0, 20)) . '...'; ?></p>
        </div>
        <div class="flex space-x-2">
            <a href="/dashboard/licenses" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-colors">
                ← 返回列表
            </a>
            <?php if (($license['status'] === 'active' || $license['status'] === 'inactive') && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance')): ?>
                <button onclick="document.getElementById('refundModal').classList.remove('hidden')"
                        class="px-4 py-2 bg-red-500 text-white rounded-lg font-semibold hover:bg-red-600 transition-colors">
                    退款
                </button>
            <?php endif; ?>
            <?php if ($license['status'] === 'active' && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance')): ?>
                <button onclick="document.getElementById('renewalModal').classList.remove('hidden')"
                        class="px-4 py-2 bg-green-500 text-white rounded-lg font-semibold hover:bg-green-600 transition-colors">
                    续费
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- License Key Card -->
            <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-xl shadow-lg p-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-sm">许可证密钥</p>
                        <code id="licenseKey" class="text-xl font-mono mt-2 block break-all select-all">
                            <?php echo htmlspecialchars($license['license_key']); ?>
                        </code>
                    </div>
                    <button onclick="copyLicenseKey()" class="bg-white/10 hover:bg-white/20 px-3 py-1 rounded-lg text-sm transition-colors">
                        复制
                    </button>
                </div>
                <div class="flex space-x-4 mt-4">
                    <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full <?php echo $statusLabels[$license['status']]['class']; ?>">
                        <?php echo $statusLabels[$license['status']]['text']; ?>
                    </span>
                    <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                        <?php echo $typeLabels[$license['license_type']]; ?>
                    </span>
                    <?php if ($license['is_renewal']): ?>
                        <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-purple-100 text-purple-800">
                            续费订单
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">基本信息</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">产品名称</p>
                        <p class="text-lg text-gray-900 font-medium"><?php echo htmlspecialchars($license['product_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">分配用户</p>
                        <p class="text-lg text-gray-900"><?php echo htmlspecialchars($license['username'] ?? 'N/A'); ?></p>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($license['email'] ?? ''); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">创建时间</p>
                        <p class="text-gray-900"><?php echo date('Y-m-d H:i:s', strtotime($license['created_at'])); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">过期时间</p>
                        <p class="text-gray-900">
                            <?php
                            if ($license['license_type'] === 'perpetual') {
                                echo '永久有效';
                            } elseif (!empty($license['end_date'])) {
                                echo date('Y-m-d', strtotime($license['end_date']));
                            } elseif (!empty($license['expires_at'])) {
                                echo date('Y-m-d H:i:s', strtotime($license['expires_at']));
                            } else {
                                echo '永不过期';
                            }
                            ?>
                        </p>
                    </div>
                    <?php if (!empty($license['start_date'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">开始时间</p>
                            <p class="text-gray-900"><?php echo date('Y-m-d', strtotime($license['start_date'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Customer Info -->
            <?php if (!empty($license['customer_name']) || !empty($license['customer_email'])): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">客户信息</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php if (!empty($license['customer_name'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">客户名称</p>
                            <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($license['customer_name']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($license['customer_email'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">客户邮箱</p>
                            <p class="text-gray-900"><?php echo htmlspecialchars($license['customer_email']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($license['customer_company'])): ?>
                        <div>
                            <p class="text-sm text-gray-500">客户公司</p>
                            <p class="text-gray-900"><?php echo htmlspecialchars($license['customer_company']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Financial Info -->
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance' || $_SESSION['role'] === 'channel_partner'): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">财务信息</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">原价</p>
                        <p class="text-xl font-bold text-gray-900">
                            ¥<?php echo number_format($license['original_amount'] ?? 0, 2); ?>
                        </p>
                    </div>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">折扣率</p>
                        <p class="text-xl font-bold text-blue-600">
                            <?php echo number_format($license['discount_rate'] ?? 0, 1); ?>%
                        </p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">实付金额</p>
                        <p class="text-xl font-bold text-green-600">
                            ¥<?php echo number_format($license['final_amount'] ?? 0, 2); ?>
                        </p>
                    </div>
                    <?php if ($license['renewal_amount'] > 0): ?>
                        <div class="bg-purple-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">续费金额</p>
                            <p class="text-xl font-bold text-purple-600">
                                ¥<?php echo number_format($license['renewal_amount'] ?? 0, 2); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    <?php if ($license['refund_amount'] > 0): ?>
                        <div class="bg-red-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">退款金额</p>
                            <p class="text-xl font-bold text-red-600">
                                -¥<?php echo number_format($license['refund_amount'] ?? 0, 2); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php if (!empty($license['channel_partner_id'])): ?>
                            <div>
                                <p class="text-sm text-gray-500">来源渠道</p>
                                <p class="text-gray-900 font-medium">
                                    <?php echo htmlspecialchars($license['channel_partner_name'] ?? 'ID:' . $license['channel_partner_id']); ?>
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <a href="/channel-partners/view?id=<?php echo $license['channel_partner_id']; ?>"
                                           class="text-blue-600 text-sm ml-2">查看</a>
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($license['customer_owner_id'])): ?>
                            <div>
                                <p class="text-sm text-gray-500">客户归属</p>
                                <p class="text-gray-900">
                                    <?php echo htmlspecialchars($license['customer_owner_name'] ?? 'ID:' . $license['customer_owner_id']); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Commissions -->
            <?php if (!empty($commissions) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance' || $_SESSION['role'] === 'channel_partner')): ?>
            <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">佣金记录 (<?php echo count($commissions); ?>)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">类型</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">金额</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">比例</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">佣金</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">账期</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">状态</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($commissions as $c): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php
                                            echo $c['order_type'] === 'new' ? 'bg-green-100 text-green-800' :
                                                ($c['order_type'] === 'renewal' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800');
                                        ?>">
                                            <?php echo $c['order_type'] === 'new' ? '新订单' : ($c['order_type'] === 'renewal' ? '续费' : '退款'); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-900">¥<?php echo number_format($c['original_amount'], 2); ?></td>
                                    <td class="px-6 py-3 text-gray-600"><?php echo number_format($c['commission_rate'], 1); ?>%</td>
                                    <td class="px-6 py-3 font-bold <?php echo $c['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?php echo $c['commission_amount'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($c['commission_amount'], 2); ?>
                                    </td>
                                    <td class="px-6 py-3 text-gray-600"><?php echo $c['period_year']; ?>/<?php echo $c['period_month']; ?></td>
                                    <td class="px-6 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php
                                            echo $c['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                                ($c['status'] === 'paid' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800');
                                        ?>">
                                            <?php
                                            echo $c['status'] === 'pending' ? '待结算' :
                                                ($c['status'] === 'paid' ? '已付款' : '已结算');
                                            ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Admin Actions -->
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">管理员操作</h2>
                <div class="flex space-x-4">
                    <button
                        onclick="document.getElementById('updateForm').classList.toggle('hidden')"
                        class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
                    >
                        编辑许可证
                    </button>
                    <form method="POST" action="/licenses/delete" onsubmit="return confirm('确定要删除此许可证吗？');" class="inline">
                        <input type="hidden" name="id" value="<?php echo $license['id']; ?>">
                        <button
                            type="submit"
                            class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
                        >
                            删除许可证
                        </button>
                    </form>
                </div>

                <form id="updateForm" method="POST" action="/licenses/update" class="hidden mt-6 space-y-4 bg-gray-50 p-6 rounded-lg">
                    <input type="hidden" name="id" value="<?php echo $license['id']; ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="product_name" class="block text-sm font-medium text-gray-700 mb-2">产品名称</label>
                            <input
                                type="text"
                                id="product_name"
                                name="product_name"
                                value="<?php echo htmlspecialchars($license['product_name']); ?>"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">状态</label>
                            <select
                                id="status"
                                name="status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                                <option value="active" <?php echo $license['status'] === 'active' ? 'selected' : ''; ?>>活跃</option>
                                <option value="inactive" <?php echo $license['status'] === 'inactive' ? 'selected' : ''; ?>>未激活</option>
                                <option value="expired" <?php echo $license['status'] === 'expired' ? 'selected' : ''; ?>>已过期</option>
                                <option value="revoked" <?php echo $license['status'] === 'revoked' ? 'selected' : ''; ?>>已吊销</option>
                            </select>
                        </div>

                        <div>
                            <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">过期时间</label>
                            <input
                                type="date"
                                id="expires_at"
                                name="expires_at"
                                value="<?php echo $license['expires_at'] ? date('Y-m-d', strtotime($license['expires_at'])) : ''; ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                        </div>

                        <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance'): ?>
                            <div>
                                <label for="final_amount" class="block text-sm font-medium text-gray-700 mb-2">实付金额 (¥)</label>
                                <input
                                    type="number"
                                    id="final_amount"
                                    name="final_amount"
                                    step="0.01"
                                    min="0"
                                    value="<?php echo $license['final_amount']; ?>"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                >
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button
                            type="submit"
                            class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
                        >
                            更新许可证
                        </button>
                        <button
                            type="button"
                            onclick="document.getElementById('updateForm').classList.add('hidden')"
                            class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors"
                        >
                            取消
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">快速统计</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                        <span class="text-gray-600">订单类型</span>
                        <span class="font-medium"><?php echo $license['is_renewal'] ? '续费' : '新购'; ?></span>
                    </div>
                    <?php if (!empty($license['parent_license_id'])): ?>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <span class="text-gray-600">关联订单</span>
                            <a href="/licenses/view?id=<?php echo $license['parent_license_id']; ?>" class="text-blue-600 hover:underline font-medium">
                                #<?php echo $license['parent_license_id']; ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if ($license['refund_amount'] > 0): ?>
                        <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                            <span class="text-gray-600">已退款</span>
                            <span class="font-bold text-red-600">¥<?php echo number_format($license['refund_amount'], 2); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance'): ?>
<div id="refundModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4">处理退款</h3>
        <form method="POST" action="/licenses/refund">
            <input type="hidden" name="id" value="<?php echo $license['id']; ?>">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">退款金额 (¥)</label>
                <input type="number" name="refund_amount" step="0.01" min="0.01"
                       max="<?php echo $license['final_amount']; ?>"
                       value="<?php echo $license['final_amount']; ?>"
                       required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 text-lg">
                <p class="text-sm text-gray-500 mt-1">最大可退: ¥<?php echo number_format($license['final_amount'], 2); ?></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">退款原因</label>
                <textarea name="reason" rows="3" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
                          placeholder="请填写退款原因..."></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('refundModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">取消
                </button>
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">确认退款</button>
            </div>
        </form>
    </div>
</div>

<!-- Renewal Modal -->
<div id="renewalModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4">许可证续费</h3>
        <form method="POST" action="/licenses/renewal">
            <input type="hidden" name="id" value="<?php echo $license['id']; ?>">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">续费金额 (¥) *</label>
                <input type="number" name="renewal_amount" step="0.01" min="0.01"
                       value="<?php echo $license['renewal_amount'] > 0 ? $license['renewal_amount'] : $license['final_amount']; ?>"
                       required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 text-lg">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">续费时长(月)</label>
                <input type="number" name="renewal_months" min="1" max="120" value="12"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">备注</label>
                <textarea name="remark" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
                          placeholder="可选..."></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('renewalModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">取消
                </button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">确认续费</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function copyLicenseKey() {
    const key = document.getElementById('licenseKey').textContent.trim();
    navigator.clipboard.writeText(key).then(() => {
        alert('许可证密钥已复制到剪贴板');
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
