<?php

namespace App\Support;

/**
 * Describes the settings editable from the admin "Paramètres" page, grouped by tab.
 *
 * Types: text, email, url, translatable, translatable_long, image, video.
 */
class SettingsSchema
{
    public const SEO_PAGES = [
        'home' => 'Accueil',
        'collections' => 'Collections',
        'process' => 'Le processus',
        'posts' => 'Actualités',
        'about' => 'À propos',
        'contact' => 'Contact',
    ];

    public const MAX_FAQ = 8;

    /**
     * @return array<string, array{label: string, fields: array<string, array{label: string, type: string, help?: string}>}>
     */
    public static function groups(): array
    {
        return [
            'contact' => [
                'label' => 'Contact',
                'fields' => [
                    'contact.email' => ['label' => 'E-mail affiché sur le site', 'type' => 'email'],
                    'contact.phone' => ['label' => 'Téléphone', 'type' => 'text'],
                    'contact.whatsapp' => ['label' => 'Numéro WhatsApp (format international, ex. +1 581 000 0000)', 'type' => 'text', 'help' => 'Utilisé par tous les boutons « Commander » et WhatsApp du site.'],
                    'contact.address' => ['label' => 'Adresse / ville', 'type' => 'translatable'],
                    'contact.hours' => ['label' => 'Horaires', 'type' => 'translatable'],
                    'notifications.admin_email' => ['label' => 'E-mail qui reçoit les notifications (messages, commandes, demandes)', 'type' => 'email'],
                ],
            ],
            'social' => [
                'label' => 'Réseaux sociaux',
                'fields' => [
                    'social.facebook' => ['label' => 'Facebook', 'type' => 'url'],
                    'social.instagram' => ['label' => 'Instagram', 'type' => 'url'],
                    'social.tiktok' => ['label' => 'TikTok', 'type' => 'url'],
                    'social.youtube' => ['label' => 'YouTube', 'type' => 'url'],
                    'social.pinterest' => ['label' => 'Pinterest', 'type' => 'url'],
                ],
            ],
            'home' => [
                'label' => 'Page d’accueil',
                'fields' => [
                    'home.announcement' => ['label' => 'Bandeau du haut', 'type' => 'translatable'],
                    'home.hero_kicker' => ['label' => 'Petit titre au-dessus du grand titre', 'type' => 'translatable'],
                    'home.hero_title' => ['label' => 'Grand titre', 'type' => 'translatable'],
                    'home.hero_text' => ['label' => 'Proposition de valeur', 'type' => 'translatable_long'],
                    'home.hero_image' => ['label' => 'Photo de la bannière', 'type' => 'image'],
                    'home.hero_video' => ['label' => 'Vidéo de la bannière (MP4, prioritaire sur la photo)', 'type' => 'video'],
                    'home.marquee' => ['label' => 'Mots du bandeau défilant (séparés par des virgules)', 'type' => 'translatable'],
                    'home.quote' => ['label' => 'Citation', 'type' => 'translatable_long'],
                    'home.quote_author' => ['label' => 'Auteur de la citation', 'type' => 'translatable'],
                    'home.studio_video_url' => ['label' => 'Vidéo « coulisses de l’atelier » (lien YouTube, Vimeo ou MP4)', 'type' => 'url'],
                    'home.studio_text' => ['label' => 'Phrase de la bande vidéo', 'type' => 'translatable'],
                ],
            ],
            'about' => [
                'label' => 'À propos',
                'fields' => [
                    'about.title' => ['label' => 'Titre', 'type' => 'translatable'],
                    'about.body' => ['label' => 'Texte', 'type' => 'translatable_long'],
                    'about.image' => ['label' => 'Photo', 'type' => 'image'],
                ],
            ],
            'other' => [
                'label' => 'Recherche & WhatsApp',
                'fields' => [
                    'search.suggestions' => ['label' => 'Suggestions de recherche (séparées par des virgules)', 'type' => 'translatable'],
                    'whatsapp.order_message' => ['label' => 'Message WhatsApp après une commande (:reference et :model sont remplacés)', 'type' => 'translatable_long'],
                    'whatsapp.general_message' => ['label' => 'Message WhatsApp général', 'type' => 'translatable_long'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, array{label: string, type: string}>
     */
    public static function fields(): array
    {
        return collect(self::groups())->flatMap(fn (array $group): array => $group['fields'])->all();
    }

    /**
     * HTML/validation-safe field name for a setting key ("home.hero_title" → "home__hero_title").
     */
    public static function input(string $key): string
    {
        return str_replace('.', '__', $key);
    }
}
