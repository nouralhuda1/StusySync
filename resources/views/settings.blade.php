<form class="card stack settings" method="post" action="/profile">@csrf<h3>Student profile</h3>
    <label>Full name<input name="name" value="{{ $u->name }}" required></label><label>Email<input type="email"
            name="email" value="{{ $u->email }}" required></label>
    <h3>Study preferences</h3>
    <div class="pair">
        @foreach (['capacity' => 'Weekly capacity (hours)', 'focus' => 'Pomodoro (minutes)', 'short_break' => 'Short break (minutes)', 'long_break' => 'Long break (minutes)', 'lead' => 'Deadline notice (hours)'] as $key => $label)
            <label>{{ $label }}<input name="{{ $key }}" value="{{ $u->$key }}" type="number"
                    required></label>
        @endforeach
        <label>Smart alerts<select name="alerts_enabled">
                <option value="1">Enabled</option>
                <option value="0" @selected(!$u->alerts_enabled)>Disabled</option>
            </select></label>
    </div>
    <button class="outline" id="permission" type="button">Enable browser notifications</button>
    <h3>Change password (optional)</h3>
    @foreach (['current_password' => 'Current password', 'password' => 'New password', 'password_confirmation' => 'Confirm new password'] as $key => $label)
        <label>{{ $label }}<input type="password" name="{{ $key }}" autocomplete="new-password"></label>
    @endforeach
    <button class="primary">Save settings</button>
</form>
