<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\ProjectInvitation;
use App\Mail\ProjectInvitationMail;
use App\Mail\UserAddedToProjectMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ProjectTeamController extends Controller
{
    // Pega a permissão do usuário logado neste projeto
    private function getCurrentUserRole(Project $project)
    {
        $member = $project->team()->where('user_id', auth()->id())->first();
        return $member ? $member->pivot->role : null;
    }

    // Tela de listagem
    public function index(Project $project)
    {
        $role = $this->getCurrentUserRole($project);
        if (!$role) {
            abort(403, __('projects.team.errors.not_member'));
        }

        return Inertia::render('Projects/Team', [
            'project' => $project,
            'team' => $project->team()->get(['users.id', 'users.name', 'users.email']),
            'invitations' => $project->invitations,
            'currentUserRole' => $role,
        ]);
    }

    // Adicionar membro
    public function store(Request $request, Project $project)
    {
        $role = $this->getCurrentUserRole($project);
        if (!in_array($role, ['owner', 'admin'])) {
            abort(403);
        }

        $validated = $request->validate([
            'email' => 'required|email',
            'role' => ['required', Rule::in(['admin', 'collaborator'])],
        ]);

        $email = strtolower($validated['email']);
        $userToAdd = User::where('email', $email)->first();

        // CENÁRIO 1: O usuário JÁ EXISTE no sistema
        if ($userToAdd) {
            if ($project->team()->where('user_id', $userToAdd->id)->exists()) {
                return back()->withErrors([
                    'email' => __('projects.team.errors.already_member'),
                ]);
            }

            $project->team()->attach($userToAdd->id, ['role' => $validated['role']]);

            // Dispara o e-mail de notificação avisando o usuário no idioma dele
            Mail::to($email)->send(
                new UserAddedToProjectMail($project, $validated['role'], $userToAdd->locale)
            );

            return back()->with('success', __('projects.team.messages.member_added'));
        }

        // CENÁRIO 2: Usuário NÃO EXISTE (Convite)
        if ($project->invitations()->where('email', $email)->exists()) {
            return back()->withErrors([
                'email' => __('projects.team.errors.already_invited'),
            ]);
        }

        $project->invitations()->create([
            'email' => $email,
            'role' => $validated['role'],
        ]);

        // Dispara o E-mail no idioma atual da aplicação
        Mail::to($email)->send(
            new ProjectInvitationMail($project, $validated['role'], app()->getLocale())
        );

        return back()->with('success', __('projects.team.messages.invitation_sent'));
    }

    // Cancelar um convite pendente
    public function destroyInvitation(Project $project, ProjectInvitation $invitation)
    {
        $role = $this->getCurrentUserRole($project);
        if (!in_array($role, ['owner', 'admin'])) {
            abort(403);
        }

        $invitation->delete();

        return back()->with('success', __('projects.team.messages.invitation_cancelled'));
    }

    // Atualizar papel (role)
    public function update(Request $request, Project $project, User $user)
    {
        $currentUserRole = $this->getCurrentUserRole($project);
        if (!in_array($currentUserRole, ['owner', 'admin'])) {
            abort(403);
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'collaborator'])],
        ]);

        $targetUser = $project->team()->where('user_id', $user->id)->first();
        if (!$targetUser) {
            abort(404);
        }

        // Regra de Ouro: Ninguém pode alterar o proprietário (owner)
        if ($targetUser->pivot->role === 'owner') {
            return back()->withErrors([
                'role' => __('projects.team.errors.cannot_modify_owner'),
            ]);
        }

        $project->team()->updateExistingPivot($user->id, ['role' => $validated['role']]);

        return back()->with('success', __('projects.team.messages.role_updated'));
    }

    // Remover membro
    public function destroy(Project $project, User $user)
    {
        $currentUserRole = $this->getCurrentUserRole($project);
        if (!in_array($currentUserRole, ['owner', 'admin'])) {
            abort(403);
        }

        $targetUser = $project->team()->where('user_id', $user->id)->first();
        if (!$targetUser) {
            abort(404);
        }

        // Regra de Ouro: Ninguém exclui o proprietário
        if ($targetUser->pivot->role === 'owner') {
            abort(403, __('projects.team.errors.cannot_remove_owner'));
        }

        $project->team()->detach($user->id);

        return back()->with('success', __('projects.team.messages.member_removed'));
    }
}