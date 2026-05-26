<?php
#Creates A connection to the database using NetId and database password
$connect = mysqli_connect("localhost", "gcors", "HorseEscapeDestiny1", "gcors");
//The if condition would check the connection to the database, if the connection fails, then die() would stop the
//script
if(mysqli_connect_error()){
    die("Could not connect to MySQL: " . mysqli_connect_error());
}
//These blocks will determine which action to perform based on the URL paramter
//The $_GET['action' will be used to set, edit, delete, or not even set the (default = view)

$allowed = ['view', 'add', 'edit', 'delete'];

if(isset($_GET['action']) && in_array($_GET['action'], $allowed)){
    $action = $_GET['action'];
}else{
    $action = 'view';
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
}else{
    $id = 0;
}

//ACTION: ADD a new item (form submitted)
if($action == 'add' && isset($_POST['submit'])){
    //Sanitize inputs to prevent SQL injection
    $name = mysqli_real_escape_string($connect, $_POST['item_name']);
    $quantity = mysqli_real_escape_string($connect, $_POST['quantity']);
    $price = mysqli_real_escape_string($connect, $_POST['price']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);

    //validation to ensure that the required fields are not empty
    if(empty($name) || empty($quantity) || empty($price)){
        $error = "Please fill in all required fields.";
    }else{
        $query = "INSERT INTO inventory (item_name, quantity, price, description)
                  VALUES('$name', '$quantity', '$price', '$description')";
        if(mysqli_query($connect, $query)){
            header("Location: index.php");
            exit();
        }else{
            $error = "Error adding item: " . mysqli_error($connect);
        }
    }
}
//Action: EDIT an existing item (from submitted)
if($action == 'edit' && isset($_POST['submit'])){
    $name = mysqli_real_escape_string($connect, $_POST['item_name']);
    $quantity = mysqli_real_escape_string($connect, $_POST['quantity']);
    $price = mysqli_real_escape_string($connect, $_POST['price']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);

    if(empty($name) || empty($quantity) || empty($price)){
        $error = "Please fill in all required fields.";
    }else{
        $query = "UPDATE inventory
              SET item_name='$name', quantity='$quantity',
                  price= '$price', description='$description'
              WHERE id=$id";
        if(mysqli_query($connect, $query)){
        //redirects to the main view after the update was successful
            header("Location: index.php");
            exit();
        }else{
            $error = "Error updating item: " . mysqli_error($connect);
        }
    }
}
//Action: Delete an item
if($action == 'delete' && $id > 0){
    //delete the record with the matching ID
    $query = "DELETE FROM inventory WHERE id=$id";
    mysqli_query($connect, $query);
    //redirect back to main view after deletion
    header("Location: index.php");
        exit();
}
//If editing, retrieve the current item data to pre-fill the form
$item = null;
if($action == 'edit' && $id > 0){
    $query = "SELECT * FROM inventory WHERE id=$id";
    $result = mysqli_query($connect, $query);
    $item = mysqli_fetch_array($result);
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
   <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
   <title>Business Inventory Manager</title>
   <style>
       body{font-family: Arial, sans-serif; margin: 20px; background-color: #1a1a2e; color: white;}
       table{border-collapse: collapse; width: 100%;}
       th{border: 1px solid #444; padding: 8px; text-align: left; background-color: #16213e; color: white;}
       td{border: 1px solid #444; padding: 8px; text-align: left; background-color: #2e2e3e; color: white;}
       tr:hover td{background-color: #3a3a5c;}
       h1, h2{color: #00b4d8;}
       .error {color:red;}
       .btn{margin-right: 5px;}
       a {color: #00b4d8}
   </style>
</head>

<body>
<h1>Business Inventory Manager</h1>

<?php
// =====================================================================
// DISPLAY: Add form
// =====================================================================
if ($action == 'add'):
?>
    <h2>Add New Item</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="index.php?action=add">
        <label>Item Name*: <input type="text" name="item_name" /></label><br /><br />
        <label>Quantity*: <input type="number" name="quantity" /></label><br /><br />
        <label>Price*: <input type="text" name="price"/> </label><br/><br/>
        <label>Description: <input type="text" name="description"/></label><br /><br />
        <input type="submit" name="submit" value="Add Item"/>
        <a href="index.php">Cancel</a>
    </form>

<?php
// =====================================================================
// DISPLAY: Edit form
// =====================================================================
elseif ($action == 'edit' && $item):
?>
    <h2>Edit Item</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="index.php?action=edit&id=<?php echo $id; ?>">
        <label>Item Name: <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" /></label><br /><br />
        <label>Quantity: <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']);?>" /></label><br /><br />
        <label>Price: <input type="text" name="price" value="<?php echo htmlspecialchars($item['price']);?>" /></label><br /><br />
        <label>Description: <input type="text" name="description" value="<?php echo htmlspecialchars($item['description']);?>" /></label><br /><br />
        <input type="submit" name="submit" value="Save Changes" />
        <a href="index.php">Cancel</a>
    </form>

<?php
// =====================================================================
// DISPLAY: Main inventory table (default view)
// =====================================================================
else:
?>
    <p><a href="index.php?action=add">+ Add New Item</a></p>

    <table>
        <tr>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php
        // Retrieve all items from the inventory table
        $query  = "SELECT * FROM inventory";
        $result = mysqli_query($connect, $query);

        // Loop through each row and display it
        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . $row['item_name'] . "</td>";
            echo "<td>" . $row['quantity'] . "</td>";
            echo "<td>$" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . $row['description'] . "</td>";
            echo "<td>
                <a class='btn' href='index.php?action=edit&id=" . $row['id'] . "'>Edit</a>
                <a class='btn' href='index.php?action=delete&id=" . $row['id'] . "'
                   onclick=\"return confirm('Delete this item?');\">Delete</a>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>

<?php endif; ?>

</body>
</html>
<?php
mysqli_close($connect);
?> 
