<?php

class ControllerAPropos extends Controller
{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    // Affiche la page À propos
    public function afficher(): void
    {
        $equipe = [
            ['nom' => 'Maxime Hild',      'role' => 'Scrum Master',  'qualites' => ['Perspicace', 'Résilient', 'Entreprenant']],
            ['nom' => 'Clément Baroan',   'role' => 'Product Owner', 'qualites' => ['Réaliste', 'Déterminé', 'Sérieux']],
            ['nom' => 'Kyllian Chapuzet', 'role' => 'Développeur',   'qualites' => ['Leadership', 'Méthodique', 'Flexible']],
            ['nom' => 'Etor Cesat',       'role' => 'Développeur',   'qualites' => ['Esprit d\'équipe', 'Jovial', 'Rigoureux']],
            ['nom' => 'Johan Dumas',      'role' => 'Développeur',   'qualites' => ['À l\'écoute', 'Disponible', 'Collaboratif']],
            ['nom' => 'Cyprien Guillot',  'role' => 'Développeur',   'qualites' => ['Franc', 'Studieux', 'Créatif']]
        ];

        $fonctionnalites = [
            [
                'titre' => 'Mise en relation intelligente',
                'texte' => 'Grâce aux données saisies à l\'inscription, notre algorithme propose aux entreprises uniquement les profils susceptibles de les intéresser, et inversement aux étudiants en recherche d\'alternance ou de stage.'
            ],
            [
                'titre' => 'Carte interactive des logements',
                'texte' => 'Pour chaque offre, une carte affiche les logements disponibles à proximité grâce à une API. L\'objectif : supprimer la peur géographique qui pousse de nombreux étudiants à refuser une offre.'
            ],
            [
                'titre' => 'Aides financières',
                'texte' => 'Simulation de bourses, aides au logement, aides à la mobilité : depuis une offre ou son profil, chaque candidat sait à quelles aides il est éligible.'
            ],
            [
                'titre' => 'Soirées étudiantes',
                'texte' => 'Une API dédiée aux soirées étudiantes aide les nouveaux arrivants à s\'intégrer dans leur ville et à lutter contre l\'isolement social.'
            ],
            [
                'titre' => 'Messagerie en direct',
                'texte' => 'Comme sur un réseau social professionnel, étudiants et recruteurs s\'échangent des offres, des CV et discutent en direct.'
            ]
        ];

        // On prépare l'affichage de chaque membre : initiales et couleur du badge
        foreach ($equipe as $i => $membre) {
            $mots = explode(' ', trim($membre['nom']));//coupe la chaîne à chaque espace et renvoie un tableau.
            $equipe[$i]['initiales'] = mb_strtoupper(mb_substr($mots[0], 0, 1) . mb_substr(end($mots), 0, 1)); //prend 1 caractère à partir de la position 0, donc la première lettre

            if ($membre['role'] == 'Scrum Master') {
                $equipe[$i]['couleur'] = 'text-bg-warning';
            } elseif ($membre['role'] == 'Product Owner') {
                $equipe[$i]['couleur'] = 'text-bg-success';
            } else {
                $equipe[$i]['couleur'] = 'text-bg-primary';
            }
        }

        $template = $this->getTwig()->load('aPropos.html.twig');
        echo $template->render([
            'fonctionnalites' => $fonctionnalites,
            'equipe' => $equipe
        ]);
    }
}