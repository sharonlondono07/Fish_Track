<x-guest-layout>
    <div class="text-center mb-4">
        <div class="mb-3">
            <i class="fas fa-shield-alt text-primary" style="font-size: 2rem;"></i>
        </div>
        <h4 class="text-primary mb-2">Confirmar Contraseña</h4>
        <p class="text-muted">
            Esta es un área segura de la aplicación. Por favor confirma tu contraseña antes de continuar.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">
                <i class="fas fa-lock me-2"></i>Contraseña
            </label>
            <input id="password" 
                   class="form-control @error('password') is-invalid @enderror"
                   type="password"
                   name="password"
                   required 
                   autocomplete="current-password"
                   placeholder="Ingresa tu contraseña" />
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-footer">
            <a class="btn-link" href="{{ route('dashboard') }}">
                <i class="fas fa-arrow-left me-1"></i>Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check me-2"></i>Confirmar
            </button>
        </div>
    </form>

    <div class="text-center mt-4">
        <p class="text-muted mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Esta verificación es necesaria para acceder a funciones sensibles
        </p>
    </div>
</x-guest-layout>
