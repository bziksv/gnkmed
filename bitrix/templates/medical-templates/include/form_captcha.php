<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}
if (empty($arResult['USE_CAPTCHA']) || $arResult['USE_CAPTCHA'] !== 'Y') {
	return;
}
$captchaCode = htmlspecialcharsbx((string)($arResult['CAPTCHA_CODE'] ?? ''));
?>
<div class="mf-name mf-captcha">
	<div class="mf-text">Код с картинки <span class="mf-req">*</span></div>
	<input type="hidden" name="captcha_sid" value="<?=$captchaCode?>">
	<div class="mf-captcha-row">
		<img src="/bitrix/tools/captcha.php?captcha_sid=<?=$captchaCode?>" width="200" height="48" alt="Код с картинки">
		<input type="text" name="captcha_word" maxlength="5" value="" autocomplete="off" inputmode="numeric" pattern="[0-9]{5}" placeholder="Код">
	</div>
</div>
