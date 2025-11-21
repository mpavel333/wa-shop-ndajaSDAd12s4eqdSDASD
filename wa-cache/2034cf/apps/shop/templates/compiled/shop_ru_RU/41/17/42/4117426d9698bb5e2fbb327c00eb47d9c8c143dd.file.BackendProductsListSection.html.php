<?php /* Smarty version Smarty-3.1.14, created on 2025-11-21 12:46:12
         compiled from "D:\OSPanel\domains\wa-shop\wa-apps\shop\templates\layouts\BackendProductsListSection.html" */ ?>
<?php /*%%SmartyHeaderCode:1286465633692034e47fa912-64673774%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4117426d9698bb5e2fbb327c00eb47d9c8c143dd' => 
    array (
      0 => 'D:\\OSPanel\\domains\\wa-shop\\wa-apps\\shop\\templates\\layouts\\BackendProductsListSection.html',
      1 => 1677490456,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1286465633692034e47fa912-64673774',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'sidebar' => 0,
    'content' => 0,
    'wa_app_static_url' => 0,
    'wa' => 0,
    '_templates' => 0,
    '_locales' => 0,
    '_urls' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.14',
  'unifunc' => 'content_692034e4815fc9_21056983',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_692034e4815fc9_21056983')) {function content_692034e4815fc9_21056983($_smarty_tpl) {?><?php $_smarty_tpl->tpl_vars['_templates'] = new Smarty_variable(array(), null, 0);?><?php $_smarty_tpl->tpl_vars['_locales'] = new Smarty_variable(array(), null, 0);?><?php $_smarty_tpl->tpl_vars['_urls'] = new Smarty_variable(array(), null, 0);?>

<div class="s-products-page blank" id="js-products-page">
    <script>
        ( function($) {
            $("#js-products-page").data("ready", $.Deferred());
        })(jQuery);
    </script>

    <div class="s-products-page-body flexbox wrap-mobile">
        
        <?php echo $_smarty_tpl->tpl_vars['sidebar']->value;?>


        
        <div class="s-products-page-content" id="js-products-page-content">
            <?php echo $_smarty_tpl->tpl_vars['content']->value;?>

        </div>
    </div>

    <script>
        ( function($) {

            var sources = [{
                id: "wa-shop-products-main-sidebar-js",
                type: "js",
                uri: "<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
js/backend/products/main/sidebar.js?v=<?php echo $_smarty_tpl->tpl_vars['wa']->value->version();?>
"
            }, {
                id: "wa-shop-products-main-js",
                type: "js",
                uri: "<?php echo $_smarty_tpl->tpl_vars['wa_app_static_url']->value;?>
js/backend/products/main/main.js?v=<?php echo $_smarty_tpl->tpl_vars['wa']->value->version();?>
"
            }];

            $.wa.loadSources(sources).done( function() {
                $.wa_shop_products.init.initProductsMain({
                    $wrapper: $("#js-products-page"),
                    templates: <?php echo json_encode($_smarty_tpl->tpl_vars['_templates']->value);?>
,
                    locales: <?php echo json_encode($_smarty_tpl->tpl_vars['_locales']->value);?>
,
                    urls: <?php echo json_encode($_smarty_tpl->tpl_vars['_urls']->value);?>

                });
            });

        })(jQuery);
    </script>
</div>
<?php }} ?>