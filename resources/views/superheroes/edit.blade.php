<!DOCTYPE html>
<html>
<body>
    <h1>Edit Superhero</h1>
    <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Hero Name:</label><br>
        <input type="text" name="hero_name" value="{{ $superhero->hero_name }}" required><br><br>
        
        <label>Real Name:</label><br>
        <input type="text" name="real_name" value="{{ $superhero->real_name }}" required><br><br>
        
        <label>Photo URL:</label><br>
        <input type="url" name="photo_url" value="{{ $superhero->photo_url }}" required><br><br>
        
        <label>Additional Info:</label><br>
        <textarea name="additional_info">{{ $superhero->additional_info }}</textarea><br><br>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>