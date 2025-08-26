<x-guest-layout>
    <div class="text-center mb-4">
        <div class="mb-3">
            <i class="fas fa-shield-alt text-primary" style="font-size: 2rem;"></i>
        </div>
        <h4 class="text-primary mb-2">Restablecer Contraseña</h4>
        <p class="text-muted">
            Ingresa tu nueva contraseña para completar el proceso de restablecimiento.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2"></i>Correo Electrónico
            </label>
            <input id="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   type="email" 
                   name="email" 
                   value="{{ old('email', $request->email) }}" 
                   required 
                   autofocus 
                   autocomplete="username"
                   placeholder="Tu correo electrónico" />
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">
                <i class="fas fa-lock me-2"></i>Nueva Contraseña
            </label>
            <input id="password" 
                   class="form-control @error('password') is-invalid @enderror"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password"
                   placeholder="Ingresa tu nueva contraseña" />
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">
                <i class="fas fa-lock me-2"></i>Confirmar Nueva Contraseña
            </label>
            <input id="password_confirmation" 
                   class="form-control @error('password_confirmation') is-invalid @enderror"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password"
                   placeholder="Confirma tu nueva contraseña" />
            @error('password_confirmation')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-footer">
            <a class="btn-link" href="{{ route('login') }}">
                <i class="fas fa-arrow-left me-1"></i>Volver al login
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Restablecer Contraseña
            </button>
        </div>
    </form>

    <div class="text-center mt-4">
        <p class="text-muted mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Asegúrate de que tu nueva contraseña sea segura y diferente a la anterior
        </p>
    </div>
</x-guest-layout>
