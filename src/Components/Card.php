<?php

declare(strict_types=1);

namespace RedSky\Bootstrap\Components;

use RedSky\View\Component;

final class Card extends Component
{
    /**
     * Render a Bootstrap-like card component.
     *
     * Config:
     * - title (string)
     * - text (string)
     * - footer (string)
     * - class (string)
     * - header (string)
     */
    public static function make(array $config = []): string
    {
        $title  = $config['title'] ?? null;
        $text   = $config['text'] ?? null;
        $footer = $config['footer'] ?? null;
        $header = $config['header'] ?? null;
        $class  = $config['class'] ?? '';

        $html = '<div class="card ' . self::e($class) . '">';

        // Header
        if ($header !== null) {
            $html .= '<div class="card-header">' . self::e($header) . '</div>';
        }

        // Body
        if ($title !== null || $text !== null) {
            $html .= '<div class="card-body">';

            if ($title !== null) {
                $html .= '<h5 class="card-title">' . self::e($title) . '</h5>';
            }

            if ($text !== null) {
                $html .= '<p class="card-text">' . self::e($text) . '</p>';
            }

            $html .= '</div>';
        }

        // Footer
        if ($footer !== null) {
            $html .= '<div class="card-footer">' . self::e($footer) . '</div>';
        }

        $html .= '</div>';

        return $html;
    }

}

/*

use RedSky\Bootstrap\Components\Card;

echo Card::make([
    'header' => 'Usuario',
    'title' => 'Juan Pérez',
    'text' => 'Perfil activo en el sistema',
    'footer' => 'Última actualización hoy'
]);

*/