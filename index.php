<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Organizer zadan</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <form class="task-form" id="taskForm">
      <h2>Dodaj zadanie</h2>
      <input type="text" name="title" placeholder="Tytul zadania" required />
      <textarea name="description" placeholder="Opis zadania" required></textarea>
      <label for="category">Kategoria</label>
<select name="category" id="category" required>
  <option value="">Wybierz kategorie</option>
  <option value="praca">praca</option>
  <option value="dom">dom</option>
  <option value="studia">studia</option>
</select>
      <button type="submit">Dodaj</button>
    </form>

    <div class="task-columns">
      <div class="task-column praca">
        <h3>Praca</h3>
        <div class="task-list" id="praca"></div>
      </div>
      <div class="task-column dom">
        <h3>Dom</h3>
        <div class="task-list" id="dom"></div>
      </div>
      <div class="task-column studia">
        <h3>Studia</h3>
        <div class="task-list" id="studia"></div>
      </div>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>