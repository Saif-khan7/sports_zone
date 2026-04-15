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
        echo '<style>';
        echo '.link-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:14px;}';
        echo '.link-btn{display:inline-flex;align-items:center;justify-content:center;padding:6px 10px;border-radius:6px;font-size:.75rem;text-decoration:none;font-weight:700;border:1px solid rgba(255,255,255,.15);}';
        echo '.link-btn.youtube{color:#fff;background:#dc2626;}';
        echo '.link-btn.live{color:#fff;background:#b91c1c;}';
        echo '.link-btn.map{color:#0f172a;background:#34d399;}';
        echo '</style>';
    }
}

if (!function_exists('sz_render_match_links')) {
    function sz_render_match_links(array $match, string $wrapperClass = 'link-row'): void
    {
        $youtube = trim((string)($match['youtube_link'] ?? ''));
        $live = trim((string)($match['livestream_link'] ?? ''));
        $map = trim((string)($match['google_maps_link'] ?? ''));

        if ($youtube === '' && $live === '' && $map === '') {
            return;
        }

        echo '<div class="' . htmlspecialchars($wrapperClass, ENT_QUOTES, 'UTF-8') . '">';

        if ($youtube !== '') {
            echo '<a class="link-btn youtube" href="' . htmlspecialchars($youtube, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">YouTube</a>';
        }

        if ($live !== '') {
            echo '<a class="link-btn live" href="' . htmlspecialchars($live, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">Livestream</a>';
        }

        if ($map !== '') {
            echo '<a class="link-btn map" href="' . htmlspecialchars($map, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">Map</a>';
        }

        echo '</div>';
    }
}
