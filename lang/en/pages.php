<?php

return [
    'account' => [
        'pending_description' => 'Thanks for joining! An organizer needs to meet you once before you can use the member portal.',
        'email_confirmed' => 'Your email address is confirmed.',
        'email_unconfirmed' => 'Please confirm your email address: we sent you a link when you joined.',
        'portal_after_verification' => 'Once you’re verified, you’ll get a welcome email and the member portal will open.',
        'meetup_when' => 'Next meetup: every :day, :time',
        'map' => 'Open the map',
        'bring_id' => 'Bring a government-issued photo ID (driver’s licence, passport…). It’s a visual check only: no copy is taken or kept.',
        'after_verification' => 'Once you’re verified, you’ll get a welcome email and can',
        'questions' => 'Questions?',
        'contact' => 'Contact an organizer',
        'unavailable_description' => 'This account can’t sign in right now.',
        'unavailable_help' => 'If you think this is a mistake, or want to know more,',
    ],

    'contact_form' => [
        'title' => 'Get in touch',
        'description' => 'Have a question or want to learn more? Send us a message.',
        'fields' => [
            'name' => 'Name',
            'email' => 'Email address',
            'subject' => 'Subject',
            'message' => 'Message',
        ],
        'submit' => 'Send message',
        'success' => 'Your message has been sent successfully. Thank you for contacting us!',
    ],

    'forgot_password' => [
        'description' => 'Enter the email you registered with and we’ll send you a link to choose a new password.',
        'submit' => 'Email me a reset link',
        'back' => 'Back to sign in',
    ],

    'verify_email' => [
        'description' => 'We sent a link to your email. Click it to confirm your address.',
        'resend' => 'Send the link again',
        'sent' => 'A new verification link has been emailed to you.',
        'confirmed' => 'Your email address is confirmed. Thank you!',
    ],

    'confirm_password' => [
        'description' => 'This is a sensitive action. Please enter your password to continue.',
        'submit' => 'Confirm',
    ],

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
        'step_failed' => 'Something went wrong while checking this step. Please try again in a moment.',
        'have_account' => 'Already a member? Sign in',
        'fields' => [
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',
            'contribution_idea' => 'How do you imagine contributing to Civic Tech Moncton?',
            'commits_extra_time' => 'I’m happy to share ideas, collaborate on community projects and volunteer time outside the Tuesday meetups.',
            'attends_meetups' => 'I plan to attend Tuesday meetups in person or virtually.',
            'preferred_times' => 'Preferred days and times for volunteering',
            'availability_hours_per_week' => 'Availability per week',
            'commitment_duration' => 'Duration of commitment',
            'education_background' => 'Educational background',
            'professional_experience' => 'Professional experience',
            'skills' => 'Relevant skills (top three)',
            'previous_volunteer_experience' => 'Previous volunteer experience',
            'mission_interest' => 'Which areas of our mission excite you most, and why?',
            'impact_teams' => 'With your current expertise, where could you make the most impact?',
            'impact_team_other' => 'Tell us more',
        ],
        'help' => [
            'name' => 'As shown on your photo ID; an organizer checks it at a meetup.',
            'address' => 'Only organizers can see this.',
            'hours_per_week' => 'hours / week',
            'skills' => 'Pick 1 to :max skills. You can add more later in your profile.',
            'skills_placeholder' => 'Search skills',
            'skills_empty' => 'No skill matches.',
        ],
        'durations' => [
            'short_term' => 'Short-term (under 3 months)',
            'long_term' => 'Long-term (3 months or more)',
            'not_sure' => 'Not sure yet',
        ],
        'teams' => [
            'it' => 'IT Team',
            'marketing' => 'Marketing Team',
            'governance' => 'Governance Team',
            'pmo' => 'Project Management Team (PMO)',
            'other' => 'Other',
        ],
        'agreements_legend' => 'Please read and accept each document',
        'agreement' => 'I have read and accept the :document',
        'agreements' => [
            'intellectual_property' => 'Intellectual Property agreement',
            'code_of_conduct' => 'Code of Conduct',
            'privacy' => 'Privacy Statement',
            'nda' => 'Non-Disclosure Agreement',
            'membership_terms' => 'Membership Terms',
        ],
        'read_document' => 'Read it',
        'new_tab' => '(opens in a new tab)',
        'complete' => [
            'description' => 'We sent you a confirmation email. Here’s what happens next.',
            'step_meetup' => 'Come to the next meetup and bring a government-issued photo ID. It’s a visual check only: no copy is taken or kept.',
            'step_verify' => 'An organizer verifies you in person.',
            'step_welcome' => 'You get a welcome email with your Slack invite and can sign in.',
            'events' => 'See upcoming events',
        ],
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
