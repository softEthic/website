<?php

return [
    'greeting' => 'Bonjour!',
    'whoops' => 'Oups!',
    'salutation' => 'À bientôt,',
    'trouble_clicking' => 'Si le bouton « :actionText » ne fonctionne pas, copiez ce lien dans votre navigateur :',

    'footer' => [
        'meetup' => 'Nous nous rencontrons chaque :day à :time, :location.',
        'contact' => 'Des questions?',
        'days' => [
            'monday' => 'lundi',
            'tuesday' => 'mardi',
            'wednesday' => 'mercredi',
            'thursday' => 'jeudi',
            'friday' => 'vendredi',
            'saturday' => 'samedi',
            'sunday' => 'dimanche',
        ],
        'rights' => 'Tous droits réservés.',
    ],

    'reset_password' => [
        'subject' => 'Réinitialisez votre mot de passe Civic Tech Moncton',
        'intro' => 'Nous avons reçu une demande de réinitialisation du mot de passe de votre compte.',
        'action' => 'Choisir un nouveau mot de passe',
        'expires' => 'Ce lien expire dans :count minutes.',
        'ignore' => 'Si vous n’avez rien demandé, ignorez ce courriel : votre mot de passe reste le même.',
    ],

    'verify_email' => [
        'subject' => 'Confirmez votre adresse courriel',
        'intro' => 'Veuillez confirmer qu’il s’agit bien de votre adresse courriel.',
        'action' => 'Confirmer mon courriel',
        'ignore' => 'Si vous n’avez pas créé de compte chez Civic Tech Moncton, ignorez ce courriel.',
    ],

    'registration_received' => [
        'subject' => 'Nous avons reçu votre demande d’adhésion à Civic Tech Moncton',
        'greeting' => 'Merci, :name!',
        'intro' => 'Votre demande d’adhésion à Civic Tech Moncton est bien reçue.',
        'meetup' => 'Venez à notre prochaine rencontre : :day à :time, :location.',
        'confirm_email' => 'Nous vous avons aussi envoyé un autre courriel : cliquez sur son lien pour confirmer votre adresse.',
        'id' => 'Apportez une pièce d’identité avec photo émise par le gouvernement. Un organisateur la vérifie sur place; aucune copie n’est prise ni conservée.',
        'next' => 'Une fois vérifié, vous recevrez un courriel de bienvenue avec votre invitation Slack et pourrez vous connecter.',
    ],

    'new_registration' => [
        'subject' => ':name veut se joindre à Civic Tech Moncton',
        'intro' => ':name s’est inscrit et attend d’être vérifié lors d’une rencontre.',
        'action' => 'Ouvrir la file de vérification',
    ],

    'member_approved' => [
        'subject' => 'Bienvenue à Civic Tech Moncton!',
        'greeting' => 'Bienvenue, :name!',
        'intro' => 'Vous êtes vérifié : votre compte est actif et vous pouvez vous connecter au portail des membres.',
        'sign_in' => 'Se connecter',
        'slack' => 'Joignez-vous à notre Slack, où la communauté échange entre les rencontres : :url',
        'first_steps' => 'Quelques premiers pas :',
        'step_profile' => '• Complétez votre profil et ajoutez vos compétences pour que les responsables de projet vous trouvent.',
        'step_projects' => '• Explorez les projets et choisissez celui qui vous inspire.',
        'step_meetup' => '• Enregistrez votre présence avec le code QR à la prochaine rencontre pour compter vos heures de bénévolat.',
    ],

    'member_rejected' => [
        'subject' => 'Au sujet de votre inscription à Civic Tech Moncton',
        'greeting' => 'Bonjour :name,',
        'intro' => 'Merci de votre intérêt pour Civic Tech Moncton. Après examen, nous ne pouvons pas activer votre inscription.',
        'reason' => 'Raison : :reason',
        'contact_email' => 'Pour toute question, ou si vous pensez qu’il s’agit d’une erreur, écrivez-nous à :email.',
        'contact_page' => 'Pour toute question, ou si vous pensez qu’il s’agit d’une erreur, contactez un organisateur.',
        'contact_action' => 'Nous contacter',
    ],
];
