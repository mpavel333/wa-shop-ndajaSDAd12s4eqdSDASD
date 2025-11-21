<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:45:21
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\shop\plugins\migrate\templates\actions\welcome\Welcome.html" */ ?>
<?php /*%%SmartyHeaderCode:787235740692034b17f51e4-94557908%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f2c09e4284d00bab78d8279f068a96b987f40236' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\shop\\plugins\\migrate\\templates\\actions\\welcome\\Welcome.html',
      1 => 1727082901,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '787235740692034b17f51e4-94557908',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'transports' => 0,
    't' => 0,
    'group' => 0,
    'id' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_692034b183fbe4_14600335',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_692034b183fbe4_14600335')) {function content_692034b183fbe4_14600335($_smarty_tpl) {?><div class="fields-group">

    <h5 class="heading">
        <span>
            <span class="badge large light-gray custom-mr-4">3</span>
            Импортировать данные
        </span>
    </h5>

    <div class="field">
        <div class="name for-input">
            Платформа
        </div>
        <div class="value">
            <div class="wa-select">
                <select name="migrate_platform" class="width-100 text-ellipsis">

                    <?php $_smarty_tpl->tpl_vars['group'] = new Smarty_variable(false, null, 0);?>
                    <?php  $_smarty_tpl->tpl_vars['t'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['t']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['transports']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['t']->total= $_smarty_tpl->_count($_from);
 $_smarty_tpl->tpl_vars['t']->iteration=0;
 $_smarty_tpl->tpl_vars['t']->index=-1;
foreach ($_from as $_smarty_tpl->tpl_vars['t']->key => $_smarty_tpl->tpl_vars['t']->value){
$_smarty_tpl->tpl_vars['t']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['t']->key;
 $_smarty_tpl->tpl_vars['t']->iteration++;
 $_smarty_tpl->tpl_vars['t']->index++;
 $_smarty_tpl->tpl_vars['t']->first = $_smarty_tpl->tpl_vars['t']->index === 0;
 $_smarty_tpl->tpl_vars['t']->last = $_smarty_tpl->tpl_vars['t']->iteration === $_smarty_tpl->tpl_vars['t']->total;
?>
                        <?php if (!empty($_smarty_tpl->tpl_vars['t']->value['group'])&&$_smarty_tpl->tpl_vars['group']->value!=$_smarty_tpl->tpl_vars['t']->value['group']){?>
                            <?php if (!$_smarty_tpl->tpl_vars['t']->first&&$_smarty_tpl->tpl_vars['group']->value){?>
                            </optgroup>
                            <?php }?>
                            <?php $_smarty_tpl->tpl_vars['group'] = new Smarty_variable($_smarty_tpl->tpl_vars['t']->value['group'], null, 0);?>
                            <optgroup label="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['group']->value, ENT_QUOTES, 'UTF-8', true);?>
">
                        <?php }?>

                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" title="<?php echo htmlspecialchars((string)preg_replace('!<[^>]*?>!', ' ', $_smarty_tpl->tpl_vars['t']->value['description']), ENT_QUOTES, 'UTF-8', true);?>
"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['t']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</option>
                        <?php if ($_smarty_tpl->tpl_vars['t']->last){?>
                        </optgroup>
                        <?php }?>
                    <?php } ?>

                </select>
            </div>
            <p class="js-migrate-platform-hint hint" style="display: none;"><i class="fas fa-check-circle text-green custom-mr-4"></i><b>Отлично, сможем импортировать!</b> На следующем шаге нужно будет заполнить настройки подключения к платформе-источнику данных, чтобы начать импорт...</p>
        </div>
    </div>
</div>
<script>(function() { "use strict";
    const $form = $('form:first');
    const plugin_id = 'migrate-plugin';

    $('[name="migrate_platform"]', $form).on('change', function () {
        const platform = $(this).val();

        $form.find('.js-migrate-platform-hint').toggle(!!platform);
        $form.find('.migrate-plugin-field').remove();
        if (platform) {
            $form.append(`<input class="migrate-plugin-field" type="hidden" name="plugin" value="${ plugin_id }">`);
            $form.append(`<input class="migrate-plugin-field" type="hidden" name="${ plugin_id }[platform]" value="${ platform }">`);
        }
    });
})();</script>
<?php }} ?>