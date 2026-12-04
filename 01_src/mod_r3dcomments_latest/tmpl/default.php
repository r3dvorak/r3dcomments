<?php
/**
 * @package     mod_r3dcomments_latest
 * @version     6.3.3
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;

$showAuthor  = (bool) $params->get('show_author', 1);
$showDate    = (bool) $params->get('show_date', 1);
$showArticle = (bool) $params->get('show_article', 1);
$showExcerpt = (bool) $params->get('show_excerpt', 1);
$linkArticle = (bool) $params->get('link_article', 1);
$showDivider = (bool) $params->get('show_divider', 0);
$titleTag    = strtolower((string) $params->get('title_tag', 'h3'));
$titleTag    = in_array($titleTag, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $titleTag : 'h3';
$excerptMax  = (int) $params->get('excerpt_length', 160);
$excerptMax  = $excerptMax > 0 ? min($excerptMax, 1000) : 1000;
$dateFormat  = (string) $params->get('date_format', 'DATE_FORMAT_LC3');

$displayOrders = [
    'comment_title_author_date' => ['comment', 'title', 'author', 'date'],
    'title_author_date_comment' => ['title', 'author', 'date', 'comment'],
    'date_title_author_comment' => ['date', 'title', 'author', 'comment'],
    'author_title_date_comment' => ['author', 'title', 'date', 'comment'],
    'title_comment_author_date' => ['title', 'comment', 'author', 'date'],
    'author_date_title_comment' => ['author', 'date', 'title', 'comment'],
];
$displayOrderKey = (string) $params->get('display_order', 'date_title_author_comment');
$displayOrder    = $displayOrders[$displayOrderKey] ?? $displayOrders['date_title_author_comment'];
?>
<ul class="mod-r3dcomments-latest list-unstyled">
    <?php foreach ($items as $index => $item) : ?>
        <?php
        $excerpt = (string) $item->excerpt;
        if ($excerptMax > 0 && mb_strlen($excerpt) > $excerptMax) {
            $excerpt = rtrim(mb_substr($excerpt, 0, $excerptMax)) . '…';
        }

        $articleTitle = (string) $item->article_title;
        $articleUrl   = htmlspecialchars($item->article_url, ENT_QUOTES, 'UTF-8');
        $commentText  = htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8');
        $titleText    = htmlspecialchars($articleTitle, ENT_QUOTES, 'UTF-8');
        $authorText   = htmlspecialchars((string) $item->author, ENT_QUOTES, 'UTF-8');
        $dateText     = HTMLHelper::_('date', $item->created, $dateFormat);

        $parts = [
            'comment' => $showExcerpt && $excerpt !== ''
                ? ($linkArticle
                    ? '<a class="mod-r3dcomments-latest__comment" href="' . $articleUrl . '">' . $commentText . '</a>'
                    : '<span class="mod-r3dcomments-latest__comment">' . $commentText . '</span>')
                : '',
            'title' => $showArticle && $articleTitle !== ''
                ? '<' . $titleTag . ' class="mod-r3dcomments-latest__article">'
                    . ($linkArticle
                        ? '<a href="' . $articleUrl . '">' . $titleText . '</a>'
                        : $titleText)
                    . '</' . $titleTag . '>'
                : '',
            'author' => $showAuthor
                ? '<small class="mod-r3dcomments-latest__author">' . $authorText . '</small>'
                : '',
            'date' => $showDate
                ? '<small class="mod-r3dcomments-latest__date"><time datetime="'
                    . htmlspecialchars((string) $item->created, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($dateText, ENT_QUOTES, 'UTF-8') . '</time></small>'
                : '',
        ];
        ?>
        <li class="mod-r3dcomments-latest__item mb-3">
            <?php foreach ($displayOrder as $part) : ?>
                <?php if ($parts[$part] !== '') : ?>
                    <?php echo $parts[$part]; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </li>
        <?php if ($showDivider && $index < count($items) - 1) : ?>
            <li class="mod-r3dcomments-latest__divider" aria-hidden="true"><hr></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>
