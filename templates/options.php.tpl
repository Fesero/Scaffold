<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Main\HttpRequest;

Loc::loadMessages(__FILE__);

$moduleId = '{{MODULE_ID}}';
$request  = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();

if ($request->isPost() && check_bitrix_sessid()) {
    Option::set($moduleId, 'option_key', $request->getPost('option_key') ?? '');
    CAdminMessage::ShowMessage(['MESSAGE' => 'Настройки сохранены', 'TYPE' => 'OK']);
}

$tabControl = new CAdminTabControl('tabControl', [
    ['DIV' => 'tab1', 'TAB' => 'Основные', 'TITLE' => 'Основные настройки'],
]);

$tabControl->Begin();
?>
<form method="post" action="">
    <?= bitrix_sessid_post() ?>
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td>Option Key:</td>
        <td><input type="text" name="option_key"
            value="<?= htmlspecialchars(Option::get($moduleId, 'option_key', '')) ?>">
        </td>
    </tr>
    <?php $tabControl->Buttons(); ?>
    <input type="submit" name="save" value="Сохранить" class="adm-btn-save">
    <?php $tabControl->End(); ?>
</form>
