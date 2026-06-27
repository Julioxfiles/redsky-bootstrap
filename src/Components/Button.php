<?php

declare(strict_types=1);

namespace RedSky\Bootstrap\Components;

use RedSky\View\Component;

final class Button extends Component
{
    /**
     * Bootstrap button component.
     *
     * Config:
     * - text (string)
     * - type (string) primary|secondary|success|danger|warning|info|light|dark|link
     * - class (string)
     * - url (string|null) -> si existe, renderiza <a>
     * - submit (bool) -> si true, renderiza <button type="submit">
     */
    public static function make(array $config = []): string
    {
        $text   = $config['text'] ?? 'Button';
        $type   = $config['type'] ?? 'primary';
        $class  = $config['class'] ?? '';
        $url    = $config['url'] ?? null;
        $submit = $config['submit'] ?? false;

        $baseClass = 'btn btn-' . self::e($type) . ' ' . self::e($class);

        // Link button
        if ($url !== null) {
            return '<a href="' . self::e($url) . '" class="' . $baseClass . '">' 
                . self::e($text) . 
            '</a>';
        }

        // Submit button
        if ($submit) {
            return '<button type="submit" class="' . $baseClass . '">'
                . self::e($text) .
            '</button>';
        }

        // Normal button
        return '<button type="button" class="' . $baseClass . '">'
            . self::e($text) .
        '</button>';
    }
}

/*

use RedSky\Bootstrap\Components\Button;

echo Button::make([
    'text' => 'TEST DIRECTO',
    'type' => 'danger'
]);

*/