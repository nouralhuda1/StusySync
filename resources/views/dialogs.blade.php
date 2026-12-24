<dialog id="alerts">
    <div class="between">
        <h3>Notifications</h3><button data-close>×</button>
    </div>
    @forelse($alerts as $a)
    <p class="notice {{ $a->read ? '' : 'unread' }}">{{ $a->read ? '' : '● ' }}{{ $a->message }}</p>@empty<p class="caught">
            You're all caught up.</p>
    @endforelse
    <form {{ $unread ? '' : 'hidden' }} action="/alerts" method="post">@csrf<button class="primary">Mark all read</button>
    </form>
</dialog>
@foreach (['course', 'task'] as $kind)
    <dialog id="{{ $kind }}">
        <div class="between">
            <h3></h3><button data-close>×</button>
        </div>
        <form method="post" class="stack edit">@csrf
            @if ($kind == 'course')
                <label>Course name<input required name="name" maxlength="90"></label><label>Course code<input
                        required name="code" maxlength="20"></label><label>Instructor<input required
                        name="instructor"></label><label>Course color<input type="color" name="color"
                        value="#7962df"></label>
            @else
                <label>Task title<input required name="title" maxlength="120"></label>
                <div class="pair">
                    <label>Course<select required name="course_id">
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->code }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Type<select name="type">
                            @foreach ($types as $type)
                                <option>{{ $type }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Due date<input required type="date" name="due"
                            value="{{ today()->toDateString() }}"></label>
                    <label>Estimated hours<input required type="number" step=".1" min=".1" max="500"
                            name="effort" value="2"></label>
                    <label>Status<select name="status">
                            @foreach ($statuses as $status)
                                <option>{{ $status }}</option>
                            @endforeach
                        </select></label>
                    <label>Progress (%)<input required type="number" name="progress" min="0" max="100"
                            value="0"></label>
                </div>
                <label>Revision reminder (optional)<input type="datetime-local" name="revision"></label><small
                    class="spent"></small>
            @endif
            <button class="primary">Save {{ $kind }}</button>
        </form>
        <form method="post" class="remove"
            onsubmit="return confirm('Delete this {{ $kind }} and any associated tasks? Study history will be retained.')">
            @csrf @method('delete')<button>Delete {{ $kind }}</button></form>
    </dialog>
@endforeach
