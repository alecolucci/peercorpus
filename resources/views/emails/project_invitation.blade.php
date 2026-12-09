<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $targetLocale ?? app()->getLocale()) }}">
<body>
    <h2>{{ __('emails.invitation.heading', [], $targetLocale ?? app()->getLocale()) }}</h2>
    <p>{!! __('emails.invitation.body', ['project' => e($project->title), 'role' => e($roleLabel)], $targetLocale ?? app()->getLocale()) !!}</p>
    <p>{{ __('emails.invitation.instructions', [], $targetLocale ?? app()->getLocale()) }}</p>
    <a href="{{ route('register') }}" style="display:inline-block; padding:10px 20px; background-color:#4F46E5; color:#fff; text-decoration:none; border-radius:5px;">
        {{ __('emails.invitation.cta', [], $targetLocale ?? app()->getLocale()) }}
    </a>
</body>
</html>