<?php
$pageTitle = '我的客户 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'active' => ['text' => '有效', 'class' => 'bg-green-100 text-green-800'],
    'inactive' => ['text' => '过期', 'class' => 'bg-gray-100 text-gray-800'],
    'revoked' => ['text' => '吊销', 'class' => 'bg-red-100 text-red-800']
];

$typeLabels = [
    'trial' => '试用',
    'annual' => '年度',
    'perpetual' => '永久',
    'subscription' => '订阅'
];
?>

<div class="space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            我的客户
        </h1>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-64">
                <label class="block text-sm font-medium text-gray-700 mb-1">搜索客户</label>
                <input type="text" name="search" placeholder="搜索客户名称、邮箱、公司..."
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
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
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">搜索</button>
            <a href="/channel-partners/customers" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">重置</a>
        </form>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">客户总数</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalCustomers; ?></p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">授权总数</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo $totalLicenses; ?></p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">订单总额</p>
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
                    <p class="text-gray-600 text-sm font-medium">已赚佣金</p>
                    <p class="text-3xl font-bold text-orange-600 mt-2">¥<?php echo number_format($totalCommission, 2); ?></p>
                </div>
                <div class="bg-orange-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">客户列表</h2>
        </div>
        <div class="divide-y divide-gray-200">
            <?php if (empty($customers)): ?>
                <div class="p-12 text-center text-gray-500">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <p class="font-medium">暂无客户数据</p>
                    <p class="text-sm mt-1">当您推荐的客户购买授权后会显示在这里</p>
                </div>
            <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold">
                                        <?php echo strtoupper(substr($customer['customer_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($customer['customer_name']); ?></h3>
                                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($customer['customer_email']); ?></p>
                                    </div>
                                    <?php if (!empty($customer['customer_company'])): ?>
                                        <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded">
                                            <?php echo htmlspecialchars($customer['customer_company']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-wrap gap-4 text-sm text-gray-600 ml-13">
                                    <span>授权数: <strong class="text-gray-900"><?php echo $customer['license_count']; ?></strong></span>
                                    <span>订单总额: <strong class="text-green-600">¥<?php echo number_format($customer['total_amount'], 2); ?></strong></span>
                                    <span>佣金合计: <strong class="text-orange-600">¥<?php echo number_format($customer['total_commission'], 2); ?></strong></span>
                                    <span>首单时间: <?php echo date('Y-m-d', strtotime($customer['first_order_at'])); ?></span>
                                </div>
                            </div>
                            <button onclick="toggleLicenses('customer-<?php echo $customer['id']; ?>')" 
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                查看授权 ↓
                            </button>
                        </div>
                        <div id="customer-<?php echo $customer['id']; ?>" class="hidden mt-4 ml-13 border border-gray-200 rounded-lg overflow-hidden">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-gray-600">产品</th>
                                        <th class="px-4 py-2 text-left text-gray-600">类型</th>
                                        <th class="px-4 py-2 text-right text-gray-600">原价</th>
                                        <th class="px-4 py-2 text-right text-gray-600">实付</th>
                                        <th class="px-4 py-2 text-right text-gray-600">佣金</th>
                                        <th class="px-4 py-2 text-left text-gray-600">有效期</th>
                                        <th class="px-4 py-2 text-left text-gray-600">状态</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php if (!empty($customerLicenses[$customer['id']])): ?>
                                        <?php foreach ($customerLicenses[$customer['id']] as $lic): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 text-gray-900"><?php echo htmlspecialchars($lic['product_name']); ?></td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded">
                                                        <?php echo $typeLabels[$lic['license_type']]; ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-right text-gray-500 line-through">
                                                    ¥<?php echo number_format($lic['original_amount'], 2); ?>
                                                </td>
                                                <td class="px-4 py-3 text-right text-gray-900 font-medium">
                                                    ¥<?php echo number_format($lic['final_amount'], 2); ?>
                                                </td>
                                                <td class="px-4 py-3 text-right text-orange-600 font-medium">
                                                    +¥<?php echo number_format($lic['commission_amount'] ?? 0, 2); ?>
                                                </td>
                                                <td class="px-4 py-3 text-gray-600">
                                                    <?php if ($lic['license_type'] === 'perpetual'): ?>
                                                        永久
                                                    <?php else: ?>
                                                        <?php echo date('Y-m-d', strtotime($lic['start_date'])) ?> - <?php echo date('Y-m-d', strtotime($lic['end_date'])) ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded <?php echo $statusLabels[$lic['status']]['class']; ?>">
                                                        <?php echo $statusLabels[$lic['status']]['text']; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleLicenses(id) {
    const el = document.getElementById(id);
    if (el.classList.contains('hidden')) {
        el.classList.remove('hidden');
        el.previousElementSibling.querySelector('button').innerHTML = '收起授权 ↑';
    } else {
        el.classList.add('hidden');
        el.previousElementSibling.querySelector('button').innerHTML = '查看授权 ↓';
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
