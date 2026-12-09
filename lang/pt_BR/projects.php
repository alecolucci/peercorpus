<?php

return [
    'importer' => [
        'errors' => [
            'no_articles_found' => 'Nenhum artigo encontrado no arquivo.',
        ],
    ],
    'messages' => [
        'created' => 'Projeto criado com sucesso!',
        'updated' => 'Projeto atualizado!',
        'deleted' => 'Projeto excluído.',
    ],
    'errors' => [
        'access_denied' => 'Você não tem acesso a este projeto.',
        'edit_denied' => 'Você não tem permissão para editar os dados deste projeto.',
        'delete_denied' => 'Apenas o proprietário pode excluir o projeto.',
    ],
    'team' => [
        'errors' => [
            'not_member' => 'Você não faz parte deste projeto.',
            'already_member' => 'Este usuário já faz parte do projeto.',
            'already_invited' => 'Um convite já foi enviado para este e-mail.',
            'cannot_modify_owner' => 'Não é possível alterar as permissões do proprietário.',
            'cannot_remove_owner' => 'O proprietário não pode ser removido do projeto.',
        ],
        'messages' => [
            'member_added' => 'Membro adicionado e notificado com sucesso!',
            'invitation_sent' => 'Convite enviado por e-mail!',
            'invitation_cancelled' => 'Convite cancelado.',
            'role_updated' => 'Permissões atualizadas!',
            'member_removed' => 'Membro removido da equipe.',
        ],
    ],
    'screening' => [
        'errors' => [
            'access_denied' => 'Você não tem permissão para acessar a triagem deste projeto.',
            'admin_only_resolution' => 'Apenas administradores podem resolver conflitos.',
        ],
    ],
];