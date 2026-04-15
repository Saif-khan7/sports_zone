<?php

if (!function_exists('sz_render_page_intro')) {
    function sz_render_page_intro(string $title, string $subtitle = '', string $wrapperClass = ''): void
    {
        $class = trim('header-content ' . $wrapperClass);
        echo '<div class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '">';
        echo '<h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1>';

        if ($subtitle !== '') {
            echo '<p style="color: var(--text-dim)">' . htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') . '</p>';
        }

        echo '</div>';
    }
}

if (!function_exists('sz_render_empty_state')) {
    function sz_render_empty_state(string $message, string $class = 'no-results'): void
    {
        echo '<div class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '">';
        echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '</div>';
    }
}

if (!function_exists('sz_render_match_link_styles')) {
    function sz_render_match_link_styles(): void
    {
        // Styles are now loaded globally from /sportzone/assets/components.css.
    }
}

if (!function_exists('sz_render_match_links')) {
    function sz_render_match_links(array $match, string $wrapperClass = 'link-row'): void
    {
        $youtube = trim((string)($match['youtube_link'] ?? ''));
        $map = trim((string)($match['google_maps_link'] ?? ''));

        if ($youtube === '' && $map === '') {
            return;
        }

        echo '<div class="' . htmlspecialchars($wrapperClass, ENT_QUOTES, 'UTF-8') . '">';

        if ($youtube !== '') {
            echo '<a class="link-btn youtube" href="' . htmlspecialchars($youtube, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">YouTube</a>';
        }

        if ($map !== '') {
            echo '<a class="link-btn map" href="' . htmlspecialchars($map, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">Map</a>';
        }

        echo '</div>';
    }
}
