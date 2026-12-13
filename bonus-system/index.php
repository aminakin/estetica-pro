<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "3% бонусами с каждой покупки, при накоплениях от 100 000 ₽ — 5%. Бонусами можно оплатить до 50% заказа. Карта оформляется автоматически при регистрации на сайте.");
$APPLICATION->SetPageProperty("title", "Бонусная система Эстетика-PRO — до 5% бонусами с покупки");
$APPLICATION->SetTitle("Бонусная система");

$APPLICATION->IncludeComponent(
    "bitrix:main.include",
    "",
    Array(
        "AREA_FILE_SHOW" => "file",
        "AREA_FILE_SUFFIX" => "inc",
        "EDIT_TEMPLATE" => "",
        "PATH" => "/include/canonical.php",
        "FOLDER" => $_SERVER['HTTP_REFERER'],
    )
);
?>
<div class="bonus-page">
	<div class="decktop-wrap">
		<div class="section-top">
			<div class="bonus-page-title">
				Для получения <br>
				бонусной карты
			</div>
			<div class="bonus-page-desc">
				<div class="grey-text">
					 Необходимо создать аккаунт на сайте<br>
					<b>estetica-pro.ru</b>. Бонусная карта сформируется автоматически. Пластиковую карту мы вложим в ваш заказ.
				</div>
				<div class="grey-text">
					 Или совершите покупки в розничном магазине estetica-pro.ru и получите вашу карту на кассе. Бонусы будут начислены уже за первый заказ!
				</div>
			</div>
		</div>
		<div class="section-center">
			<div class="title-header">
				<div class="bonus-page-subtitle">
					Как это работает?
				</div>
			</div>
			<div class="level-items">
				<div class="level-item">
					<div class="number-wrap">
						<div class="number">
							 01
						</div>
						<div class="level">
							 уровень
							 бонусной
							 системы
						</div>
					</div>
					<div class="grey-text">
						 3% от суммы покупки
						 при накоплении<br>
						 от 0 до 99&nbsp;999&nbsp;₽
					</div>
				</div>
				<div class="level-item">
					<div class="number-wrap">
						<div class="number">
							 02
						</div>
						<div class="level">
							 уровень
							 бонусной
							 системы
						</div>
					</div>
					<div class="grey-text">
						 5% от суммы покупки
						 при накоплениях<br>
						 от 100&nbsp;000&nbsp;₽
					</div>
				</div>
				<?/*div class="level-item">
					<div class="number-wrap">
						<div class="number">
							 03
						</div>
						<div class="level">
							 уровень<br>
							 бонусной<br>
							 системы
						</div>
					</div>
					<div class="grey-text">
						 10% от суммы покупки<br>
						 при накоплениях<br>
						 от 100&nbsp;000&nbsp;₽
					</div>
				</div*/?>
			</div>
		</div>
		<div class="section-top">
			<div class="bonus-page-desc">
				<div class="grey-text">
					 Бонусы хранятся 2 месяца, затем сгорают. Бонусами можно оплатить до 50% от суммы покупки, на остаток суммы начисляются бонусы.
				</div>
				<div class="grey-text">
					 Товары - исключения помечены «бонусы не начисляются».
				</div>
			</div>
		</div>
	</div>
	<div class="decktop-image-wrap">
	</div>
</div><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>