<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hello</title>
  <link rel="stylesheet" href="style.css">
  
</head>
<body>
    <?php 
    $students=
    [
        ['name' => 'Nada' ,'age' => '20' ,'skills'=> ['drawing','programming' => ['java','css']]],
        ['name' => 'Salma' ,'age' => '16' ,'skills'=>'watching_films'],
        ['name' => 'MOhamed' ,'age' => '15' ,'skills'=>'boxing'],

    ];
    ?>

<div class="table-container">
    <h3 class="text-center ab-4">student Courses</h3>

    <table class="table table-bordered table-hover">

        <thead>
            <tr>
                <th>Name</th>
                <th>age</th>
                <th>skills</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($students as $key => $values) { ?>
                <tr>
                    <?php foreach ($values as $value) { ?>
                        <?php foreach ($value as $many_values) { ?>
                        <td> <?php echo $value ?> </td>
                        <?php } ?>
                    <?php } ?>
                </tr>
            <?php } ?>

        </tbody>

    </table>
</div>

<script src=".js"></script>

</body>
</html>