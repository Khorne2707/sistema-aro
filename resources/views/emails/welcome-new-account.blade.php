@component('mail::message')
Hola {{ $name }},

Tu cuenta en **Sistema ARO** ya está lista. Estos son tus datos de acceso:

**Usuario:** {{ $email }}
**Contraseña:** {{ $password }}

@component('mail::button', ['url' => $loginUrl])
Iniciar sesión
@endcomponent

Por seguridad, te recomendamos cambiar esta contraseña y activar la verificación en dos pasos (o una llave de acceso) desde tu Perfil en cuanto entres.

Te adjuntamos el manual de usuario con una guía completa de cómo usar el sistema.

Si no esperabas este correo, puedes ignorarlo.
@endcomponent
