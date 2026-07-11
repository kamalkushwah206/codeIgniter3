<!DOCTYPE html>
<html>

<head>
    
    <title>User List</title>

</head>

<body>


    <h1>User List</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Number</th>
            <th>City</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo $user->id; ?></td>
            <td><?php echo $user->name; ?></td>
            <td><?php echo $user->number; ?></td>
            <td><?php echo $user->city; ?></td>
            <td>

                <a href="<?php echo base_url('usercontroller/edit/' . $user->id); ?>">Edit</a>
                |
                <a href="<?php echo base_url('usercontroller/delete/' . $user->id); ?>"
                    onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>

            </td>


        </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>