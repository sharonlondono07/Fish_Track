<x-guest-layout>
    <div class="text-center mb-4">
        <div class="mb-3">
            <i class="fas fa-envelope-open text-primary" style="font-size: 2rem;"></i>
        </div>
        <h4 class="text-primary mb-2">Verifica tu Correo Electrónico</h4>
        <p class="text-muted">
            ¡Gracias por registrarte! Antes de comenzar, necesitamos que verifiques tu dirección de correo electrónico haciendo clic en el enlace que acabamos de enviarte. Si no recibiste el correo, con gusto te enviaremos otro.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="success-message">
            <i class="fas fa-check-circle me-2"></i>
            Se ha enviado un nuevo enlace de verificación a la dirección de correo electrónico que proporcionaste durante el registro.
        </div>
    @endif

    <div class="form-footer">
        <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-2"></i>Reenviar Correo de Verificación
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn-link">
                <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
            </button>
        </form>
    </div>

    <div class="text-center mt-4">
        <p class="text-muted mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Revisa tu carpeta de spam si no encuentras el correo en tu bandeja de entrada
        </p>
    </div>
</x-guest-layout>
