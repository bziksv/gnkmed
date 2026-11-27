<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Политика обработки персональных данных");
$APPLICATION->SetPageProperty("description", "Политика обработки персональных данных ООО «ВИЛМЕД»");
$APPLICATION->SetTitle("Политика обработки персональных данных");
$APPLICATION->SetAdditionalCSS("/bitrix/templates/medical-templates/css/legal.css");
?>
<div class="wrapper">
    <div class="main text">
        <div class="content">
            <?php include $_SERVER["DOCUMENT_ROOT"]."/local/php_interface/include/legal/personal_data_content.php"; ?>
        </div>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
