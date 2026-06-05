<?php
$pageTitle = '添加渠道商 - 许可证管理平台';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-2xl mx-auto space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            添加渠道商
        </h1>
        <a href="/channel_partners" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">返回列表</a>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">关联用户 <span class="text-red-500">*</span></label>
                    <select name="user_id" id="user_id" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">请选择用户</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username'] . ' (' . $user['email'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">公司名称 <span class="text-red-500">*</span></label>
                    <input type="text" name="company_name" id="company_name" required 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="请输入公司名称">
                </div>

                <div>
                    <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-2">联系人</label>
                    <input type="text" name="contact_name" id="contact_name" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="请输入联系人姓名">
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">联系电话</label>
                    <input type="text" name="contact_phone" id="contact_phone" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="请输入联系电话">
                </div>

                <div>
                    <label for="commission_rate" class="block text-sm font-medium text-gray-700 mb-2">佣金比例 (%)</label>
                    <input type="number" name="commission_rate" id="commission_rate" step="0.01" min="0" max="100" value="10.00"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="10.00">
                </div>

                <div>
                    <label for="tax_id" class="block text-sm font-medium text-gray-700 mb-2">税号</label>
                    <input type="text" name="tax_id" id="tax_id" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="请输入税号">
                </div>

                <div class="md:col-span-2">
                    <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-2">开户银行</label>
                    <input type="text" name="bank_name" id="bank_name" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="请输入开户银行">
                </div>

                <div class="md:col-span-2">
                    <label for="bank_account" class="block text-sm font-medium text-gray-700 mb-2">银行账号</label>
                    <input type="text" name="bank_account" id="bank_account" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="请输入银行账号">
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="/channel_partners" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">取消</a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                    创建渠道商
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
