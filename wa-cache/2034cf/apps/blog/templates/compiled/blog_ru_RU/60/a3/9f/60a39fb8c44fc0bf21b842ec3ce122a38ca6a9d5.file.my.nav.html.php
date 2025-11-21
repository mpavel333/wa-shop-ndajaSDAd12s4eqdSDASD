<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:46:33
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\blog\themes\default\my.nav.html" */ ?>
<?php /*%%SmartyHeaderCode:90764769692034f9b913f0-51989881%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '60a39fb8c44fc0bf21b842ec3ce122a38ca6a9d5' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\blog\\themes\\default\\my.nav.html',
      1 => 1540900260,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '90764769692034f9b913f0-51989881',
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
  'unifunc' => 'content_692034f9bc1034_91648587',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_692034f9bc1034_91648587')) {function content_692034f9bc1034_91648587($_smarty_tpl) {?><?php if ($_smarty_tpl->tpl_vars['my_app']->value==$_smarty_tpl->tpl_vars['wa']->value->app()){?>
    <li class="blog <?php if ($_smarty_tpl->tpl_vars['my_nav_selected']->value=='profile'){?>selected<?php }?>">
        <a href="<?php echo $_smarty_tpl->tpl_vars['wa']->value->getUrl('/frontend/my');?>
">Мой профиль</a>
    </li>
<?php }?>
<?php }} ?>