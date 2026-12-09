<?php

return [
    'roles' => [
        'admin' => 'Administrador',
        'collaborator' => 'Colaborador',
    ],

    'invitation' => [
        'subject' => 'Convite para participar da Revisão: :project',
        'heading' => 'Você foi convidado para a equipe do PeerCorpus!',
        'body' => 'Você foi convidado para participar do projeto de revisão sistemática <strong>:project</strong> com o perfil de <strong>:role</strong>.',
        'instructions' => 'Para aceitar e acessar o painel, crie sua conta gratuitamente clicando no link abaixo (certifique-se de usar este mesmo endereço de e-mail no cadastro):',
        'cta' => 'Criar minha conta',
    ],

    'added_to_project' => [
        'subject' => 'Você foi adicionado à Revisão: :project',
        'heading' => 'Bem-vindo à equipe da revisão!',
        'body' => 'Você acaba de ser adicionado ao projeto de revisão sistemática <strong>:project</strong> com o perfil de <strong>:role</strong>.',
        'instructions' => 'O projeto já está vinculado à sua conta e disponível no seu painel. Acesse a plataforma agora mesmo para começar a colaborar:',
        'cta' => 'Acessar meu Dashboard',
    ],
];