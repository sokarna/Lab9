<!DOCTYPE html>
<html>
<head>
    <title>Final : Sign Up Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: auto;
            padding: 40px 0;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 20px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .row {
            display: flex;
            gap: 20px;
        }
        .col {
            flex: 1;
        }
        #matchMessage {
            font-size: 14px;
            margin-top: -15px;
            margin-bottom: 15px;
        }
        .submit-btn {
            background-color: #5b6ef5;
            border: none;
            color: white;
            padding: 10px 22px;
            border-radius: 6px;
            cursor: pointer;
        }
        .submit-btn:hover {
            opacity: 0.8;
        }
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 15px;
        }
    </style>

    <script src="passwordcheck.js"></script>
</head>
<body>

<div class="container">

    <form action="signup.php" method="POST">

        <div class="row">
            <div class="col">
                <label>First Name</label>
                <input type="text" name="firstname" required>
            </div>

            <div class="col">
                <label>Last Name</label>
                <input type="text" name="lastname" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>User Name</label>
                <input type="text" name="username" required>
            </div>

            <div class="col">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Password</label>
                <input type="password" id="password" name="password" required onkeyup="checkPassword()">
            </div>

            <div class="col">
                <label>Confirm Password</label>
                <input type="password" id="confirmpassword" name="confirm_password" required onkeyup="checkPassword()">
            </div>
        </div>

        <p id="matchMessage"></p>

        <label>Address</label>
        <input type="text" name="address" required>

        <div class="row">
            <div class="col">
                <label>City</label>
                <input type="text" name="city" required>
            </div>

            <div class="col">
                <label>Province</label>
                <select name="province" required>
                    <option value="">Choose...</option>
                    <option>Ontario</option>
                    <option>Quebec</option>
                    <option>Alberta</option>
                    <option>BC</option>
                    <option>Manitoba</option>
                </select>
            </div>

            <div class="col">
                <label>Postal Code</label>
                <input type="text" name="postalcode" required>
            </div>
        </div>

        <button type="submit" class="submit-btn">Submit</button>

    </form>
</div>

<footer>
    Copyright©24
</footer>

</body>
</html>
