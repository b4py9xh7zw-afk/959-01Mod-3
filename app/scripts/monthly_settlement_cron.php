#!/usr/bin/env php
<?php
/**
 * 月底自动结算脚本
 * 
 * 功能：每月1号自动生成上月所有渠道商的结算单
 * 使用方法：
 *   1. 命令行执行: php app/scripts/monthly_settlement_cron.php
 *   2. CRON定时任务: 0 0 1 * * php /path/to/app/scripts/monthly_settlement_cron.php
 * 
 * 作者：License Management System
 */

define('APP_PATH', dirname(dirname(__DIR__)) . '/app');
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/models/Settlement.php';
require_once APP_PATH . '/models/Commission.php';
require_once APP_PATH . '/models/ChannelPartner.php';

$logFile = dirname(dirname(__DIR__)) . '/storage/logs/settlement_cron_' . date('Y-m') . '.log';

function logMessage($message, $level = 'INFO') {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $logEntry = "[{$timestamp}] [{$level}] {$message}\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
    echo $logEntry;
}

try {
    logMessage("========== 月度结算任务开始 ==========");

    $settlementModel = new Settlement();
    $commissionModel = new Commission();
    $channelPartnerModel = new ChannelPartner();

    $previousMonth = date('n', strtotime('-1 month'));
    $previousYear = date('Y', strtotime('-1 month'));

    logMessage("处理账期: {$previousYear}年{$previousMonth}月");

    $pendingCommissions = $commissionModel->findPendingCommissions(null, $previousYear, $previousMonth);
    $partnerIds = array_unique(array_column($pendingCommissions, 'channel_partner_id'));

    logMessage("待结算佣金: " . count($pendingCommissions) . " 条, 涉及渠道商: " . count($partnerIds) . " 家");

    if (empty($partnerIds)) {
        logMessage("没有待结算的佣金数据，任务结束");
        logMessage("========== 月度结算任务结束 ==========");
        exit(0);
    }

    $result = $settlementModel->generateMonthlySettlements($previousYear, $previousMonth);

    if (is_array($result) && !empty($result['settlements'])) {
        logMessage("结算单生成成功! 生成了 " . count($result['settlements']) . " 份结算单");
        foreach ($result['settlements'] as $settlement) {
            logMessage("  - {$settlement['settlement_no']}: ¥{$settlement['final_amount']} (渠道商ID: {$settlement['channel_partner_id']})");
        }
    } elseif (empty($result['settlements'])) {
        logMessage($result['message'] ?? "没有待结算的佣金数据，任务结束");
        exit(0);
    } else {
        logMessage("结算单生成失败: 未知错误", 'ERROR');
        exit(1);
    }

    logMessage("========== 月度结算任务正常结束 ==========");
    exit(0);

} catch (Exception $e) {
    logMessage("任务执行异常: " . $e->getMessage(), 'ERROR');
    logMessage("异常追踪: " . $e->getTraceAsString(), 'ERROR');
    logMessage("========== 月度结算任务异常结束 ==========");
    exit(1);
}
