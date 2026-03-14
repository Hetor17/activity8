<!DOCTYPE html>
<html>
<body>
    <h1>{{ $superhero->hero_name }}</h1>
    <img src="{{ $superhero->photo_url }}" width="200" alt="photo"><br><br>
    
    <p><strong>Real Name:</strong> {{ $superhero->real_name }}</p>
    <p><strong>Additional Info:</strong> {{ $superhero->additional_info }}</p>
    
    <a href="{{ route('superheroes.index') }}">Back to List</a>
</body>
</html>