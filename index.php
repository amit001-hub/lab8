<?php
// index.php - main page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 8 - Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .btn-submit { background-color: #7158e2; color: white; }
        .btn-view   { background-color: #00c8ff; color: white; }
        .pk-input   { background-color: #d4f9c4; } /* light green */
        .btn-delete { background-color: #e84118; color: white; }
    </style>
</head>
<body class="p-4">
<div class="container border p-4">
    <form action="insert.php" method="post" class="mb-3">

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control">
        </div>

        <!-- City / Province / Area Code -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Province</label>
                <select name="province" class="form-select">
                    <option value="">Choose...</option>
                    <option value="ON">ON</option>
                    <option value="QC">QC</option>
                    <option value="BC">BC</option>
                    <option value="AB">AB</option>
                    <option value="MB">MB</option>
                    <option value="SK">SK</option>
                    <option value="NS">NS</option>
                    <option value="NB">NB</option>
                    <option value="NL">NL</option>
                    <option value="PE">PE</option>
                    <option value="YT">YT</option>
                    <option value="NT">NT</option>
                    <option value="NU">NU</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Area Code</label>
                <input type="text" name="area_code" class="form-control">
            </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="btn btn-submit px-4">Submit</button>
    </form>

    <!-- View Records button -->
    <a href="view.php" class="btn btn-view w-100 mb-3">
        View Records
    </a>

    <!-- Delete block -->
    <form action="delete.php" method="post" class="row g-0">
        <div class="col-md-3">
            <input type="number" name="id" class="form-control pk-input"
                   placeholder="Primary Key">
        </div>
        <div class="col-md-9">
            <button type="submit" class="btn btn-delete w-100">
                To delete a record, click this button
            </button>
        </div>
    </form>
</div>
</body>
</html>
