<?php

declare(strict_types=1);

namespace ICO\View;

use InvalidArgumentException;

/**
 * Icônes SVG de l'interface.
 *
 * Elles prennent la couleur et la taille du texte voisin et sont masquées aux
 * lecteurs d'écran : l'élément qui les contient doit porter le libellé.
 *
 * Usage : Icon::svg('trash') en PHP, {{ icon('trash') }} dans une vue Twig.
 */
final class Icon
{
    /** Tracés sur une grille de 24 × 24. */
    private const array PATHS = [
        'adult'    => '<circle cx="12" cy="12" r="10"/><path d="M7 9.5 9 8v8"/><circle cx="14.5" cy="10" r="2"/><circle cx="14.5" cy="14" r="2"/>',
        'check'    => '<path d="m5 12 5 5L20 7"/>',
        'copy'     => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
        'eye'      => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'film'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4v16M16 4v16M3 9h5M3 15h5M16 9h5M16 15h5"/>',
        'folder'   => '<path d="M3 6a1 1 0 0 1 1-1h5l2 3h9a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>',
        'grip'     => '<path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" stroke-width="3"/>',
        'image'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 16-5-5L5 20"/>',
        'link'     => '<path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1.5 1.5"/><path d="M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1.5-1.5"/>',
        'list'     => '<path d="M9 6h12M9 12h12M9 18h12"/><path d="M4 6h.01M4 12h.01M4 18h.01" stroke-width="3"/>',
        'lock'     => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'move'     => '<path d="M4 5v6a4 4 0 0 0 4 4h12"/><path d="m15 10 5 5-5 5"/>',
        'pencil'   => '<path d="M4 20h4L20 8l-4-4L4 16z"/><path d="m13 7 4 4"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'quote'    => '<path d="M10 7H5v6h5zM10 13c0 2-1 4-4 4M19 7h-5v6h5zM19 13c0 2-1 4-4 4"/>',
        'refresh'  => '<path d="M4 4v5h5"/><path d="M4.5 15a8 8 0 1 0 .5-7.5L4 9"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m21 21-5-5"/>',
        'star'     => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9z"/>',
        'trash'    => '<path d="M4 6h16M9 6V4h6v2M6 6l1 15h10l1-15M10 11v6M14 11v6"/>',
        'warning'  => '<path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17h.01"/>',
    ];

    public static function svg(string $name): string
    {
        $paths = self::PATHS[$name] ?? throw new InvalidArgumentException("Icône inconnue : {$name}");

        return '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-' . $name . '" viewBox="0 0 24 24"'
            . ' width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"'
            . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
    }
}
