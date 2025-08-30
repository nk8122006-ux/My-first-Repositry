
              <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Request a Free Trial</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #FFD43B;
    }
    .form-container {
      max-width: 600px;
      background: #000;
      margin: 40px auto;
      padding: 30px;
      border-radius: 12px;
      color: #fff;
    }
    .form-container h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 6px;
      background: #555;
      color: #fff;
    }
    input::placeholder {
      color: #ccc;
    }
    .row {
      display: flex;
      gap: 10px;
    }
    .row input {
      flex: 1;
    }
    .submit-btn {
      display: block;
      width: 100%;
      background: #ff3c00;
      color: #fff;
      border: none;
      border-radius: 20px;
      padding: 12px;
      font-size: 16px;
      cursor: pointer;
    }
    .submit-btn:hover {
      background: #e03200;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h1>Request a free trial</h1>
    <form action="task5code.php" method="post">
      
      <!-- Name -->
      <label for="fname">Name:</label>
      <div class="row">
        <input type="text" name="fname" placeholder="First">
        <input type="text"name="lname" placeholder="Last">
      </div>
      
      <!-- Email -->
      <label for="email">Email:</label>
      <input type="email"name="email" placeholder="you@example.com">
      
      <!-- Company Name -->
      <label for="company">Company Name:</label>
      <input type="text"name="company" placeholder="Company name">
      
      <!-- Company Address -->
      <label for="address1">Company Address:</label>
      <input type="text"name="caddress1" placeholder="Street Address">
      <input type="text"name="caddress2" placeholder="Address Line 2">
      
      <div class="row">
        <input type="text"name="city" placeholder="City">
        <input type="text"name="state" placeholder="State/Region/Province">
      </div>
      <div class="row">
        <input type="text"name="zip" placeholder="Postal/Zip Code">
        <input type="text"name="country" placeholder="Country">
      </div>
      
      <!-- Submit -->
      <button class="submit-btn" name="btn">submit</button>
    </form>
  </div>

</body>
</html>   
</body>
</html>