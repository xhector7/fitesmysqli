<html>
<head>
  <title>Consultes MySQL</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }
    table, td, th {
      border: 1px solid black;
      padding: 5px;
    }
  </style>
</head>

<body>
  <h1>Consultes MySQL</h1>

  <?php
    $conn = mysqli_connect('localhost','admin','admin123');
    mysqli_select_db($conn, 'world');
    
    $consultaContinentes = "SELECT DISTINCT Continent FROM country ORDER BY Continent";
    $resultatContinentes = mysqli_query($conn, $consultaContinentes);
  ?>

  <div class="seccio">
    <h2>Cercar ciutats per nom</h2>
    <form method="POST">
      <input type="text" name="nomCiutat" placeholder="Nom de la ciutat">
      <button type="submit" name="cercaNom">Buscar</button>
    </form>
    
    <?php
    if(isset($_POST['cercaNom']) && !empty($_POST['nomCiutat'])) {
      $nom = $_POST['nomCiutat'];
      $sql = "SELECT Name, CountryCode, District, Population FROM city WHERE Name LIKE '%$nom%'";
      $res = mysqli_query($conn, $sql);
      
      if(mysqli_num_rows($res) > 0) {
        echo "<table>";
        echo "<tr><th>Ciutat</th><th>Codi</th><th>Districte</th><th>Poblacio</th></tr>";
        while($row = mysqli_fetch_assoc($res)) {
          echo "<tr>";
          echo "<td>" . $row['Name'] . "</td>";
          echo "<td>" . $row['CountryCode'] . "</td>";
          echo "<td>" . $row['District'] . "</td>";
          echo "<td>" . $row['Population'] . "</td>";
          echo "</tr>";
        }
        echo "</table>";
      } else {
        echo "<p>No hi ha resultats</p>";
      }
    }
    ?>
  </div>

  <div class="seccio">
    <h2>Cercar ciutats per habitants</h2>
    <form method="POST">
      Min: <input type="number" name="min" style="width: 100px;">
      Max: <input type="number" name="max" style="width: 100px;">
      <button type="submit" name="cercaHabitants">Filtrar</button>
    </form>
    
    <?php
    if(isset($_POST['cercaHabitants'])) {
      $where = "";
      if(!empty($_POST['min'])) $where .= "Population >= " . $_POST['min'];
      if(!empty($_POST['max'])) {
        if(!empty($where)) $where .= " AND ";
        $where .= "Population <= " . $_POST['max'];
      }
      
      $sql = "SELECT Name, CountryCode, District, Population FROM city";
      if(!empty($where)) $sql .= " WHERE $where";
      $sql .= " ORDER BY Population DESC";
      
      $res = mysqli_query($conn, $sql);
      
      if(mysqli_num_rows($res) > 0) {
        echo "<table>";
        echo "<tr><th>Ciutat</th><th>Codi</th><th>Districte</th><th>Poblacio</th></tr>";
        while($row = mysqli_fetch_assoc($res)) {
          echo "<tr>";
          echo "<td>" . $row['Name'] . "</td>";
          echo "<td>" . $row['CountryCode'] . "</td>";
          echo "<td>" . $row['District'] . "</td>";
          echo "<td>" . $row['Population'] . "</td>";
          echo "</tr>";
        }
        echo "</table>";
      }
    }
    ?>
  </div>

  <div class="seccio">
    <h2>Buscar llengües</h2>
    <form method="POST">
      <input type="text" name="llengua" placeholder="Nom de la llengua">
      <button type="submit" name="cercaLlengua">Buscar</button>
    </form>
    
    <?php
    if(isset($_POST['cercaLlengua']) && !empty($_POST['llengua'])) {
      $llengua = $_POST['llengua'];
      $sql = "SELECT DISTINCT Language, IsOfficial FROM countrylanguage WHERE Language LIKE '%$llengua%' ORDER BY Language";
      $res = mysqli_query($conn, $sql);
      
      echo "<ul>";
      while($row = mysqli_fetch_assoc($res)) {
        $oficial = ($row['IsOfficial'] == 'T') ? ' [OFICIAL]' : '';
        echo "<li>" . $row['Language'] . $oficial . "</li>";
      }
      echo "</ul>";
    }
    ?>
  </div>

  <div class="seccio">
    <h2>Països per continent (menú)</h2>
    <form method="POST">
      <select name="continent">
        <option value="">-- Tria continent --</option>
        <?php
        while($cont = mysqli_fetch_assoc($resultatContinentes)) {
          echo "<option value='" . $cont['Continent'] . "'>" . $cont['Continent'] . "</option>";
        }
        ?>
      </select>
      <button type="submit" name="mostraPaisos">Mostra</button>
    </form>
    
    <?php
    if(isset($_POST['mostraPaisos']) && !empty($_POST['continent'])) {
      $continent = $_POST['continent'];
      $sql = "SELECT Name, Population FROM country WHERE Continent = '$continent' ORDER BY Name";
      $res = mysqli_query($conn, $sql);
      
      echo "<h3>Països de $continent</h3>";
      echo "<table>";
      echo "<tr><th>País</th><th>Població</th></tr>";
      while($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>" . $row['Name'] . "</td>";
        echo "<td>" . $row['Population'] . "</td>";
        echo "</tr>";
      }
      echo "</table>";
    }
    ?>
  </div>

  <div class="seccio">
    <h2>Països per continent (múltiple)</h2>
    <form method="POST">
      <?php
      mysqli_data_seek($resultatContinentes, 0);
      while($cont = mysqli_fetch_assoc($resultatContinentes)) {
        echo "<input type='checkbox' name='continents[]' value='" . $cont['Continent'] . "'> " . $cont['Continent'] . "<br>";
      }
      ?>
      <button type="submit" name="mostraMulti">Mostra</button>
    </form>
    
    <?php
    if(isset($_POST['mostraMulti']) && isset($_POST['continents'])) {
      $continents = $_POST['continents'];
      $llista = "'" . implode("','", $continents) . "'";
      
      $sql = "SELECT Name, Continent, Population FROM country WHERE Continent IN ($llista) ORDER BY Continent, Name";
      $res = mysqli_query($conn, $sql);
      
      echo "<table>";
      echo "<tr><th>País</th><th>Continent</th><th>Població</th></tr>";
      while($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>" . $row['Name'] . "</td>";
        echo "<td>" . $row['Continent'] . "</td>";
        echo "<td>" . $row['Population'] . "</td>";
        echo "</tr>";
      }
      echo "</table>";
    }
    ?>
  </div>

  <?php mysqli_close($conn); ?>

</body>
</html>