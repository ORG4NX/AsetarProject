<?php
    require_once __DIR__ . '/auth.php';
    require_once __DIR__ . '/upload.php';
    require 'database.php';

    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0)
    {
        header("Location: ../admin.php");
        exit;
    }

    $nameError = $descriptionError = $priceError = $categoryError = $imageError = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        csrf_check();
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = trim($_POST['price'] ?? '');
        $category    = trim($_POST['category'] ?? '');
        $isSuccess   = true;

        if ($name === '')
        {
            $nameError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        }
        if ($description === '')
        {
            $descriptionError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        }
        if (!is_numeric($price) || $price < 0)
        {
            $priceError = 'Indiquez un prix valide';
            $isSuccess = false;
        }
        if ($category === '')
        {
            $categoryError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        }
        // Image facultative : sans nouveau fichier, l'image actuelle est conservée.
        $image = null;
        if (!empty($_FILES['image']['name']) && $isSuccess)
        {
            [$image, $imageError] = save_uploaded_image($_FILES['image']);
            $isSuccess = $image !== null;
        }

        if ($isSuccess)
        {
            $db = Database::connect();
            if ($image !== null)
            {
                $statement = $db->prepare("UPDATE Articles set name = ?, description = ?, price = ?, category = ?, image = ? WHERE id = ?");
                $statement->execute(array($name,$description,$price,$category,$image,$id));
            }
            else
            {
                $statement = $db->prepare("UPDATE Articles set name = ?, description = ?, price = ?, category = ? WHERE id = ?");
                $statement->execute(array($name,$description,$price,$category,$id));
            }
            Database::disconnect();
            header("Location: ../admin.php");
            exit;
        }
    }

    $db = Database::connect();
    $statement = $db->prepare("SELECT * FROM Articles where id = ?");
    $statement->execute(array($id));
    $item = $statement->fetch();
    Database::disconnect();
    if (!$item)
    {
        header("Location: ../admin.php");
        exit;
    }
    $image = $item['image'];
    if ($_SERVER['REQUEST_METHOD'] !== 'POST')
    {
        $name        = $item['name'];
        $description = $item['description'];
        $price       = $item['price'];
        $category    = $item['category'];
    }
?>



<!DOCTYPE html>
<html>
    <head>
        <title>Panneau d'administration</title>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
    </head>
    
    <body>
        <h1 class="text-logo"><span class="glyphicon glyphicon-cog"></span> Panneau d'administration <span class="glyphicon glyphicon-cog"></span></h1>
         <div class="container admin">
            <div class="row">
                <div class="col-sm-6">
                    <h1><strong>Modifier un item</strong></h1>
                    <br>
                    <form class="form" action="<?php echo 'update.php?id='.$id;?>" role="form" method="post" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="name">Nom:
                            <input type="text" class="form-control" id="name" name="name" placeholder="Nom" value="<?php echo e($name);?>">
                            <span class="help-inline"><?php echo $nameError;?></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label for="description">Description:
                            <input type="text" class="form-control" id="description" name="description" placeholder="Description" value="<?php echo e($description);?>">
                            <span class="help-inline"><?php echo $descriptionError;?></span>
                            </label>
                        </div>
                        <div class="form-group">
                        <label for="price">Prix: (en €)
                            <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Prix" value="<?php echo e($price);?>">
                            <span class="help-inline"><?php echo $priceError;?></span>
                            </label>
                        </div>


                        <div class="form-group">
                            <label for="category">Catégorie:
                            <select class="form-control" id="category" name="category">
                            <?php
                               $db = Database::connect();
                               foreach ($db->query('SELECT * FROM Services') as $row) 
                               {
                                    if($row['id'] == $category)
                                        echo '<option selected="selected" value="'. (int) $row['id'] .'">'. e($row['name']) . '</option>';
                                    else
                                        echo '<option value="'. (int) $row['id'] .'">'. e($row['name']) . '</option>';
                               }
                               Database::disconnect();
                            ?>
                            </select>
                            <span class="help-inline"><?php echo $categoryError;?></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label for="image">Image:</label>
                            <p><?php echo e($image);?></p>
                            <label for="image">Sélectionner une nouvelle image:</label>
                            <input type="file" id="image" name="image"> 
                            <span class="help-inline"><?php echo $imageError;?></span>
                        </div>
                        <br>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-pencil"></span> Modifier</button>
                            <a class="btn btn-primary" href="../admin.php"><span class="glyphicon glyphicon-arrow-left"></span> Retour</a>
                       </div>
                    </form>
                </div>
                <div class="col-sm-6 site">
                    <div class="thumbnail">
                        <img src="<?php echo '../images/'.e($image);?>" alt="...">
                        <div class="price"><?php echo number_format((float)$price, 2, '.', ''). ' €';?></div>
                          <div class="caption">
                            <h4><?php echo e($name);?></h4>
                            <p><?php echo e($description);?></p>
                            <a href="#" class="btn btn-order" role="button"><span class="glyphicon glyphicon-shopping-cart"></span> Restocker</a>
                          </div>
                    </div>
                </div>
            </div>
        </div>   
    </body>
</html>
