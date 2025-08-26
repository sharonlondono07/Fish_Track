<x-guest-layout>
    <div class="text-center mb-4">
        <div class="mb-3">
            <i class="fas fa-key text-primary" style="font-size: 2rem;"></i>
        </div>
        <h4 class="text-primary mb-2">¿Olvidaste tu contraseña?</h4>
        <p class="text-muted">
            No te preocupes. Solo ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="success-message">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2"></i>Correo Electrónico
            </label>
            <input id="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus
                   placeholder="Ingresa tu correo electrónico" />
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-footer">
            <a class="btn-link" href="{{ route('login') }}">
                <i class="fas fa-arrow-left me-1"></i>Volver al login
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-2"></i>Enviar Enlace
            </button>
        </div>
    </form>

    <div class="text-center mt-4">
        <p class="text-muted mb-0">
            ¿Recordaste tu contraseña? 
            <a href="{{ route('login') }}" class="btn-link">
                Inicia sesión aquí
            </a>
        </p>
    </div>
</x-guest-layout>
