<?php
/**
 * @package     mod_r3dcomments_latest
 * @version     6.3.3
 * @copyright   Copyright (C) 2026 Richard Dvorak
 * @license     GNU GPL v2 or later
 */

namespace Joomla\Module\R3dcommentsLatest\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Router\Route;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Database\DatabaseAwareInterface;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Component\R3dcomments\Site\Helper\MarkupHelper;
use Joomla\Registry\Registry;
use Joomla\CMS\Language\Text;

final class R3dcommentsLatestHelper implements DatabaseAwareInterface
{
    use DatabaseAwareTrait;

    /**
     * Load published comments belonging to published com_content articles.
     *
     * @param   object  $params  Module parameters.
     *
     * @return  array<int, object>
     */
    public function getItems(Registry $params, SiteApplication $app): array
    {
        if (!class_exists(MarkupHelper::class)) {
            try {
                $app->bootComponent('com_r3dcomments');
            } catch (\Throwable) {
                return [];
            }
        }

        if (!class_exists(MarkupHelper::class)) {
            return [];
        }

        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                'c.id',
                'c.parent_id',
                'c.author_name',
                'c.comment',
                'c.created',
                'c.modified',
                'c.item_id',
                'a.title AS article_title',
                'a.alias AS article_alias',
                'a.catid',
                'a.language AS article_language',
                'u.name AS registered_author_name',
            ])
            ->from($db->quoteName('#__r3dcomments', 'c'))
            ->join(
                'INNER',
                $db->quoteName('#__content', 'a')
                . ' ON a.id = c.item_id AND c.context = ' . $db->quote('com_content.article')
            )
            ->join(
                'INNER',
                $db->quoteName('#__categories', 'cat') . ' ON cat.id = a.catid'
            )
            ->join(
                'LEFT',
                $db->quoteName('#__users', 'u') . ' ON u.id = c.user_id'
            )
            ->where('c.state = 1')
            ->where('a.state = 1')
            ->where('cat.published = 1');

        $now = $db->quote((new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s'));
        $query->where('(a.publish_up IS NULL OR a.publish_up = ' . $db->quote($db->getNullDate()) . ' OR a.publish_up <= ' . $now . ')');
        $query->where('(a.publish_down IS NULL OR a.publish_down = ' . $db->quote($db->getNullDate()) . ' OR a.publish_down >= ' . $now . ')');

        $levels = array_map('intval', (array) $app->getIdentity()->getAuthorisedViewLevels());
        $levels = array_values(array_filter($levels, static fn (int $level): bool => $level >= 0));

        if (!$levels) {
            return [];
        }

        $query->where('a.access IN (' . implode(',', $levels) . ')');
        $query->where('cat.access IN (' . implode(',', $levels) . ')');

        if ($app->getLanguageFilter()) {
            $languageTag = (string) $app->getLanguage()->getTag();
            if ($languageTag !== '') {
                $query->where(
                    '(' . $db->quoteName('a.language') . ' IN ('
                    . $db->quote('*') . ', ' . $db->quote($languageTag) . '))'
                );
            }
        }

        if (!$params->get('include_replies', 1)) {
            $query->where('c.parent_id = 0');
        }

        $categoryIds = $params->get('category_id', []);
        if (is_string($categoryIds)) {
            $categoryIds = preg_split('/[,|]/', $categoryIds, -1, PREG_SPLIT_NO_EMPTY);
        }
        $categoryIds = array_values(array_filter(array_map('intval', (array) $categoryIds)));

        if ($categoryIds) {
            $query->where('a.catid IN (' . implode(',', $categoryIds) . ')');
        }

        switch ((string) $params->get('ordering', 'latest')) {
            case 'oldest':
                $query->order('c.created ASC, c.id ASC');
                break;

            case 'modified':
                $query->order('COALESCE(c.modified, c.created) DESC, c.id DESC');
                break;

            case 'random':
                $query->order('RAND()');
                break;

            case 'latest':
            default:
                $query->order('c.created DESC, c.id DESC');
                break;
        }

        $limit = min(100, max(1, (int) $params->get('count', 5)));
        $db->setQuery($query, 0, $limit);

        try {
            $items = $db->loadObjectList();
        } catch (\RuntimeException) {
            return [];
        }

        foreach ($items as $item) {
            $item->author = trim((string) $item->author_name);
            if ($item->author === '') {
                $item->author = trim((string) $item->registered_author_name);
            }
            if ($item->author === '') {
                $item->author = Text::_('MOD_R3DCOMMENTS_LATEST_ANONYMOUS');
            }

            $item->excerpt = MarkupHelper::renderPreviewText((string) $item->comment);
            $slug = (int) $item->item_id . ':' . (string) $item->article_alias;
            $item->article_url = Route::_(RouteHelper::getArticleRoute($slug, (int) $item->catid, (string) $item->article_language));
        }

        return $items;
    }
}
