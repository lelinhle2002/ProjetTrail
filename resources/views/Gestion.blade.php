<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <div name="logo">
        <img src="logo.png" alt="Logo" width="100" height="100">
        <h1>KAST'ASSO</h1>
    </div>
</head>
<body>
    <nav name="header">
        <ul>
            <li class="Logo"><img src="logo.png"/></li>
            <li class="KastAsso"></li>
        </ul>
    </nav>

<h1>Gestion d'Événement</h1>
<div name="evenements">
    @csrf
    <div name="editableTableEventAsso">
        <form id="editableForm" method="POST" action="{{route('table.save')}}">
            <thead>
                    <tr>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Type d'Événement</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Date cloture</th>
                        <th>Adresse</th>
                        <th>Visibilité</th>
                        <th>Catégorie</th>
                        <th>Date d'affichage</th>
                    </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr contenteditable="true" data-id="{{ $event->id }}">
                    <td><img src="{{ asset('storage/images/' . $event->image) }}" alt="Event Image" width="50" height="50"></td>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->type_evenement }}</td>
                    <td>{{ $event->description }}</td>
                    <td>{{ $event->date }}</td>
                    <td>{{ $event->closing_date }}</td>
                    <td>{{ $event->adresse}}</td>
                    <td>{{ $event->visibilite}}</td>
                    <td>{{ $event->categorie}}</td>
                    <td>{{ $event->date_affichage}}</td>
                </tr>
                @endforeach
            </tbody>
            <button type="submit">Valider</button>
            <button type="reset">Annuler</button>
        </form>
        <script>
            document.getElementById('editableForm').addEventListener('click', function(event) {
                event.preventDefault();
                
                const rows = document.querySelectorAll('tbody tr');
                const data = Array.from(rows).map(row => {
                    const cells = row.querySelectorAll('td');
                    return {
                        id: row.getAttribute('data-id'),
                        logo: cells[0].jpeg,
                        title: cells[1].innerText,
                        type_evenement :cells[2].eventType;
                        description :cells[3].innerText,
                        date: cells[5].innerText,
                        date_cloture: cells[6].innerText,
                        date_affichage: cells[7].date,
                        visibilite: cells[8].boolval,
                        adresse: cells[10].innerText,
                    };
                });

                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ events: data })
                })
                .then(response => response.json())
                .then(data => {
                    alert('Modifications de tableau de  enregistrées avec succès!');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Une erreur est survenue lors de l\'enregistrement.');
                });
            });
        </script>
        @csrf
        <div name="editableTableEventSport">
        <form id="editableForm" method="POST" action="{{route('table.save')}}">
            <thead>
                    <tr>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Type d'Événement</th>
                        <th>Description</th>
                        <th>Créneaux</th>
                        <th>Date</th>
                        <th>Date cloture</th>
                        <th>Adresse</th>
                        <th>Visibilité</th>
                        <th>Catégorie</th>
                        <th>Date d'affichage</th>
                    </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr contenteditable="true" data-id="{{ $event->id }}">
                    <td><img src="{{ asset('storage/images/' . $event->image) }}" alt="Event Image" width="50" height="50"></td>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->type_evenement }}</td>
                    <td>{{ $event->description }}</td>
                    <td>{{ $event->creneaux}}</td>
                    <td>{{ $event->date }}</td>
                    <td>{{ $event->closing_date }}</td>
                    <td>{{ $event->adresse}}</td>
                    <td>{{ $event->visibilite}}</td>
                    <td>{{ $event->categorie}}</td>
                    <td>{{ $event->date_affichage}}</td>
                </tr>
                @endforeach
            </tbody>
            <button type="submit">Valider</button>
            <button type="reset">Annuler</button>
        </form>
        <script>
            document.getElementById('editableForm').addEventListener('click', function(event) {
                event.preventDefault();
                
                const rows = document.querySelectorAll('tbody tr');
                const data = Array.from(rows).map(row => {
                    const cells = row.querySelectorAll('td');
                    return {
                        id: row.getAttribute('data-id'),
                        logo: cells[0].jpeg,
                        title: cells[1].innerText,
                        type_evenement :cells[2].eventType;
                        description :cells[3].innerText,
                        creneaux: cells[4].creneaux,
                        date: cells[5].innerText,
                        date_cloture: cells[6].innerText,
                        date_affichage: cells[7].date,
                        visibilite: cells[8].boolval,
                        categorie: cells[9].innerText,
                        adresse: cells[10].innerText,
                    };
                });

                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ events: data })
                })
                .then(response => response.json())
                .then(data => {
                    alert('Modifications de tableau de l''evenement sportif enregistrées avec succès!');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Une erreur est survenue lors de l\'enregistrement.');
                });
            });
        </script>
        </div>
    </div>
    <div name="CreerEvent">
        <input type="text" name="Titre">
        <select name="typeEvenement">
            <option value="Sportif">Sportif</option>
            <option value="Associatif"> Associatif</option>
        </select>
        <input type="date" name="Date">
        <input type="date" name="Date cloture">
        <input type="text" name="Description">
        <input type="text" name="Lieu">
        <input type="dropdown" name="Visibilité">
        <form action="{{route('image.upload')}}" method = "POST" enctype="multipart/form-date">
        <label for="image">Ajouter un image en png ou jpg:</label>
        <input type="file" name="image" id="image" accept="image?png, image/jpeg" required>
        <button type="submit">Valider</button>
        <button type="reset">Annuler</button>
        </form>
    </div>  
</div>
</body>
<footer>
    <div name="footer">
        <div name="contact">
            <img src="logo.png" alt="Logo" width="50" height="50">
            <h3>KAST'ASSO</h3>
            <h4>Adresse</h4>
            <p>8 Avenue Salvador Allende</p>
            <p>Résidence les Ormes Appt 25 Bat</p>
            <p>31320 Castanet-Tolosan</p>
        </div>    
        <ul>
            <a href="https://www.instagram.com/kasta_crossfitcastanet/">Instagram</a>
            <a href="https://www.threads.com/@kasta_crossfitcastanet">Threads</a>
        </ul>
    </div>
</footer>
</html>
