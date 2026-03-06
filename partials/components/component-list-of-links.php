<?php

$args = array_merge([
    'custom_class' => '',
    'title' => '',
    'heading_tag' => 'none',
    'content' => '',
], $args);
extract($args);

if (empty($content)) {
    return;
}

// Clean up the content
$content_cleaned = trim($content);

// Check if content has HTML list tags
$has_ul = strpos($content_cleaned, '<ul') !== false;
$has_ol = strpos($content_cleaned, '<ol') !== false;

// Determine the type of list
$list_type = 'plain'; // default
if ($has_ol) {
    $list_type = 'ordered';
} elseif ($has_ul) {
    $list_type = 'unordered';
}

// Process content based on list type
$items = [];

if ($list_type === 'plain') {
    // Split by line breaks for plain text
    $lines = preg_split('/\r\n|\r|\n/', $content_cleaned);
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line)) {
            // Extract URL and text from link
            $url = '';
            $text = $line;
            $target = '';

            if (preg_match('/<a[^>]+href=["\']([^"\']+)["\']([^>]*)>(.*?)<\/a>/i', $line, $matches)) {
                $url = $matches[1];
                $text = strip_tags($matches[3]);
                // Check for target="_blank"
                if (preg_match('/target=["\']_blank["\']/i', $matches[2])) {
                    $target = '_blank';
                }
            } else {
                $text = strip_tags($line);
            }

            // Only add if text is not empty after stripping tags
            if (!empty(trim($text))) {
                $items[] = [
                    'url' => $url,
                    'text' => $text,
                    'target' => $target
                ];
            }
        }
    }
} else {
    // Parse HTML list items
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $content_cleaned, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    $list_items = $dom->getElementsByTagName('li');

    foreach ($list_items as $item) {
        $item_content = '';
        foreach ($item->childNodes as $child) {
            $item_content .= $dom->saveHTML($child);
        }

        // Extract URL and text from link
        $url = '';
        $text = trim($item_content);
        $target = '';

        if (preg_match('/<a[^>]+href=["\']([^"\']+)["\']([^>]*)>(.*?)<\/a>/i', $item_content, $matches)) {
            $url = $matches[1];
            $text = strip_tags($matches[3]);
            // Check for target="_blank"
            if (preg_match('/target=["\']_blank["\']/i', $matches[2])) {
                $target = '_blank';
            }
        } else {
            $text = strip_tags($item_content);
        }

        // Only add if text is not empty after stripping tags
        if (!empty(trim($text))) {
            $items[] = [
                'url' => $url,
                'text' => $text,
                'target' => $target
            ];
        }
    }
}

if (empty($items)) {
    return;
}

?>

<div class="component-list-of-links <?php echo esc_attr($custom_class); ?> component-list-of-links--<?php echo esc_attr($list_type); ?>" data-animate="fade-up">

    <?php if (!empty($title)) : ?>
        <div class="component-list-of-links__header">
            <?php
            echo get_dynamic_heading(
                $title,
                $heading_tag,
                'component-list-of-links__title font-body-lg theme__text--default',
                []
            );
            ?>
        </div>
    <?php endif; ?>

    <div class="component-list-of-links__list">
        <?php foreach ($items as $index => $item) : ?>
            <?php
            $item_url = !empty($item['url']) ? $item['url'] : '#';
            $item_text = !empty($item['text']) ? $item['text'] : '';
            $item_target = !empty($item['target']) && $item['target'] === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
            <a href="<?php echo esc_url($item_url); ?>" class="component-list-of-links__item" <?php echo $item_target; ?> data-animate="fade-up">
                <?php if ($list_type === 'ordered') : ?>
                    <span class="component-list-of-links__number font-body-md theme__text--default">
                        <?php echo sprintf('%02d', $index + 1); ?>
                    </span>
                <?php elseif ($list_type === 'unordered') : ?>
                    <span class="component-list-of-links__icon">
                        <?php echo file_get_contents(get_template_directory() . '/assets/general-icons/check.svg'); ?>
                    </span>
                <?php endif; ?>

                <div class="component-list-of-links__content font-body-lg theme__text--default">
                    <?php echo esc_html($item_text); ?>
                </div>

                <span class="component-list-of-links__arrow">
                    <?php echo file_get_contents(get_template_directory() . '/assets/general-icons/arrow-right.svg'); ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</div>