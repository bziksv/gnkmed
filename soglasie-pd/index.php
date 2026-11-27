<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Согласие на обработку персональных данных");
$APPLICATION->SetPageProperty("description", "Согласие на обработку персональных данных ООО «ВИЛМЕД»");
$APPLICATION->SetTitle("Согласие на обработку персональных данных");
$APPLICATION->SetAdditionalCSS("/bitrix/templates/medical-templates/css/legal.css");
?>
<div class="wrapper">
    <div class="main text">
        <div class="content">
            <?php include $_SERVER["DOCUMENT_ROOT"]."/local/php_interface/include/legal/consent_content.php"; ?>
        </div>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
