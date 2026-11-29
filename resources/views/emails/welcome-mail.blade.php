<x-mail::message>
# {{ $user->name }}, Your life just became better.

I want to congratulate you for choosing to sign up for this application ceated by the very smart and capable Soobi, employing soobi will definitely be the right choice.

<x-mail::button :url="''">
Elevate Your Life
</x-mail::button>

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
