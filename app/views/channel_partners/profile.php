<?php $pageTitle = '我的资料'; require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">我的资料</h1>
    <p class="text-gray-600">管理您的渠道商资料信息</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-8 text-center">
                <div class="w-24 h-24 mx-auto bg-white rounded-full flex items-center justify-center mb-4">
                    <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($partner['company_name']); ?></h2>
                <div class="mt-2 inline-flex items-center px-3 py-1 bg-white/20 rounded-full">
                    <span class="text-sm text-white"><?php echo $partner['commission_rate']; ?>% 佣金比例</span>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">状态</span>
                    <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-800 rounded-full">
                        <?php echo $partner['status'] === 'active' ? '活跃' : '未激活'; ?>
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">入驻时间</span>
                    <span class="text-gray-900"><?php echo date('Y-m-d', strtotime($partner['created_at'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <form method="POST" action="/channel_partners/profile" class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6">基本信息</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">公司名称</label>
                    <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50"
                           value="<?php echo htmlspecialchars($partner['company_name']); ?>" readonly>
                    <p class="mt-1 text-sm text-gray-500">公司名称不可修改</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">联系人</label>
                    <input type="text" name="contact_name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="<?php echo htmlspecialchars($partner['contact_name'] ?? ''); ?>" placeholder="请输入联系人姓名">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">联系电话</label>
                    <input type="text" name="contact_phone" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="<?php echo htmlspecialchars($partner['contact_phone'] ?? ''); ?>" placeholder="请输入联系电话">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">税号</label>
                    <input type="text" name="tax_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="<?php echo htmlspecialchars($partner['tax_id'] ?? ''); ?>" placeholder="请输入税号">
                </div>
            </div>

            <div class="mt-8 border-t border-gray-200 pt-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">收款信息</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">开户银行</label>
                    <input type="text" name="bank_name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="<?php echo htmlspecialchars($partner['bank_name'] ?? ''); ?>" placeholder="请输入开户银行">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">银行账号</label>
                    <input type="text" name="bank_account" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="<?php echo htmlspecialchars($partner['bank_account'] ?? ''); ?>" placeholder="请输入银行账号">
                </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all font-medium shadow-lg hover:shadow-xl">
                    保存修改
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
