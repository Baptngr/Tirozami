<!DOCTYPE html>
<html>
<head>
    <title>Tirozami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 500px;">
    <h2 class="mb-4">Tirozami - Tirage au sort</h2>

    <form action="/tirage" method="POST">
        @csrf

        <div class="mb-3">
            <label for="titre" class="form-label">Titre du tirage</label>
            <input type="text" class="form-control" id="titre" name="titre" placeholder="Ex: Qui va conduire ?">
        </div>

        <div id="amis" class="mb-3">
            <label class="form-label">Entrez les noms :</label>
            <input type="text" name="noms[]" class="form-control mb-2" placeholder="Votre nom">
            <input type="text" name="noms[]" class="form-control mb-2" placeholder="Nom d’un ami">
        </div>

        <button type="button" class="btn btn-secondary mb-3" onclick="ajouterNom()">Ajouter un ami</button>
        <br>
        <button type="submit" class="btn btn-primary">Tirer au sort</button>
    </form>

    @isset($resultat)
        <div class="alert alert-success mt-4">
            <h5>{{ $titre ?? 'Résultat' }}</h5>
            <p>Le gagnant est : <strong>{{ $resultat }}</strong></p>
        </div>
    @endisset
</div>

<script>
function ajouterNom() {
    let div = document.getElementById('amis');
    let input = document.createElement('input');
    input.type = 'text';
    input.name = 'noms[]';
    input.className = 'form-control mb-2';
    input.placeholder = 'Nom d’un ami';
    div.appendChild(input);
}
</script>
</body>
</html>
