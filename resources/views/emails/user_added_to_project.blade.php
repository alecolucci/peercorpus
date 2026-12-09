<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $targetLocale ?? app()->getLocale()) }}">
<body>
    <h2>{{ __('emails.added_to_project.heading', [], $targetLocale ?? app()->getLocale()) }}</h2>
    <p>{!! __('emails.added_to_project.body', ['project' => e($project->title), 'role' => e($roleLabel)], $targetLocale ?? app()->getLocale()) !!}</p>
    <p>{{ __('emails.added_to_project.instructions', [], $targetLocale ?? app()->getLocale()) }}</p>
    <br>
    <a href="{{ route('dashboard') }}" style="display:inline-block; padding:10px 20px; background-color:#4F46E5; color:#fff; text-decoration:none; border-radius:5px; font-weight: bold;">
        {{ __('emails.added_to_project.cta', [], $targetLocale ?? app()->getLocale()) }}
    </a>
</body>
</html>