@component('mail::message')
{{ __('¡Has sido invitado a unirte a la empresa :team!', ['team' => $invitation->team->name]) }}

@if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::registration()))
{{ __('Si no tienes una cuenta, puedes crear una haciendo clic en el botón de abajo. Después de crear tu cuenta, puedes hacer clic en el botón de aceptar invitación en este correo para unirte a la empresa:') }}

@component('mail::button', ['url' => route('register')])
{{ __('Crear Cuenta') }}
@endcomponent

{{ __('Si ya tienes una cuenta, puedes aceptar esta invitación haciendo clic en el botón de abajo:') }}

@else
{{ __('Puedes aceptar esta invitación haciendo clic en el botón de abajo:') }}
@endif


@component('mail::button', ['url' => $acceptUrl])
{{ __('Aceptar Invitación') }}
@endcomponent

{{ __('Si no esperabas recibir una invitación a esta empresa, puedes ignorar este correo.') }}
@endcomponent
