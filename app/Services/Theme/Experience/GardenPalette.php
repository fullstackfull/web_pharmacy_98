<?php

namespace App\Services\Theme\Experience;

/**
 * The colours of the garden: how a page is lit by day and by night when the merchant chose nothing else.
 *
 * A role that still holds the contract's own colour is drawn as the garden has it, and a colour the merchant chose is drawn as chosen and carried into every light, pane
 * and lamp that is made of it. The customer app holds the same table in garden_colors.dart, so the two are one house.
 */
final class GardenPalette
{
    public const DAY = 'light';

    public const NIGHT = 'dark';

    private const ROLES = [
        self::DAY => [
            'on_accent' => '#281E44', 'background' => '#EDE8F9', 'surface' => '#F8F4FE', 'surface_alt' => '#E4E1F5', 'text' => '#271C46', 'muted_text' => '#5B4E86',
            'border' => '#DFD3F8', 'highlight' => '#8BCFF8', 'success' => '#13624A', 'warning' => '#764506', 'error' => '#8F1A35', 'glass_tint' => '#FEFEFE',
        ],
        self::NIGHT => [
            'primary' => '#A4DBF9', 'on_primary' => '#281E44', 'on_accent' => '#281E44', 'background' => '#15082F', 'surface' => '#251C40', 'surface_alt' => '#432677',
            'muted_text' => '#B2AACA', 'border' => '#3F2C68', 'highlight' => '#8BCFF8', 'success' => '#2FE0AF', 'warning' => '#F3CE96', 'error' => '#F3AEBA',
            'glass_tint' => '#2C2351',
        ],
    ];

    private const SAND_LAMP = 'linear-gradient(150deg,#D3EEFE,#8BCFF8 46%,#4DB6F4)';

    private const LIGHTS = [
        self::DAY => [
            'ground' => 'linear-gradient(180deg,#F8F5FD,#EBE8F8 46%,#E5E0F5)', 'light-above' => 'rgba(204,236,255,.9)', 'light-below' => 'rgba(205,192,236,.72)',
            'pane' => 'linear-gradient(180deg,rgba(255,255,255,.94),rgba(246,246,252,.82) 46%,rgba(246,244,253,.78))', 'pane-over' => '#FEFEFE',
            'lit-edge' => '#FFFFFF', 'side-edge' => 'rgba(255,255,255,.9)', 'hair' => 'rgba(44,35,79,.11)', 'hair-strong' => 'rgba(44,35,79,.22)',
            'fill' => 'rgba(44,35,79,.055)', 'fill-strong' => 'rgba(44,35,79,.1)', 'shade' => 'rgba(74,36,143,.42)', 'second-ink' => '#4C3977',
            'sand' => '#1A82C3', 'sand-bright' => '#1E6CA7', 'sand-text' => '#105387', 'before' => '#4B8EC5', 'rest' => '#877FA9',
            'good' => '#1B795D', 'good-fill' => '#DCF2EA', 'back' => '#BE3A52', 'back-fill' => '#FBE1E4', 'warning-fill' => '#FAE9CC',
            'lamp' => 'linear-gradient(150deg,#753AE1,#5B27B1 48%,#302350)', 'lamp-glow' => 'rgba(104,48,200,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
        self::NIGHT => [
            'ground' => 'linear-gradient(180deg,#15092E,#15082E 46%,#1C1235)', 'light-above' => 'rgba(77,182,244,.14)', 'light-below' => 'rgba(123,75,229,.22)',
            'pane' => 'linear-gradient(180deg,rgba(92,56,163,.36),rgba(45,36,79,.46) 46%,rgba(34,25,62,.56))', 'pane-over' => '#292044',
            'lit-edge' => 'rgba(200,234,254,.7)', 'side-edge' => 'rgba(224,210,248,.17)', 'hair' => 'rgba(223,211,246,.12)', 'hair-strong' => 'rgba(223,211,246,.24)',
            'fill' => 'rgba(225,211,248,.07)', 'fill-strong' => 'rgba(225,211,248,.14)', 'shade' => 'rgba(0,0,0,.85)', 'second-ink' => '#DFD3F7',
            'sand' => '#81CBF8', 'sand-bright' => '#D0ECFC', 'sand-text' => '#A4DBF9', 'before' => '#5688B5', 'rest' => '#8274AF',
            'good' => '#1CC89A', 'good-fill' => '#154133', 'back' => '#FD92A6', 'back-fill' => '#5C1021', 'warning-fill' => '#33326C',
            'lamp' => self::SAND_LAMP, 'lamp-glow' => 'rgba(139,207,248,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
    ];

    /** How far a chosen colour is darkened before white is written on it in an evening pane. */
    private const EVENING_LEAST = 11.0;

    /** The deep green the shop's stages, films and evening panes are built of, in every light; the sand is what is written and lit on it. */
    private const EVENING = [
        'evening-lit' => '#6136AC', 'evening-soft' => '#4B1F8C', 'evening' => '#2C2352', 'evening-ink' => '#302350', 'evening-deep' => '#13092D', 'evening-sand' => '#A3D9FA',
    ];

    private readonly ExperienceContrast $contrast;

    /**
     * @param  array<string, string>  $asked  the palette the look asks for, as the contract names it
     * @param  int|null  $depth  how deep the shop's shadows are; as deep as the garden's own when nothing is said
     */
    public function __construct(private readonly array $asked, private readonly string $light, private readonly ?int $depth = null)
    {
        $this->contrast = new ExperienceContrast();
    }

    /**
     * The palette as it is worn: the garden's colour wherever the look says nothing of its own.
     *
     * @return array<string, string>
     */
    public function worn(): array
    {
        $garden = array_filter(self::ROLES[$this->light], fn (string $role): bool => $this->isUsual($role), ARRAY_FILTER_USE_KEY);

        return array_intersect_key($garden, $this->asked) + $this->asked;
    }

    /**
     * What a page is lit and filled with beyond the palette, by the name its custom property has.
     *
     * @return array<string, string>
     */
    public function lights(): array
    {
        $worn = $this->worn();
        $isNight = $this->light === self::NIGHT;
        $chosen = [];

        if (!$this->isUsual('background')) {
            $chosen['ground'] = $this->groundOf($worn['background']);
        }
        if (!$this->isUsual('accent')) {
            $grounds = [$worn['surface'], $worn['background']];
            $chosen = [
                'light-above' => $isNight ? $this->clear($worn['accent'], 14) : $this->clear($this->mixed($worn['accent'], '#FFFFFF', 55), 70),
                'sand' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::GRAPHICS),
                'sand-bright' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'sand-text' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'lamp-card' => $this->lampOf($worn['accent'], share: 50),
            ] + $chosen;
        }
        if (!$this->isUsual('surface')) {
            [$above, $middle, $below] = array_map(fn (int $share): string => $this->clear($worn['surface'], $share), $isNight ? [62, 72, 80] : [96, 88, 84]);
            $chosen += ['pane' => "linear-gradient(180deg,{$above},{$middle} 46%,{$below})", 'pane-over' => $worn['surface']];
        }
        if (!$this->isUsual('text')) {
            $chosen += ['second-ink' => $this->mixed($worn['text'], $worn['surface'], 18)];
            foreach ($isNight ? ['hair' => 12, 'hair-strong' => 24, 'fill' => 7, 'fill-strong' => 14] : ['hair' => 11, 'hair-strong' => 22, 'fill' => 5, 'fill-strong' => 10] as $name => $share) {
                $chosen[$name] = $this->clear($worn['text'], $share);
            }
        }
        foreach (['success' => 'good', 'error' => 'back', 'warning' => 'warning'] as $role => $name) {
            if (!$this->isUsual($role)) {
                $chosen += [$name => $worn[$role], "{$name}-fill" => $this->mixed($worn['surface'], $worn[$role], 14)];
            }
        }
        if (!$this->isUsual('primary')) {
            $chosen['lamp'] = $this->lampOf($worn['primary'], share: 18);
            $chosen['light-below'] = $isNight ? $this->clear($this->mixed($worn['primary'], '#000000', 45), 24) : $this->clear($this->mixed($worn['primary'], '#FFFFFF', 65), 60);
        } elseif ($isNight && isset($chosen['lamp-card'])) {
            $chosen['lamp'] = $chosen['lamp-card'];
        }
        if (!$this->isUsual('primary') || !$this->isUsual('accent')) {
            $chosen['lamp-glow'] = $this->clear($worn[$isNight ? 'accent' : 'primary'], 34);
        }

        if (!$this->isUsual('highlight')) {
            $ink = $this->contrast->inkOn($worn['highlight']);
            $chosen += ['offer' => $worn['highlight'], 'offer-ink' => $ink, 'highlight-ink' => $ink];
        }

        $usualDepth = ExperienceContract::defaults()['shape']['shadow'];
        if ($this->depth !== null && $this->depth !== $usualDepth) {
            $chosen['shade'] = $this->castAt($this->depth / $usualDepth);
        }

        // An offer is marked in the light of the shop until the look gives the offers a colour of their own.
        return $chosen + self::LIGHTS[$this->light] + [
            'lamp-ink' => $worn['on_primary'], 'lamp-card-ink' => $worn['on_accent'],
            'offer' => 'var(--lk-lamp)', 'offer-ink' => $worn['on_primary'], 'highlight-ink' => '#2F2351',
        ];
    }

    /**
     * The evening of the shop, made of the colours it wears by day: a stage is as dark in a light page as in a dark one.
     *
     * @return array<string, string>
     */
    public function evening(): array
    {
        $worn = $this->worn();
        $chosen = [];

        if (!$this->isUsual('primary')) {
            $ink = $this->readable($worn['primary'], on: ['#FFFFFF'], ink: '#000000', least: self::EVENING_LEAST);
            $chosen = [
                'evening-lit' => $this->mixed($ink, '#FFFFFF', 18), 'evening-soft' => $this->mixed($ink, '#FFFFFF', 7), 'evening' => $ink, 'evening-ink' => $ink,
                'evening-deep' => $this->mixed($ink, '#000000', 48),
            ];
        }
        if (!$this->isUsual('accent')) {
            $chosen['evening-sand'] = $this->readable($worn['accent'], on: [($chosen + self::EVENING)['evening-lit']], ink: '#FFFEFF', least: ExperienceContrast::TEXT);
        }

        return $chosen + self::EVENING;
    }

    private function isUsual(string $role): bool
    {
        return ($this->asked[$role] ?? null) === ExperienceContract::defaults()[$this->light][$role];
    }

    /** A page in the merchant's own colour with the same fall of light the garden has. */
    private function groundOf(string $background): string
    {
        $isDark = $this->contrast->inkOn($background) === ExperienceContrast::LIGHT_INK;
        $above = $this->mixed($background, '#FFFFFF', $isDark ? 3 : 30);
        $below = $this->mixed($background, '#000000', $isDark ? 16 : 4);

        return "linear-gradient(180deg,{$above},{$background} 46%,{$below})";
    }

    /** The garden's own shadow, as many times as dark. */
    private function castAt(float $times): string
    {
        return (string) preg_replace_callback('/[\d.]+(?=\)$)/', static fn (array $share): string => (string) round(min(1, (float) $share[0] * $times), 3), self::LIGHTS[$this->light]['shade']);
    }

    /** A lamp in one colour: lit where the light falls on it, itself where it ends. */
    private function lampOf(string $colour, int $share): string
    {
        return sprintf('linear-gradient(150deg,%s,%s 48%%,%s)', $this->mixed($colour, '#FFFFFF', $share), $this->mixed($colour, '#FFFFFF', (int) ($share * .4)), $colour);
    }

    /**
     * A colour brought towards the ink until it can be told from whatever it stands on: a pane, or the page itself.
     *
     * @param  list<string>  $on
     */
    private function readable(string $colour, array $on, string $ink, float $least): string
    {
        for ($share = 0; $share < 100; $share += 10) {
            $brought = $this->mixed($colour, $ink, $share);
            if (min(array_map(fn (string $ground): float => $this->contrast->ratio($brought, $ground), $on)) >= $least) {
                return $brought;
            }
        }

        return $ink;
    }

    private function mixed(string $over, string $color, int $share): string
    {
        return ExperienceStyles::mix(over: $over, color: $color, share: $share);
    }

    private function clear(string $colour, int $share): string
    {
        return 'rgba(' . ExperienceStyles::channels($colour) . ',' . round($share / 100, 2) . ')';
    }
}
