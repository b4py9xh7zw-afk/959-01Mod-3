<?php
$pageTitle = '渠道商详情 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            渠道商详情
        </h1>
        <div class="space-x-2">
            <a href="/channel_partners" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">返回列表</a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <button onclick="document.getElementById('editForm').classList.toggle('hidden')" 
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                    编辑
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Basic Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">基本信息</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">公司名称</p>
                        <p class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($partner['company_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">状态</p>
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php 
                            echo $partner['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                ($partner['status'] === 'suspended' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'); 
                        ?>">
                            <?php 
                            echo $partner['status'] === 'active' ? '活跃' : 
                                ($partner['status'] === 'suspended' ? '已暂停' : '未激活'); 
                            ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">联系人</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($partner['contact_name'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">联系电话</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($partner['contact_phone'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">佣金比例</p>
                        <p class="text-lg font-bold text-green-600"><?php echo number_format($partner['commission_rate'], 2); ?>%</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">开户银行</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($partner['bank_name'] ?? '-'); ?></p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">银行账号</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($partner['bank_account'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">税号</p>
                        <p class="text-gray-900"><?php echo htmlspecialchars($partner['tax_id'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">创建时间</p>
                        <p class="text-gray-900"><?php echo date('Y-m-d H:i:s', strtotime($partner['created_at'])); ?></p>
                    </div>
                </div>
            </div>

            <!-- Edit Form (Hidden by default) -->
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <div id="editForm" class="hidden bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">编辑渠道商</h2>
                    <form method="POST" action="/channel_partners/update" class="space-y-4">
                        <input type="hidden" name="id" value="<?php echo $partner['id']; ?>">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">公司名称</label>
                                <input type="text" name="company_name" value="<?php echo htmlspecialchars($partner['company_name']); ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">状态</label>
                                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                    <option value="active" <?php echo $partner['status'] === 'active' ? 'selected' : ''; ?>>活跃</option>
                                    <option value="inactive" <?php echo $partner['status'] === 'inactive' ? 'selected' : ''; ?>>未激活</option>
                                    <option value="suspended" <?php echo $partner['status'] === 'suspended' ? 'selected' : ''; ?>>已暂停</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">联系人</label>
                                <input type="text" name="contact_name" value="<?php echo htmlspecialchars($partner['contact_name'] ?? ''); ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">联系电话</label>
                                <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($partner['contact_phone'] ?? ''); ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">佣金比例 (%)</label>
                                <input type="number" name="commission_rate" step="0.01" value="<?php echo $partner['commission_rate']; ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">税号</label>
                                <input type="text" name="tax_id" value="<?php echo htmlspecialchars($partner['tax_id'] ?? ''); ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">开户银行</label>
                                <input type="text" name="bank_name" value="<?php echo htmlspecialchars($partner['bank_name'] ?? ''); ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">银行账号</label>
                                <input type="text" name="bank_account" value="<?php echo htmlspecialchars($partner['bank_account'] ?? ''); ?>" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="flex justify-end space-x-2 pt-4">
                            <button type="button" onclick="document.getElementById('editForm').classList.add('hidden')" 
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">取消</button>
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">保存</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Recent Licenses -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800">最近客户订单</h2>
                    <a href="/channel_partners/customers?partner_id=<?php echo $partner['user_id']; ?>" 
                       class="text-blue-600 hover:text-blue-900 text-sm">查看全部</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">许可证</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">产品</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">客户</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">金额</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">状态</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (empty($licenses)): ?>
                                <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">暂无订单</td></tr>
                            <?php else: ?>
                                <?php foreach ($licenses as $license): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <a href="/licenses/view?id=<?php echo $license['id']; ?>" 
                                               class="text-blue-600 hover:text-blue-900 font-mono text-sm">
                                                <?php echo htmlspecialchars(substr($license['license_key'], 0, 15)) . '...'; ?>
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 text-gray-900"><?php echo htmlspecialchars($license['product_name']); ?></td>
                                        <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($license['username']); ?></td>
                                        <td class="px-6 py-4 font-medium text-gray-900">¥<?php echo number_format($license['final_amount'], 2); ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?php 
                                                echo $license['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                                    ($license['status'] === 'refunded' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'); 
                                            ?>">
                                                <?php 
                                                echo $license['status'] === 'active' ? '活跃' : 
                                                    ($license['status'] === 'refunded' ? '已退款' : $license['status']); 
                                                ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Stats Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">账号信息</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">用户名</span>
                        <span class="font-medium"><?php echo htmlspecialchars($partner['username']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">邮箱</span>
                        <span class="font-medium"><?php echo htmlspecialchars($partner['email']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">角色</span>
                        <span class="px-2 py-1 text-xs font-semibold bg-purple-100 text-purple-800 rounded-full">渠道商</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">佣金统计</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">累计佣金</p>
                        <p class="text-2xl font-bold text-green-600">¥<?php echo number_format($totalCommission, 2); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">待结算佣金</p>
                        <p class="text-2xl font-bold text-yellow-600">¥<?php echo number_format($pendingCommission, 2); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">已结算佣金</p>
                        <p class="text-2xl font-bold text-blue-600">¥<?php echo number_format($settledCommission, 2); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4">最近佣金记录</h2>
                <div class="space-y-3">
                    <?php if (empty($commissions)): ?>
                        <p class="text-gray-500 text-sm text-center py-4">暂无佣金记录</p>
                    <?php else: ?>
                        <?php foreach ($commissions as $comm): ?>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        <?php echo $comm['order_type'] === 'new' ? '新订单' : 
                                            ($comm['order_type'] === 'renewal' ? '续费' : '退款'); ?>
                                    </p>
                                    <p class="text-xs text-gray-500"><?php echo date('m-d', strtotime($comm['created_at'])); ?></p>
                                </div>
                                <span class="font-bold <?php echo $comm['commission_amount'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $comm['commission_amount'] >= 0 ? '+' : ''; ?>¥<?php echo number_format($comm['commission_amount'], 2); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <a href="/commissions?channel_partner_id=<?php echo $partner['user_id']; ?>" 
                   class="block text-center text-blue-600 hover:text-blue-900 text-sm mt-4">查看全部佣金</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
