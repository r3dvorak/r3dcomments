<?php
/**
 * @package     mod_r3dcomments_latest
 * @version     6.3.0
 * @license     GNU GPL v2 or later
 */

namespace Joomla\Module\R3dcommentsLatest\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData()
    {
        $data = parent::getLayoutData();
        $items = $this->getHelperFactory()->getHelper('R3dcommentsLatestHelper')->getItems(
            $data['params'],
            $this->getApplication()
        );

        if (!$items) {
            $data['items'] = [];

            return $data;
        }

        $data['items'] = $items;

        return $data;
    }
}
