<?php
/**
 * josrachat 2.0.12: blindaje del gasto.
 * - Nuevo límite de mensajes de toda la tienda por hora (100 por defecto).
 *
 * @author josra
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_2_0_12($module)
{
    if (Configuration::get('JOSRACHAT_LIMIT_SHOP_HOUR') === false) {
        Configuration::updateValue('JOSRACHAT_LIMIT_SHOP_HOUR', 100);
    }

    return $module->getUpdater()->registerHooks();
}
