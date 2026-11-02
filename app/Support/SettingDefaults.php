<?php

namespace App\Support;

/**
 * Default values used until the settings are edited in the admin.
 */
class SettingDefaults
{
    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return [
            'contact.email' => 'angeglorycouture@gmail.com',
            'contact.phone' => '',
            'contact.whatsapp' => '',
            'contact.address' => ['fr' => 'Atelier à Québec, Canada', 'en' => 'Studio in Quebec City, Canada'],
            'contact.hours' => ['fr' => 'Lundi au vendredi · 9 h à 17 h', 'en' => 'Monday to Friday · 9 am to 5 pm'],
            'notifications.admin_email' => 'angeglorycouture@gmail.com',

            'social.facebook' => '',
            'social.instagram' => '',
            'social.tiktok' => '',
            'social.youtube' => '',
            'social.pinterest' => '',

            'home.announcement' => [
                'fr' => 'Consultation gratuite sur rendez-vous · Atelier au Canada',
                'en' => 'Free consultation by appointment · Studio in Canada',
            ],
            'home.hero_kicker' => ['fr' => 'Couture sur mesure · Canada', 'en' => 'Made-to-measure couture · Canada'],
            'home.hero_title' => [
                'fr' => 'Révélez votre éclat pour les plus beaux moments de votre vie',
                'en' => 'Reveal your radiance for the most beautiful moments of your life',
            ],
            'home.hero_text' => [
                'fr' => 'Nous créons des pièces sur mesure qui permettent aux femmes de se sentir valorisées, confiantes et rayonnantes lors des moments les plus importants de leur vie.',
                'en' => 'We create made-to-measure pieces that help women feel valued, confident and radiant at the most important moments of their lives.',
            ],
            'home.hero_image' => null,
            'home.hero_video' => null,
            'home.marquee' => [
                'fr' => 'Sur mesure, Mariage, Soirée, Cocktail, Cérémonie, Fait main',
                'en' => 'Made to measure, Bridal, Evening, Cocktail, Ceremony, Handmade',
            ],
            'home.quote' => [
                'fr' => 'Chaque femme mérite une pièce qui lui ressemble : pensée pour elle, ajustée à elle, et qui la fait rayonner le jour où tous les regards se posent sur elle.',
                'en' => 'Every woman deserves a piece that reflects who she is: designed for her, fitted to her, and making her shine on the day all eyes are on her.',
            ],
            'home.quote_author' => ['fr' => 'Ange Glory, fondatrice et créatrice', 'en' => 'Ange Glory, founder and designer'],
            'home.studio_video_url' => '',
            'home.studio_text' => [
                'fr' => 'Chaque point, chaque ajustement, pensé pour vous.',
                'en' => 'Every stitch, every adjustment, designed for you.',
            ],

            'about.title' => ['fr' => 'Notre histoire', 'en' => 'Our story'],
            'about.body' => [
                'fr' => "Ange Glory est créatrice de mode et fondatrice d'Ange Glory Couture.\n\nSa mission : valoriser les femmes et leur donner confiance grâce à des tenues de soirée et de cérémonie haut de gamme, conçues sur mesure.\n\nDe la consultation aux essayages, chaque pièce est pensée pour celle qui la portera, avec des tissus choisis avec soin et un souci du détail constant.",
                'en' => "Ange Glory is a fashion designer and the founder of Ange Glory Couture.\n\nHer mission: to celebrate women and give them confidence through high-end, made-to-measure evening and ceremony wear.\n\nFrom the consultation to the fittings, every piece is designed for the woman who will wear it, with carefully chosen fabrics and constant attention to detail.",
            ],
            'about.image' => null,

            'process.steps' => [
                ['title' => ['fr' => 'Consultation gratuite', 'en' => 'Free consultation'], 'text' => ['fr' => 'Nous échangeons sur votre événement, votre style et vos envies.', 'en' => 'We talk about your event, your style and your wishes.']],
                ['title' => ['fr' => 'Croquis et choix des tissus', 'en' => 'Sketches and fabric selection'], 'text' => ['fr' => 'Ange Glory dessine votre pièce et vous guide dans le choix des matières.', 'en' => 'Ange Glory sketches your piece and guides you through the choice of fabrics.']],
                ['title' => ['fr' => 'Essayages', 'en' => 'Fittings'], 'text' => ['fr' => 'Chaque détail est ajusté à vos mesures jusqu’à la perfection.', 'en' => 'Every detail is adjusted to your measurements until it is perfect.']],
                ['title' => ['fr' => 'Retrait ou livraison', 'en' => 'Pick-up or delivery'], 'text' => ['fr' => 'Votre pièce unique est prête pour votre grand moment.', 'en' => 'Your one-of-a-kind piece is ready for your big moment.']],
            ],
            'faq.items' => [
                ['q' => ['fr' => 'Combien de temps faut-il pour une création sur mesure ?', 'en' => 'How long does a made-to-measure piece take?'], 'a' => ['fr' => 'Comptez en général plusieurs semaines selon le modèle. Le délai exact vous est donné lors de la consultation.', 'en' => 'Usually several weeks depending on the design. The exact timeline is given during the consultation.']],
                ['q' => ['fr' => 'La consultation est-elle payante ?', 'en' => 'Is the consultation free?'], 'a' => ['fr' => 'Non, la première consultation est gratuite, à l’atelier ou en visio.', 'en' => 'Yes, the first consultation is free, at the studio or by video call.']],
                ['q' => ['fr' => 'Pourquoi les prix ne sont-ils pas affichés ?', 'en' => 'Why are prices not displayed?'], 'a' => ['fr' => 'Chaque pièce est unique : le prix dépend du modèle, des tissus et des finitions choisis. Un devis vous est remis après la consultation.', 'en' => 'Every piece is unique: the price depends on the design, fabrics and finishes. You receive a quote after the consultation.']],
            ],

            'seo' => [],
            'search.suggestions' => [
                'fr' => 'Robe de mariée, Soirée, Cocktail, Nouveautés',
                'en' => 'Wedding dress, Evening, Cocktail, New arrivals',
            ],
            'whatsapp.order_message' => [
                'fr' => 'Bonjour Ange Glory, je viens de passer la commande :reference pour le modèle « :model ». J’aimerais en discuter avec vous.',
                'en' => 'Hello Ange Glory, I just placed order :reference for the “:model” design. I would like to discuss it with you.',
            ],
            'whatsapp.general_message' => [
                'fr' => 'Bonjour Ange Glory, je vous contacte depuis votre site.',
                'en' => 'Hello Ange Glory, I am contacting you from your website.',
            ],
        ];
    }
}
