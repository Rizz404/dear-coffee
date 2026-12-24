<?php

namespace App\Modules\Experience\Presenters;

use App\Models\Cafe;
use App\Models\CafeKnowledgeItem;
use App\Models\MenuItem;
use App\Models\SeatingArea;
use Illuminate\Support\Collection;

/**
 * What the AI Barista says when the guest steps into a scene. Every sentence
 * is built from stored cafe data, never generated.
 */
final class SceneNarrations
{
    /**
     * @param  Collection<int, MenuItem>  $items
     */
    public static function menu(Cafe $cafe, Collection $items, string $locale): ?string
    {
        if ($items->isEmpty()) {
            return null;
        }

        return str_replace(
            [':count', ':price'],
            [(string) $items->count(), $cafe->currency.' '.number_format((float) $items->min('price'), 0, ',', '.')],
            StageCopy::narration($locale)[$items->count() === 1 ? 'menu_one' : 'menu']
        );
    }

    /**
     * @param  Collection<int, SeatingArea>  $areas
     */
    public static function seating(Collection $areas, string $locale): ?string
    {
        if ($areas->isEmpty()) {
            return null;
        }

        return str_replace(
            [':count', ':first'],
            [(string) $areas->count(), $areas->first()->translatedName($locale)],
            StageCopy::narration($locale)[$areas->count() === 1 ? 'seating_one' : 'seating']
        );
    }

    /**
     * Intros for the facilities list and the cafe information scene, built
     * only from stored cafe data.
     *
     * @param  Collection<int, CafeKnowledgeItem>  $facilities
     * @return array{facilities: ?string, info: string}
     */
    public static function scenes(Cafe $cafe, Collection $facilities, string $locale): array
    {
        $templates = StageCopy::narration($locale);
        $separator = $locale === 'ja' ? '、' : '; ';
        $time = fn (?string $value) => $value ? substr($value, 0, 5) : null;

        $intro = null;

        if ($facilities->isNotEmpty()) {
            $examples = $facilities->take(3)->map(fn ($item) => $item->translatedTitle($locale))->implode($separator);
            $intro = str_replace(
                [':count', ':examples'],
                [(string) $facilities->count(), $examples],
                $templates[$facilities->count() === 1 ? 'facilities_one' : 'facilities']
            );
        }

        $location = collect([$cafe->city, $cafe->country])->filter()->implode($locale === 'ja' ? '、' : ', ');
        $parts = [str_replace(':cafe', $cafe->name, $templates['info_welcome'])];

        if ($location !== '') {
            $parts[] = str_replace(':location', $location, $templates['info_place']);
        }

        if ($time($cafe->opening_time) && $time($cafe->closing_time)) {
            $parts[] = str_replace([':open', ':close'], [$time($cafe->opening_time), $time($cafe->closing_time)], $templates['info_hours']);
        }

        $parts[] = $templates['info_more'];

        return ['facilities' => $intro, 'info' => implode(' ', $parts)];
    }
}
