<?php
/**
 * @package     mod_r3dcomments_latest
 * @version     6.3.1
 * @license     GNU GPL v2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Extension\Service\Provider\HelperFactory;
use Joomla\CMS\Extension\Service\Provider\Module;
use Joomla\CMS\Extension\Service\Provider\ModuleDispatcherFactory;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container)
    {
        $container->registerServiceProvider(new ModuleDispatcherFactory('\\Joomla\\Module\\R3dcommentsLatest'));
        $container->registerServiceProvider(new HelperFactory('\\Joomla\\Module\\R3dcommentsLatest\\Site\\Helper'));
        $container->registerServiceProvider(new Module());
    }
};
