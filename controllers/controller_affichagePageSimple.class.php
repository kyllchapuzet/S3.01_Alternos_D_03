<?php
/**
 * @brief Contrôleur des pages d'information affichées sans traitement complexe.
 *
 * Gère notamment les pages « À propos » et « Aides financières » à l'aide
 * des templates Twig correspondants.
 */
class ControllerAffichagePageSimple extends Controller
{
    /**
     * @brief Initialise le contrôleur avec le chargeur et l'environnement Twig.
     *
     * @param \Twig\Loader\FilesystemLoader $loader Chargeur des templates Twig.
     * @param \Twig\Environment $twig Environnement Twig utilisé pour le rendu.
     */
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }



    public function afficherAccueil(): void
    {
        echo $this->getTwig()->render('index.html.twig');
    }


    /**
     * @brief Affiche la page « À propos ».
     *
     * Prépare les informations sur l'équipe et les fonctionnalités du site,
     * puis les transmet au template aPropos.html.twig.
     *
     * @return void
     */
    public function afficherAPropos(): void
    {
        // Informations sur l'équipe et leurs rôles
        $equipe = [
            ['nom' => 'Maxime Hild',      'role' => 'Scrum Master',        'qualites' => ['Perspicace', 'Résilient', 'Entreprenant']],
            ['nom' => 'Clément Baroan',   'role' => 'Product Owner',       'qualites' => ['Réaliste', 'Déterminé', 'Sérieux']],
            ['nom' => 'Kyllian Chapuzet', 'role' => 'Développeur',         'qualites' => ['Leadership', 'Méthodique', 'Flexible']],
            ['nom' => 'Etor Cesat',       'role' => 'Développeur',         'qualites' => ['Esprit d\'équipe', 'Jovial', 'Rigoureux']],
            ['nom' => 'Johan Dumas',      'role' => 'Développeur',         'qualites' => ['À l\'écoute', 'Disponible', 'Collaboratif']],
            ['nom' => 'Cyprien Guillot',  'role' => 'Développeur',         'qualites' => ['Franc', 'Studieux', 'Créatif']],
        ];

        // Informations sur les fonctionnalités du site
        $fonctionnalites = [
            [
                'titre' => 'Mise en relation intelligente',
                'texte' => 'Grâce aux données saisies à l\'inscription, notre algorithme propose aux entreprises uniquement les profils susceptibles de les intéresser, et inversement aux étudiants en recherche d\'alternance ou de stage.',
            ],
            [
                'titre' => 'Carte interactive des logements',
                'texte' => 'Pour chaque offre, une carte affiche les logements disponibles à proximité grâce à une API. L\'objectif : supprimer la peur géographique qui pousse de nombreux étudiants à refuser une offre.',
            ],
            [
                'titre' => 'Aides financières',
                'texte' => 'Simulation de bourses, aides au logement, aides à la mobilité : depuis une offre ou son profil, chaque candidat sait à quelles aides il est éligible.',
            ],
            [
                'titre' => 'Soirées étudiantes',
                'texte' => 'Une API dédiée aux soirées étudiantes aide les nouveaux arrivants à s\'intégrer dans leur ville et à lutter contre l\'isolement social.',
            ],
            [
                'titre' => 'Messagerie en direct',
                'texte' => 'Comme sur un réseau social professionnel, étudiants et recruteurs s\'échangent des offres, des CV et discutent en direct.',
            ],
        ];

        // Rendu du template avec les données préparées
        echo $this->getTwig()->render('aPropos.html.twig', [
            'equipe'          => $equipe,
            'fonctionnalites' => $fonctionnalites,
        ]);
    }

    /**
     * @brief Affiche la page consacrée aux aides financières.
     *
     * Charge puis affiche le template aidesFinancieres.html.twig.
     *
     * @return void
     */
    public function afficherAidesFinancieres(): void
    {
        // Chargement du template aidesFinancieres.html.twig
        $template = $this->getTwig()->load('aidesFinancieres.html.twig');
        echo $template->render();
    }
}