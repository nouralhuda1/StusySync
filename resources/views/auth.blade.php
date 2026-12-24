<x-shell :title="$new ? 'Register' : 'Sign in'">
    <main class="auth">
        <section class="card"><x-brand />
            <h1>{{ $new ? 'Create your account' : 'Welcome back' }}</h1>
            <p>{{ $new ? 'Plan your first study week.' : 'Sign in to your academic workspace.' }}</p>
            <form method="post" class="stack">@csrf
                @if ($new)
                    <label>Full name<input name="name" value="{{ old('name') }}" required></label>
                @endif
                <label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
                <label>Password<input type="password" name="password" minlength="8" required
                        placeholder="At least 8 characters"></label>
                @if ($new)
                    <label>Confirm password<input type="password" name="password_confirmation" required></label>
                @endif
                <button class="primary">{{ $new ? 'Create account' : 'Sign in' }} <i data-lucide="arrow-right"></i></button>
            </form>
            <footer>{{ $new ? 'Already registered?' : 'New to StudySync?' }} <a
                    href="{{ $new ? '/login' : '/register' }}">{{ $new ? 'Sign in' : 'Create an account' }}</a></footer>
        </section>
    </main>
</x-shell>
