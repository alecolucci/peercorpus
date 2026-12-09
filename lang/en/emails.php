<?php

return [
    'roles' => [
        'admin' => 'Administrator',
        'collaborator' => 'Collaborator',
    ],

    'invitation' => [
        'subject' => 'Invitation to join the Review: :project',
        'heading' => 'You have been invited to the PeerCorpus team!',
        'body' => 'You have been invited to join the systematic review project <strong>:project</strong> with the role of <strong>:role</strong>.',
        'instructions' => 'To accept and access the workspace, create your free account by clicking the link below (make sure to use this same email address when registering):',
        'cta' => 'Create my account',
    ],

    'added_to_project' => [
        'subject' => 'You have been added to the Review: :project',
        'heading' => 'Welcome to the review team!',
        'body' => 'You have just been added to the systematic review project <strong>:project</strong> with the role of <strong>:role</strong>.',
        'instructions' => 'The project is already linked to your account and available in your dashboard. Access the platform now to start collaborating:',
        'cta' => 'Go to my Dashboard',
    ],
];