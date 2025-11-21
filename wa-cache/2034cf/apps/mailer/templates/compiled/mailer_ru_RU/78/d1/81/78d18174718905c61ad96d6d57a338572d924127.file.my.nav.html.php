<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:46:33
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\mailer\themes\default\my.nav.html" */ ?>
<?php /*%%SmartyHeaderCode:1901224288692034f9e2e7a8-64333379%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '78d18174718905c61ad96d6d57a338572d924127' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\mailer\\themes\\default\\my.nav.html',
      1 => 1540900260,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1901224288692034f9e2e7a8-64333379',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'my_nav_selected' => 0,
    'wa' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_692034f9e387c4_11037606',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_692034f9e387c4_11037606')) {function content_692034f9e387c4_11037606($_smarty_tpl) {?>

<li class="mailer <?php if ($_smarty_tpl->tpl_vars['my_nav_selected']->value=='subscriptions'){?>selected<?php }?>">
    <a href="<?php echo $_smarty_tpl->tpl_vars['wa']->value->getUrl('/frontend/mySubscriptions');?>
">Мои подписки</a>
</li>

<?php echo $_smarty_tpl->tpl_vars['wa']->value->globals('isMyAccount',true);?>

<?php }} ?>