
<h1>Hello world</h1>

<a href="{{ route('feature')}}">Klik saya untuk berpindah halaman fitur</a>

<p>Data user</p>
<ul>
    @foreach ($users as $user)
        <li>
            <a href="{{ route('users.show', $user->id )}}">
                {{ $user->name }}
            </a>
        </li>
    @endforeach
</ul>
