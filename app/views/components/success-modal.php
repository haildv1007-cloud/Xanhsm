<?php

declare(strict_types=1);

$zaloGroupUrl = trim((string) ($site['success_zalo_group_url'] ?? ''));
$zaloGroupScheme = strtolower((string) parse_url($zaloGroupUrl, PHP_URL_SCHEME));
$hasZaloGroupUrl = filter_var($zaloGroupUrl, FILTER_VALIDATE_URL) !== false && $zaloGroupScheme === 'https';
$zaloPlatformUrl = trim((string) ($site['success_zalo_platform_url'] ?? ''));
$zaloPlatformScheme = strtolower((string) parse_url($zaloPlatformUrl, PHP_URL_SCHEME));
$hasZaloPlatformUrl = filter_var($zaloPlatformUrl, FILTER_VALIDATE_URL) !== false && $zaloPlatformScheme === 'https';
$hasAnyZaloUrl = $hasZaloGroupUrl || $hasZaloPlatformUrl;
?>
<dialog
    class="modal success-modal"
    id="success-modal"
    aria-labelledby="success-modal-title"
    data-success-modal
    data-success-path="<?= e((string) ($site['success_path'] ?? '/dang-ky-thanh-cong')) ?>"
    <?= !empty($showSuccessModal) ? 'data-auto-open' : '' ?>
>
    <div class="modal__header success-modal__header">
        <div class="success-modal__icon" aria-hidden="true">✓</div>
        <button class="modal__close" type="button" aria-label="Đóng thông báo" data-close-modal>×</button>
    </div>
    <div class="modal__body success-modal__body">
        <p class="eyebrow">Đăng ký thành công</p>
        <h2 id="success-modal-title">Đã gửi thông tin tư vấn</h2>
        <p>Thông tin của bạn đã được tiếp nhận. Để được hỗ trợ nhanh nhất, hãy kết nối Zalo để xem quy trình, giấy tờ cần chuẩn bị và nhận hướng dẫn trực tiếp.</p>
        <p class="success-modal__reference" data-success-reference hidden></p>
        <?php if ($hasAnyZaloUrl): ?>
            <a
                class="button button--full"
                href="<?= e($hasZaloGroupUrl ? $zaloGroupUrl : $zaloPlatformUrl) ?>"
                target="_blank"
                rel="noopener noreferrer"
                data-join-zalo-group
                data-default-url="<?= $hasZaloGroupUrl ? e($zaloGroupUrl) : '' ?>"
                data-platform-url="<?= $hasZaloPlatformUrl ? e($zaloPlatformUrl) : '' ?>"
                data-close-modal
            >
                <img class="success-modal__zalo-icon" src="/assets/images/zalo-logo.svg" alt="" width="32" height="32">
                <span>Kết nối Zalo &amp; nhận hướng dẫn nhanh</span>
            </a>
        <?php endif; ?>
    </div>
</dialog>
