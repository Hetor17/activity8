<!DOCTYPE html>
<html>
<body>
    <h1>Superheroes List</h1>
    <a href="{{ route('superheroes.create') }}">Register New Superhero</a>
    <br><br>
    <table border="1" cellpadding="10">
        <tr>
            <th>Hero Name</th>
            <th>Real Name</th>
            <th>Actions</th>
        </tr>
        @foreach ($superheroes as $hero)
        <tr>
            <td>{{ $hero->hero_name }}</td>
            <td>{{ $hero->real_name }}</td>
            <td>
                <a href="{{ route('superheroes.show', $hero->id) }}">View</a> | 
                <a href="{{ route('superheroes.edit', $hero->id) }}">Edit</a> | 
                <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>