<!DOCTYPE html>
<html>
<body>
    <h1>Register Superhero</h1>
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        <label>Hero Name:</label><br>
        <input type="text" name="hero_name" required><br><br>
        
        <label>Real Name:</label><br>
        <input type="text" name="real_name" required><br><br>
        
        <label>Photo URL:</label><br>
        <input type="url" name="photo_url" required><br><br>
        
        <label>Additional Info:</label><br>
        <textarea name="additional_info"></textarea><br><br>
        
        <button type="submit">Save</button>
    </form>
</body>
</html>