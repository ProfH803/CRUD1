<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>CRUD Operation Using PHP & MySQL | Codehal</title>
   <link rel="stylesheet" href="style.css" />
</head>

<body>

    <div class="container">
        <h1>User List</h1>
        <a href="add.php">Add user</a>

        <table>
            <tr> 
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            <tr>

            <tr>    
                <td>1</td>
                <td>Kiervey</td>
                <td>kiervey@gmail.com</td>
                <td>09560521110</td>
                <td>Purok 7, Langkong, M'lang</td>
                <td>
                    <a href="edit.php">Edit</a>
                    <a href="" class="btn-delete">Delete</a>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>