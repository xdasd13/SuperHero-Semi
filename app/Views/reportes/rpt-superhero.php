<h2>Reporte personalizado</h2>
<?= $estilos ?>

<table class="table">
  <colgroup>
    <col style="width: 10%">
    <col style="width: 25%">
    <col style="width: 25%">
    <col style="width: 20%">
    <col style="width: 20%">
</colgroup>
  <thead>
    <tr>
      <td>ID</td>
      <td>Super Hero</td>
      <td>Full name</td>
      <td>Race</td>
      <td>Alignment</td>
    </tr>    
  </thead>
  <tbody>
    <?php foreach ($superheros as $row): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['superhero_name'] ?></td>
        <td><?= $row['full_name'] ?></td>
        <td><?= $row['race'] ?></td>
        <td><?= $row['alignment'] ?></td>
      </tr>
    <?php endforeach ?>  
  </tbody>
</table>  