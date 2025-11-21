<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:46:05
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\shop\templates\actions\backend\BackendLoc.html" */ ?>
<?php /*%%SmartyHeaderCode:869677094692034dd1afd82-51823120%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '97bd258a335605541a7b1f1364cb92200e7103f3' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\shop\\templates\\actions\\backend\\BackendLoc.html',
      1 => 1540900260,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '869677094692034dd1afd82-51823120',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'strings' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_692034dd1db241_80538907',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_692034dd1db241_80538907')) {function content_692034dd1db241_80538907($_smarty_tpl) {?>$.wa.locale = $.extend($.wa.locale, <?php ob_start();?><?php echo json_encode($_smarty_tpl->tpl_vars['strings']->value);?>
<?php $_tmp1=ob_get_clean();?><?php echo $_tmp1;?>
);<?php }} ?>