<?php

return [
    'account' => [
        'pending_description' => 'Merci de vous être inscrit! Un organisateur doit vous rencontrer une fois avant que vous puissiez utiliser le portail des membres.',
        'email_confirmed' => 'Votre adresse courriel est confirmée.',
        'email_unconfirmed' => 'Veuillez confirmer votre adresse courriel : nous vous avons envoyé un lien lors de votre inscription.',
        'portal_after_verification' => 'Une fois vérifié, vous recevrez un courriel de bienvenue et le portail des membres s’ouvrira.',
        'meetup_when' => 'Prochaine rencontre : chaque :day, :time',
        'map' => 'Ouvrir la carte',
        'bring_id' => 'Apportez une pièce d’identité avec photo émise par le gouvernement (permis de conduire, passeport…). C’est une vérification visuelle seulement : aucune copie n’est prise ni conservée.',
        'after_verification' => 'Une fois vérifié, vous recevrez un courriel de bienvenue et pourrez',
        'questions' => 'Des questions?',
        'contact' => 'Contacter un organisateur',
        'unavailable_description' => 'Ce compte ne peut pas se connecter pour le moment.',
        'unavailable_help' => 'Si vous pensez qu’il s’agit d’une erreur, ou pour en savoir plus,',
    ],

    'contact_form' => [
        'title' => 'Nous joindre',
        'description' => 'Vous avez une question ou souhaitez en savoir plus? Envoyez-nous un message.',
        'fields' => [
            'name' => 'Nom',
            'email' => 'Adresse courriel',
            'subject' => 'Sujet',
            'message' => 'Message',
        ],
        'submit' => 'Envoyer le message',
        'success' => 'Votre message a été envoyé avec succès. Merci de nous avoir contactés!',
    ],

    'forgot_password' => [
        'description' => 'Entrez le courriel utilisé à l’inscription et nous vous enverrons un lien pour choisir un nouveau mot de passe.',
        'submit' => 'M’envoyer un lien',
        'back' => 'Retour à la connexion',
    ],

    'verify_email' => [
        'description' => 'Nous vous avons envoyé un lien par courriel. Cliquez dessus pour confirmer votre adresse.',
        'resend' => 'Renvoyer le lien',
        'sent' => 'Un nouveau lien de vérification vous a été envoyé.',
        'confirmed' => 'Votre adresse courriel est confirmée. Merci!',
    ],

    'confirm_password' => [
        'description' => 'Cette action est sensible. Entrez votre mot de passe pour continuer.',
        'submit' => 'Confirmer',
    ],

    'register' => [
        'progress' => 'Étape :step sur :total',
        'steps' => [
            'account' => 'Renseignements personnels',
            'motivation' => 'Motivation et disponibilité',
            'skills' => 'Compétences et expérience',
            'interests' => 'Intérêts et préférences',
            'agreements' => 'Ententes',
        ],
        'back' => 'Retour',
        'continue' => 'Continuer',
        'submit' => 'Envoyer la demande',
        'step_failed' => 'Une erreur est survenue pendant la vérification de cette étape. Réessayez dans un instant.',
        'have_account' => 'Déjà membre? Connectez-vous',
        'fields' => [
            'first_name' => 'Prénom',
            'last_name' => 'Nom',
            'email' => 'Courriel',
            'phone' => 'Téléphone',
            'address' => 'Adresse',
            'contribution_idea' => 'Comment imaginez-vous contribuer à Civic Tech Moncton?',
            'commits_extra_time' => 'Je suis prêt à partager des idées, collaborer à des projets communautaires et donner de mon temps en dehors des rencontres du mardi.',
            'attends_meetups' => 'Je prévois assister aux rencontres du mardi en personne ou en ligne.',
            'preferred_times' => 'Jours et heures préférés pour faire du bénévolat',
            'availability_hours_per_week' => 'Disponibilité par semaine',
            'commitment_duration' => 'Durée de l’engagement',
            'education_background' => 'Formation',
            'professional_experience' => 'Expérience professionnelle',
            'skills' => 'Compétences principales (trois au maximum)',
            'previous_volunteer_experience' => 'Expérience bénévole antérieure',
            'mission_interest' => 'Quels volets de notre mission vous inspirent le plus, et pourquoi?',
            'impact_teams' => 'Avec votre expertise actuelle, où pourriez-vous avoir le plus d’impact?',
            'impact_team_other' => 'Précisez',
        ],
        'help' => [
            'name' => 'Tel qu’indiqué sur votre pièce d’identité avec photo; un organisateur la vérifie lors d’une rencontre.',
            'address' => 'Seuls les organisateurs peuvent voir ceci.',
            'hours_per_week' => 'heures / semaine',
            'skills' => 'Choisissez de 1 à :max compétences. Vous pourrez en ajouter d’autres dans votre profil.',
            'skills_placeholder' => 'Rechercher une compétence',
            'skills_empty' => 'Aucune compétence ne correspond.',
        ],
        'durations' => [
            'short_term' => 'Court terme (moins de 3 mois)',
            'long_term' => 'Long terme (3 mois ou plus)',
            'not_sure' => 'Pas encore sûr',
        ],
        'teams' => [
            'it' => 'Équipe TI',
            'marketing' => 'Équipe marketing',
            'governance' => 'Équipe gouvernance',
            'pmo' => 'Équipe de gestion de projet (PMO)',
            'other' => 'Autre',
        ],
        'agreements_legend' => 'Veuillez lire et accepter chaque document',
        'agreement' => 'J’ai lu et j’accepte :document',
        'agreements' => [
            'intellectual_property' => 'l’entente sur la propriété intellectuelle',
            'code_of_conduct' => 'le code de conduite',
            'privacy' => 'la déclaration de confidentialité',
            'nda' => 'l’entente de confidentialité',
            'membership_terms' => 'les conditions d’adhésion',
        ],
        'read_document' => 'Le lire',
        'new_tab' => '(s’ouvre dans un nouvel onglet)',
        'complete' => [
            'description' => 'Nous vous avons envoyé un courriel de confirmation. Voici la suite.',
            'step_meetup' => 'Venez à la prochaine rencontre avec une pièce d’identité avec photo émise par le gouvernement. C’est une vérification visuelle seulement : aucune copie n’est prise ni conservée.',
            'step_verify' => 'Un organisateur vous vérifie en personne.',
            'step_welcome' => 'Vous recevez un courriel de bienvenue avec votre invitation Slack et pouvez vous connecter.',
            'events' => 'Voir les événements à venir',
        ],
    ],

    'login' => [
        'description' => 'Bon retour. Connectez-vous avec le courriel utilisé à l’inscription.',
        'email' => 'Courriel',
        'password' => 'Mot de passe',
        'remember' => 'Se souvenir de cet appareil',
        'new_here' => 'Nouveau dans la communauté?',
    ],

    'reset_password' => [
        'description' => 'Choisissez un nouveau mot de passe pour votre compte.',
        'submit' => 'Enregistrer le nouveau mot de passe',
    ],

    'password' => [
        'new' => 'Mot de passe',
        'confirm' => 'Confirmez le mot de passe',
        'show' => 'Afficher le mot de passe',
        'hide' => 'Masquer le mot de passe',
        'strength' => 'Force du mot de passe',
        'strengths' => [
            'weak' => 'Faible',
            'fair' => 'Moyen',
            'strong' => 'Fort',
        ],
        'checks' => [
            'length' => 'Au moins 8 caractères',
            'uppercase' => 'Une lettre majuscule',
            'lowercase' => 'Une lettre minuscule',
            'number' => 'Un chiffre',
        ],
        'met' => '(fait)',
        'not_met' => '(manquant)',
        'matches' => 'Les mots de passe correspondent.',
        'mismatch' => 'Les mots de passe ne correspondent pas encore.',
    ],

    'auth' => [
        'register' => 'Rejoindre Civic Tech Moncton',
        'login' => 'Se connecter',
        'forgot_password' => 'Mot de passe oublié?',
        'reset_password' => 'Choisir un nouveau mot de passe',
        'verify_email' => 'Vérifiez votre courriel',
        'pending' => 'Votre compte est en attente de vérification',
        'register_complete' => 'Merci, votre demande est envoyée!',
        'confirm_password' => 'Confirmez votre mot de passe',
        'unavailable' => 'Ce compte ne peut pas se connecter',
    ],

    'member' => [
        'check_in' => 'Pointage',
    ],

    'home_sections' => [
        'hero' => 'Bannière principale',
        'volunteer_cta' => 'Appel au bénévolat',
        'how_we_operate' => 'Notre fonctionnement',
        'what_drives_us' => 'Ce qui nous motive',
        'impact' => 'Compteur d’impact',
        'featured_projects' => 'Projets en vedette',
        'upcoming_events' => 'Événements à venir',
        'final_cta' => 'Appel final',
    ],
];
