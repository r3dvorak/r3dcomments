<?php
/**
 * @package     mod_r3dcomments_latest
 * @version     6.3.1
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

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
?>
<ul class="mod-r3dcomments-latest list-unstyled">
    <?php foreach ($items as $index => $item) : ?>
        <?php
        $excerpt = (string) $item->excerpt;
        if ($excerptMax > 0 && mb_strlen($excerpt) > $excerptMax) {
            $excerpt = rtrim(mb_substr($excerpt, 0, $excerptMax)) . '…';
        }
        $articleTitle = (string) $item->article_title;
        ?>
        <li class="mod-r3dcomments-latest__item mb-3">
            <?php if ($showExcerpt && $linkArticle) : ?>
                <a class="mod-r3dcomments-latest__comment" href="<?php echo htmlspecialchars($item->article_url, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php elseif ($showExcerpt) : ?>
                <span class="mod-r3dcomments-latest__comment"><?php echo htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>

            <?php if ($showArticle && $articleTitle) : ?>
                <<?php echo $titleTag; ?> class="mod-r3dcomments-latest__article">
                    <?php if ($linkArticle) : ?>
                        <a href="<?php echo htmlspecialchars($item->article_url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($articleTitle, ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php else : ?>
                        <?php echo htmlspecialchars($articleTitle, ENT_QUOTES, 'UTF-8'); ?>
                    <?php endif; ?>
                </<?php echo $titleTag; ?>>
            <?php endif; ?>

            <?php if ($showAuthor || $showDate) : ?>
                <small class="mod-r3dcomments-latest__meta">
                    <?php if ($showAuthor) : ?>
                        <span class="mod-r3dcomments-latest__author"><?php echo htmlspecialchars($item->author, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if ($showAuthor && $showDate) : ?> · <?php endif; ?>
                    <?php if ($showDate) : ?>
                        <time datetime="<?php echo htmlspecialchars((string) $item->created, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo HTMLHelper::_('date', $item->created, $dateFormat); ?>
                        </time>
                    <?php endif; ?>
                </small>
            <?php endif; ?>
        </li>
        <?php if ($showDivider && $index < count($items) - 1) : ?>
            <li class="mod-r3dcomments-latest__divider" aria-hidden="true"><hr></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>
