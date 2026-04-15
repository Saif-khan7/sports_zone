<?php

if (!function_exists('sz_render_component_styles')) {
    function sz_render_component_styles(): void
    {
        echo '<style>';
        echo '.sz-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:700;font-size:.9rem;transition:all .25s ease;border:1px solid transparent;cursor:pointer;}';
        echo '.sz-btn:hover{transform:translateY(-2px);}';
        echo '.sz-btn-primary{background:var(--accent-blue);color:#0f172a;}';
        echo '.sz-btn-secondary{background:transparent;border-color:var(--accent-blue);color:var(--accent-blue);}';
        echo '.sz-btn-success{background:var(--accent-green);color:#0f172a;}';
        echo '.sz-btn-muted{background:rgba(255,255,255,.03);border-color:rgba(255,255,255,.15);color:var(--text-dim);}';
        echo '.sz-btn-sm{padding:6px 12px;font-size:.85rem;border-radius:6px;font-weight:600;}';
        echo '.sz-btn-block{display:flex;width:100%;}';
        echo '.sz-card{background:var(--card-bg);border:1px solid rgba(255,255,255,.05);border-radius:14px;padding:30px;}';
        echo '.sz-card-sm{padding:20px;}';
        echo '</style>';
    }
}

if (!function_exists('sz_render_button')) {
    function sz_render_button(
        string $label,
        string $href,
        string $variant = 'primary',
        string $extraClass = '',
        array $attributes = []
    ): void {
        $variantClass = match ($variant) {
            'secondary' => 'sz-btn-secondary',
            'success' => 'sz-btn-success',
            'muted' => 'sz-btn-muted',
            default => 'sz-btn-primary',
        };

        $classes = trim('sz-btn ' . $variantClass . ' ' . $extraClass);
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        $safeHref = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');

        $attrText = '';
        foreach ($attributes as $key => $value) {
            $safeKey = htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8');
            $safeValue = htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
            $attrText .= ' ' . $safeKey . '="' . $safeValue . '"';
        }

        echo '<a class="' . htmlspecialchars($classes, ENT_QUOTES, 'UTF-8') . '" href="' . $safeHref . '"' . $attrText . '>' . $safeLabel . '</a>';
    }
}
