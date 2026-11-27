<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Политика использования cookie-файлов");
$APPLICATION->SetPageProperty("description", "Политика использования cookie-файлов на сайте ООО «ВИЛМЕД»");
$APPLICATION->SetTitle("Политика использования cookie-файлов");
$APPLICATION->SetAdditionalCSS("/bitrix/templates/medical-templates/css/legal.css");
?>
<div class="wrapper">
    <div class="main text">
        <div class="content">
            <?php include $_SERVER["DOCUMENT_ROOT"]."/local/php_interface/include/legal/cookie_content.php"; ?>
        </div>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
