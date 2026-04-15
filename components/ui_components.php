<?php

if (!function_exists('sz_render_component_styles')) {
    function sz_render_component_styles(): void
    {
        // Styles are now loaded globally from /sportzone/assets/components.css.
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
            'danger' => 'sz-btn-danger',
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
