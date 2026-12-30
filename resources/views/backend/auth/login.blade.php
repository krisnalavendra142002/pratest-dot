@extends('layouts.auth.index')

@section('content')
    <div class="auth-card">
        <div class="auth-card-header">
            <h1>Selamat Datang</h1>
            <p>Silahkan login untuk mengakses dashboard Anda.</p>
        </div>

        <form id="form-login" method="POST" action="{{ route('auth.authenticate') }}">
            @csrf

            <div class="auth-field">
                <label for="username">Username / Email / No. HP</label>
                <div class="auth-input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                        autocomplete="off" placeholder="Masukkan username, email, atau no. HP">
                </div>
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <div class="auth-input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                        placeholder="Masukkan password">
                    <button type="button" class="auth-toggle-password" id="toggle-password" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="auth-remember">
                <input type="checkbox" id="ckb1" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <label for="ckb1">Ingat saya</label>
            </div>

            <button type="submit" class="auth-submit" id="btn-login">
                Login
            </button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
const error = @json($errors->first());

$(document).ready(function () {
    if (error) {
        setNotifInfo(error)
    }

    $('#toggle-password').on('click', function () {
        const input = $('#password')
        const icon = $(this).find('i')
        const isHidden = input.attr('type') === 'password'

        input.attr('type', isHidden ? 'text' : 'password')
        icon.toggleClass('fa-eye fa-eye-slash')
    })

    $("#form-login input").keyup(function (event) {
        const keyboard = event.which || event.keyCode

        if (keyboard == 13) {
            $("#btn-login").click()
        }
    })
});
</script>
@endpush
