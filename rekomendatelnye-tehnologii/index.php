<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Правила применения рекомендательных технологий");
$APPLICATION->SetPageProperty("description", "Правила применения рекомендательных технологий на сайте ООО «ВИЛМЕД»");
$APPLICATION->SetTitle("Правила применения рекомендательных технологий");
$APPLICATION->SetAdditionalCSS("/bitrix/templates/medical-templates/css/legal.css");
?>
<div class="wrapper">
    <div class="main text">
        <div class="content">
            <?php include $_SERVER["DOCUMENT_ROOT"]."/local/php_interface/include/legal/recommendation_content.php"; ?>
        </div>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
