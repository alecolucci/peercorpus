<?php

return [
    'importer' => [
        'errors' => [
            'no_articles_found' => 'No articles found in the file.',
        ],
    ],
    'messages' => [
        'created' => 'Project created successfully!',
        'updated' => 'Project updated!',
        'deleted' => 'Project deleted.',
    ],
    'errors' => [
        'access_denied' => 'You do not have access to this project.',
        'edit_denied' => 'You do not have permission to edit this project\'s details.',
        'delete_denied' => 'Only the owner can delete the project.',
    ],
    'team' => [
        'errors' => [
            'not_member' => 'You are not part of this project.',
            'already_member' => 'This user is already part of the project.',
            'already_invited' => 'An invitation has already been sent to this email.',
            'cannot_modify_owner' => 'You cannot change the owner\'s permissions.',
            'cannot_remove_owner' => 'The owner cannot be removed from the project.',
        ],
        'messages' => [
            'member_added' => 'Member added and notified successfully!',
            'invitation_sent' => 'Invitation sent by email!',
            'invitation_cancelled' => 'Invitation cancelled.',
            'role_updated' => 'Permissions updated!',
            'member_removed' => 'Member removed from the team.',
        ],
    ],
    'screening' => [
        'errors' => [
            'access_denied' => 'You do not have permission to access the screening for this project.',
            'admin_only_resolution' => 'Only administrators can resolve conflicts.',
        ],
    ],
];