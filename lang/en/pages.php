<?php

return [
    'register' => [
        'progress' => 'Step :step of :total',
        'steps' => [
            'account' => 'Personal information',
            'motivation' => 'Motivation and availability',
            'skills' => 'Skills and experience',
            'interests' => 'Interests and preferences',
            'agreements' => 'Agreements',
        ],
        'back' => 'Back',
        'continue' => 'Continue',
        'submit' => 'Submit request',
        'have_account' => 'Already a member? Sign in',
    ],

    'login' => [
        'description' => 'Welcome back. Sign in with the email you registered with.',
        'email' => 'Email',
        'password' => 'Password',
        'remember' => 'Remember this device',
        'new_here' => 'New to the community?',
    ],

    'reset_password' => [
        'description' => 'Choose a new password for your account.',
        'submit' => 'Save the new password',
    ],

    'password' => [
        'new' => 'Password',
        'confirm' => 'Confirm the password',
        'show' => 'Show password',
        'hide' => 'Hide password',
        'strength' => 'Password strength',
        'strengths' => [
            'weak' => 'Weak',
            'fair' => 'Fair',
            'strong' => 'Strong',
        ],
        'checks' => [
            'length' => 'At least 8 characters',
            'uppercase' => 'An uppercase letter',
            'lowercase' => 'A lowercase letter',
            'number' => 'A number',
        ],
        'met' => '(done)',
        'not_met' => '(missing)',
        'matches' => 'The passwords match.',
        'mismatch' => 'The passwords don’t match yet.',
    ],

    'auth' => [
        'register' => 'Join Civic Tech Moncton',
        'login' => 'Sign in',
        'forgot_password' => 'Forgot your password?',
        'reset_password' => 'Choose a new password',
        'verify_email' => 'Verify your email',
        'pending' => 'Your account is pending verification',
        'register_complete' => 'Thanks, your request is in!',
        'confirm_password' => 'Confirm your password',
        'unavailable' => 'This account can’t sign in',
    ],

    'member' => [
        'check_in' => 'Check in',
    ],

    'home_sections' => [
        'hero' => 'Hero',
        'volunteer_cta' => 'Volunteer call to action',
        'how_we_operate' => 'How we operate',
        'what_drives_us' => 'What drives us',
        'impact' => 'Impact counter',
        'featured_projects' => 'Featured projects',
        'upcoming_events' => 'Upcoming events',
        'final_cta' => 'Final call to action',
    ],
];
