<?php

namespace App\Modules\Experience\Presenters;

use App\Models\Cafe;

/**
 * The sections of a cafe site, for its header and menu.
 */
final class StageNavigation
{
    /**
     * @param  array<string, string>  $labels
     * @return list<array{key: string, label: string, href: string}>
     */
    public static function for(Cafe $cafe, string $locale, array $labels): array
    {
        $url = fn (string $route) => route($route, ['cafeSlug' => $cafe->slug, 'lang' => $locale]);

        return [
            ['key' => 'menu', 'label' => $labels['menu_heading'], 'href' => $url('cafe.menu')],
            ['key' => 'seating', 'label' => $labels['seating_heading'], 'href' => $url('cafe.seating')],
            ['key' => 'facilities', 'label' => $labels['facilities_heading'], 'href' => $url('cafe.facilities')],
            ['key' => 'info', 'label' => $labels['info_heading'], 'href' => $url('cafe.info')],
            ['key' => 'staff', 'label' => $labels['staff_heading'], 'href' => $url('cafe.staff')],
            ['key' => 'reservation', 'label' => $labels['reservation_heading'], 'href' => $url('cafe.reservation')],
        ];
    }
}
