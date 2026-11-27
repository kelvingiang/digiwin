<?php
declare(strict_types=1);

/**
 * [2026-11-27] - @author: Kelvin - View Template: Thanh điều hướng Breadcrumb chuẩn SEO & Schema BreadcrumbList (Home > Page > Cate > Title)
 */

if (!defined('ABSPATH')) {
    exit;
}

$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];
if (empty($items)) {
    return;
}

$totalItems  = count($items);
$schemaItems = [];

foreach ($items as $index => $item) {
    $name = trim((string) ($item['label'] ?? ''));
    $url  = trim((string) ($item['url'] ?? ''));
    if ($name === '') {
        continue;
    }

    $entry = [
        '@type'    => 'ListItem',
        'position' => $index + 1,
        'name'     => $name,
    ];
    if ($url !== '') {
        $entry['item'] = $url;
    }
    $schemaItems[] = $entry;
}
?>
<nav class="dgw-breadcrumb" aria-label="<?php echo esc_attr__('Breadcrumb', 'dgw'); ?>">
    <ol class="dgw-breadcrumb__list">
        <?php foreach ($items as $index => $item) :
            $label     = (string) ($item['label'] ?? '');
            $url       = (string) ($item['url'] ?? '');
            $isCurrent = !empty($item['is_current']) || ($index === $totalItems - 1);
            $isHome    = ($index === 0);
            $itemClass = 'dgw-breadcrumb__item' . ($isCurrent ? ' dgw-breadcrumb__item--current' : '');
        ?>
            <li class="<?php echo esc_attr($itemClass); ?>">
                <?php if (!$isCurrent && $url !== '') : ?>
                    <a class="dgw-breadcrumb__link" href="<?php echo esc_url($url); ?>">
                        <?php if ($isHome) : ?>
                            <svg class="dgw-breadcrumb__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 10.5L12 3l9 7.5"></path>
                                <path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"></path>
                            </svg>
                        <?php endif; ?>
                        <span><?php echo esc_html($label); ?></span>
                    </a>
                <?php else : ?>
                    <span class="dgw-breadcrumb__current" <?php echo $isCurrent ? 'aria-current="page"' : ''; ?>>
                        <?php echo esc_html($label); ?>
                    </span>
                <?php endif; ?>

                <?php if ($index < $totalItems - 1) : ?>
                    <span class="dgw-breadcrumb__sep" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
<?php if (!empty($schemaItems)) :
    $breadcrumbSchema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $schemaItems,
    ];
?>
<script type="application/ld+json"><?php echo wp_json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php endif; ?>
