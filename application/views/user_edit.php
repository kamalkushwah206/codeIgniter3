<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit User</h2>

        <form method="post" action="<?php echo base_url('usercontroller/update/' . $user->id); ?>">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $user->name; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Number</label>
                <input type="text" name="number" class="form-control" value="<?php echo $user->number; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?php echo $user->city; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?php echo base_url('usercontroller'); ?>" class="btn btn-secondary">Cancel</a>

        </form>
    </div>
</body>

</html>