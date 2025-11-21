<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:46:34
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\photos\themes\default\my.nav.html" */ ?>
<?php /*%%SmartyHeaderCode:127860308692034fa02f328-39333046%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '64083679f9985a36e24d33d542424cec4b229764' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\photos\\themes\\default\\my.nav.html',
      1 => 1540900260,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '127860308692034fa02f328-39333046',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'my_app' => 0,
    'wa' => 0,
    'my_nav_selected' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_692034fa03a042_46126937',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_692034fa03a042_46126937')) {function content_692034fa03a042_46126937($_smarty_tpl) {?><?php if ($_smarty_tpl->tpl_vars['my_app']->value==$_smarty_tpl->tpl_vars['wa']->value->app()){?>
    <li class="photos <?php if ($_smarty_tpl->tpl_vars['my_nav_selected']->value=='profile'){?>selected<?php }?>">
        <a href="<?php echo $_smarty_tpl->tpl_vars['wa']->value->getUrl('/frontend/my');?>
">Мой профиль</a>
    </li>
<?php }?><?php }} ?>