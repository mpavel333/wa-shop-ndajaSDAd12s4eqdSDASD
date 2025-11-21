<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:48:31
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\team\templates\actions\settings\Settings.html" */ ?>
<?php /*%%SmartyHeaderCode:7430574236920356f2e5758-76274860%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1c35f3de8fcf036b6bd6f136d8bec596caaf58a2' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\team\\templates\\actions\\settings\\Settings.html',
      1 => 1675159313,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7430574236920356f2e5758-76274860',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'calendars' => 0,
    '_calendar' => 0,
    '_badge_status_styles' => 0,
    '_badge_event_styles' => 0,
    'user_name_formats' => 0,
    'format' => 0,
    'wa' => 0,
    'wa_backend_url' => 0,
    'wa_app_url' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_6920356f35d577_56558905',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6920356f35d577_56558905')) {function content_6920356f35d577_56558905($_smarty_tpl) {?><div class="article content t-settings-page" id="t-settings-page"><div class="article-body"><h1>Настройки</h1><h4 class="custom-mb-8">Календари статусов и событий</h4><ul class="unstyled t-calendar-list t-calendar-settings" id="t-calendar-settings"><?php  $_smarty_tpl->tpl_vars['_calendar'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['_calendar']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['calendars']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['_calendar']->key => $_smarty_tpl->tpl_vars['_calendar']->value){
$_smarty_tpl->tpl_vars['_calendar']->_loop = true;
?><li class="t-calendar-item flexbox middle bordered-bottom wrap" data-id="<?php echo $_smarty_tpl->tpl_vars['_calendar']->value['id'];?>
"><span class="t-toggle custom-mr-16"><i class="fas fa-grip-vertical text-light-gray"></i></span><div class="badges-wrapper flexbox middle wrap"><?php $_smarty_tpl->tpl_vars['_badge_status_styles'] = new Smarty_variable('', null, 0);?><?php if (!empty($_smarty_tpl->tpl_vars['_calendar']->value['status_bg_color'])){?><?php $_smarty_tpl->tpl_vars['_badge_status_styles'] = new Smarty_variable("color: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['status_font_color'])."; background: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['status_bg_color']).";", null, 0);?><?php }else{ ?><?php $_smarty_tpl->tpl_vars['_badge_status_styles'] = new Smarty_variable("color: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['font_color'])."; background: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['bg_color']).";", null, 0);?><?php }?><span class="badge user js-badge-preview is-status" style="<?php echo $_smarty_tpl->tpl_vars['_badge_status_styles']->value;?>
"><i class="<?php echo htmlspecialchars((string)(($tmp = @$_smarty_tpl->tpl_vars['_calendar']->value['icon'])===null||$tmp==='' ? 'fas fa-calendar-alt' : $tmp), ENT_QUOTES, 'UTF-8', true);?>
"></i><span><?php echo htmlspecialchars((string)(($tmp = @$_smarty_tpl->tpl_vars['_calendar']->value['name'])===null||$tmp==='' ? 'Статус' : $tmp), ENT_QUOTES, 'UTF-8', true);?>
</span></span><?php $_smarty_tpl->tpl_vars['_badge_event_styles'] = new Smarty_variable('', null, 0);?><?php if (!empty($_smarty_tpl->tpl_vars['_calendar']->value['status_bg_color'])){?><?php $_smarty_tpl->tpl_vars['_badge_event_styles'] = new Smarty_variable("color: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['font_color'])."; background: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['bg_color']).";", null, 0);?><?php }else{ ?><?php $_smarty_tpl->tpl_vars['_badge_event_styles'] = new Smarty_variable("color: ".((string)$_smarty_tpl->tpl_vars['_calendar']->value['bg_color'])."; background: transparent; box-shadow: inset 0 0 0 1px currentColor;", null, 0);?><?php }?><span class="badge user js-badge-preview is-event" style="<?php echo $_smarty_tpl->tpl_vars['_badge_event_styles']->value;?>
"><i class="<?php echo htmlspecialchars((string)(($tmp = @$_smarty_tpl->tpl_vars['_calendar']->value['icon'])===null||$tmp==='' ? 'fas fa-calendar-alt' : $tmp), ENT_QUOTES, 'UTF-8', true);?>
"></i><span><?php echo htmlspecialchars((string)(($tmp = @$_smarty_tpl->tpl_vars['_calendar']->value['name'])===null||$tmp==='' ? 'Событие' : $tmp), ENT_QUOTES, 'UTF-8', true);?>
</span></span><?php if ($_smarty_tpl->tpl_vars['_calendar']->value['is_limited']==1){?><span class="count"><span class="hint"><i class="fas fa-lock fa-w-14 t-lock"></i></span></span><?php }?></div><button type="button" class="button text-gray nobutton smaller js-edit-calendar custom-ml-auto"><i class="fas fa-pen"></i><span class="custom-ml-8 desktop-only">Редактировать</span></button></li><?php } ?><li class="t-actions custom-py-24"><button type="button" class="button rounded outlined small js-add-calendar"><i class="fas fa-plus"></i>&nbsp;Добавить календарь</button></li></ul><h4 class="custom-mb-12">Формат имени</h4><form method="post" class="fields" id="calendar_settings"><ul class="unstyled t-names-toggle" id="t-names-toggle"><?php  $_smarty_tpl->tpl_vars['format'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['format']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['user_name_formats']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['format']->key => $_smarty_tpl->tpl_vars['format']->value){
$_smarty_tpl->tpl_vars['format']->_loop = true;
?><li class="t-item-wrapper small custom-my-8"><label><span class="wa-radio"><input class="t-input" type="radio" name="data[user_name_format]" value="<?php echo $_smarty_tpl->tpl_vars['format']->value['format'];?>
"<?php if ($_smarty_tpl->tpl_vars['format']->value['selected']){?>checked="checked"<?php }?> <?php if ($_smarty_tpl->tpl_vars['format']->value['disabled']){?>disabled="disabled"<?php }?>><span></span></span>&nbsp;<span class="t-name <?php if ($_smarty_tpl->tpl_vars['format']->value['disabled']){?>gray<?php }?>"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['format']->value['name'], ENT_QUOTES, 'UTF-8', true);?>
</span></label></li><?php } ?></ul><?php echo $_smarty_tpl->tpl_vars['wa']->value->csrf();?>
</form><h4 class="custom-mb-12">Карта в профилях сотрудников</h4><a href="<?php echo $_smarty_tpl->tpl_vars['wa_backend_url']->value;?>
webasyst/settings/maps/" class="small semibold">Настройки картографических сервисов<i class="fas fa-external-link-alt small custom-ml-4"></i></a><div class="hint">Могут использоваться для отображения онлайн-карт в профилях сотрудников и на страницах офисов.</div></div></div><div class="bottombar sticky bordered-top flexbox middle space-16 box"><div class="article width-100"><div class="article-body custom-py-0"><button type="submit" form="calendar_settings" class="button">Сохранить</button></div></div></div><script>( function($) {new SettingsPage($("#t-settings-page"), {api: {editDialog: '<?php echo $_smarty_tpl->tpl_vars['wa_app_url']->value;?>
?module=calendar',save: $.team.app_url + '?module=settings&action=save'}});$.team.setTitle("Настройки");})(jQuery);</script>
<?php }} ?>