<?php
$pageTitle = '创建许可证 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';

$licenseTypes = [
    'trial' => '试用',
    'annual' => '年度',
    'perpetual' => '永久',
    'subscription' => '订阅'
];
?>

<div class="flex items-center justify-center min-h-[calc(100vh-12rem)] py-8">
    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-3xl border border-gray-100">
        <h2 class="text-3xl font-bold mb-8 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            创建新许可证
        </h2>

        <form method="POST" action="/licenses/create" class="space-y-6">
            <!-- Basic Info -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">基本信息</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="product_name" class="block text-sm font-medium text-gray-700 mb-2">产品名称 *</label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="请输入产品名称"
                        >
                    </div>

                    <div>
                        <label for="license_type" class="block text-sm font-medium text-gray-700 mb-2">授权类型 *</label>
                        <select
                            id="license_type"
                            name="license_type"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                            <?php foreach ($licenseTypes as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo $key === 'annual' ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">状态</label>
                        <select
                            id="status"
                            name="status"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                            <option value="active">活跃</option>
                            <option value="inactive">未激活</option>
                            <option value="revoked">已吊销</option>
                        </select>
                    </div>

                    <div>
                        <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">过期时间</label>
                        <input
                            type="date"
                            id="expires_at"
                            name="expires_at"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                    </div>
                </div>
            </div>

            <!-- User Assignment -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">分配用户</h3>
                <?php if ($_SESSION['role'] === 'admin' && !empty($users)): ?>
                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">选择用户</label>
                        <select
                            id="user_id"
                            name="user_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                            <option value="<?php echo $_SESSION['user_id']; ?>">当前用户 (<?php echo $_SESSION['username']; ?>)</option>
                            <?php foreach ($users as $user): ?>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username'] . ' (' . $user['email'] . ')'); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
                    <p class="text-gray-600">将分配给当前用户: <strong><?php echo $_SESSION['username']; ?></strong></p>
                <?php endif; ?>
            </div>

            <!-- Financial Info -->
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'finance'): ?>
            <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
                <h3 class="text-lg font-semibold text-blue-800 mb-4">财务信息</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="channel_partner_id" class="block text-sm font-medium text-gray-700 mb-2">来源渠道商</label>
                        <select
                            id="channel_partner_id"
                            name="channel_partner_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                            <option value="">无渠道</option>
                            <?php if (!empty($channelPartners)): ?>
                                <?php foreach ($channelPartners as $cp): ?>
                                    <option value="<?php echo $cp['user_id']; ?>" data-rate="<?php echo $cp['commission_rate']; ?>">
                                        <?php echo htmlspecialchars($cp['company_name']); ?> (<?php echo $cp['commission_rate']; ?>%)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label for="customer_owner_id" class="block text-sm font-medium text-gray-700 mb-2">客户归属</label>
                        <select
                            id="customer_owner_id"
                            name="customer_owner_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                            <option value="">无归属</option>
                            <?php if (!empty($channelPartners)): ?>
                                <?php foreach ($channelPartners as $cp): ?>
                                    <option value="<?php echo $cp['user_id']; ?>">
                                        <?php echo htmlspecialchars($cp['company_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label for="original_amount" class="block text-sm font-medium text-gray-700 mb-2">原价 (¥)</label>
                        <input
                            type="number"
                            id="original_amount"
                            name="original_amount"
                            step="0.01"
                            min="0"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="0.00"
                            oninput="calculateFinalAmount()"
                        >
                    </div>

                    <div>
                        <label for="discount_rate" class="block text-sm font-medium text-gray-700 mb-2">折扣率 (%)</label>
                        <input
                            type="number"
                            id="discount_rate"
                            name="discount_rate"
                            step="0.1"
                            min="0"
                            max="100"
                            value="0"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="0-100"
                            oninput="calculateFinalAmount()"
                        >
                    </div>

                    <div>
                        <label for="final_amount" class="block text-sm font-medium text-gray-700 mb-2">实付金额 (¥) *</label>
                        <input
                            type="number"
                            id="final_amount"
                            name="final_amount"
                            step="0.01"
                            min="0"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-bold text-lg"
                            placeholder="0.00"
                        >
                    </div>

                    <div>
                        <label for="is_renewal" class="block text-sm font-medium text-gray-700 mb-2">订单类型</label>
                        <select
                            id="is_renewal"
                            name="is_renewal"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                        >
                            <option value="0">新订单</option>
                            <option value="1">续费订单</option>
                        </select>
                    </div>

                    <div>
                        <label for="renewal_amount" class="block text-sm font-medium text-gray-700 mb-2">续费金额 (¥)</label>
                        <input
                            type="number"
                            id="renewal_amount"
                            name="renewal_amount"
                            step="0.01"
                            min="0"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="0.00"
                        >
                    </div>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-700">
                        <strong>💡 提示：</strong>选择渠道商后，系统将自动根据实付金额和佣金比例计算佣金。
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Customer Info -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">客户信息</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">客户名称</label>
                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="客户姓名或公司名称"
                        >
                    </div>
                    <div>
                        <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-2">客户邮箱</label>
                        <input
                            type="email"
                            id="customer_email"
                            name="customer_email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="customer@example.com"
                        >
                    </div>
                    <div>
                        <label for="customer_company" class="block text-sm font-medium text-gray-700 mb-2">客户公司</label>
                        <input
                            type="text"
                            id="customer_company"
                            name="customer_company"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            placeholder="公司名称"
                        >
                    </div>
                </div>
            </div>

            <div class="flex space-x-4">
                <button
                    type="submit"
                    class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-[1.02] shadow-lg"
                >
                    创建许可证
                </button>
                <a
                    href="/dashboard/licenses"
                    class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all text-center"
                >
                    取消
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function calculateFinalAmount() {
    const original = parseFloat(document.getElementById('original_amount').value) || 0;
    const discount = parseFloat(document.getElementById('discount_rate').value) || 0;
    const final = original * (1 - discount / 100);
    if (original > 0) {
        document.getElementById('final_amount').value = final.toFixed(2);
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
