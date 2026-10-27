<?php

return [
    'greeting' => 'Hello!',
    'whoops' => 'Whoops!',
    'salutation' => 'See you soon,',
    'trouble_clicking' => 'If the ":actionText" button doesn’t work, copy and paste this link into your browser:',

    'footer' => [
        'meetup' => 'We meet every :day at :time, :location.',
        'contact' => 'Questions?',
        'days' => [
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
            'sunday' => 'Sunday',
        ],
        'rights' => 'All rights reserved.',
    ],

    'reset_password' => [
        'subject' => 'Reset your Civic Tech Moncton password',
        'intro' => 'We received a request to reset the password of your account.',
        'action' => 'Choose a new password',
        'expires' => 'This link expires in :count minutes.',
        'ignore' => 'If you didn’t ask for this, you can ignore this email: your password stays the same.',
    ],

    'verify_email' => [
        'subject' => 'Confirm your email address',
        'intro' => 'Please confirm that this is your email address.',
        'action' => 'Confirm my email',
        'ignore' => 'If you didn’t create an account with Civic Tech Moncton, you can ignore this email.',
    ],

    'registration_received' => [
        'subject' => 'We received your request to join Civic Tech Moncton',
        'greeting' => 'Thanks, :name!',
        'intro' => 'Your request to join Civic Tech Moncton is in.',
        'meetup' => 'Come to our next meetup: :day at :time, :location.',
        'confirm_email' => 'We also sent you a separate email: please click its link to confirm your address.',
        'id' => 'Please bring a government-issued photo ID. An organizer checks it in person; no copy is taken or kept.',
        'next' => 'Once you’re verified, you’ll get a welcome email with your Slack invite and can sign in.',
    ],

    'new_registration' => [
        'subject' => ':name wants to join Civic Tech Moncton',
        'intro' => ':name registered and is waiting to be verified at a meetup.',
        'action' => 'Open the verification queue',
    ],

    'member_approved' => [
        'subject' => 'Welcome to Civic Tech Moncton!',
        'greeting' => 'Welcome, :name!',
        'intro' => 'You’re verified: your account is active and you can sign in to the member portal.',
        'sign_in' => 'Sign in',
        'slack' => 'Join our Slack, where the community talks between meetups: :url',
        'first_steps' => 'A few first steps:',
        'step_profile' => '• Complete your profile and add your skills, so project leads can find you.',
        'step_projects' => '• Explore the projects and pick one that excites you.',
        'step_meetup' => '• Check in with the QR code at the next meetup to log your volunteer hours.',
    ],

    'member_rejected' => [
        'subject' => 'About your Civic Tech Moncton registration',
        'greeting' => 'Hello :name,',
        'intro' => 'Thank you for your interest in Civic Tech Moncton. After review, we can’t activate your registration.',
        'reason' => 'Reason: :reason',
        'contact_email' => 'If you have questions or think this is a mistake, write to us at :email.',
        'contact_page' => 'If you have questions or think this is a mistake, contact an organizer.',
        'contact_action' => 'Contact us',
    ],
];
