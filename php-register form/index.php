<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
<style>
     body {
    background: #021531;
    font-family: sans-serif;
  }

  .container {
    background: #27ad27ea;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border-radius: 10px;
  }

  form h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #470707;
  }

  .form-control {
    background-color: #8dd6c5;
    border: 1px solid #aa1414;
    border-radius: 6px;
    transition: border-color 0.3s ease;
  }

  .form-control:focus {
    border-color: #9b8f20;
    box-shadow: none;
  }

  .btn-primary {
    width: 100%;
    padding: 12px;
    font-size: 16px;
    border-radius: 6px;
  }

  .text-danger {
    font-size: 14px;
    margin-top: 4px;
    display: block;
  }

  .alert-success {
    text-align: center;
  }

  @media (max-width: 768px) {
    .container {
      width: 90% !important;
      padding: 20px;
    }
  }


</style>
</script>
<body class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="container col-6 border p-4">
    <form id="form" class="form">
      <h1>Register</h1>

      <div class="form-control mb-3">
        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" class="form-control" placeholder="Enter full name" required>
        <span style="color:red" id="name_error"></span>
      </div>

      <div class="form-control mb-3">
        <label for="email">Email</label>
        <input type="text" id="email" class="form-control" placeholder="Enter email" required>
        <span style="color:red" id="email_error"></span>
      </div>

      <div class="form-control mb-3">
        <label for="password">Password</label>
        <input type="password" id="password" class="form-control" placeholder="Enter password" required>
        <span style="color:red" id="pass_error"></span>
      </div>

      <div class="form-control mb-3">
        <label for="confirmPass">Confirm Password</label>
        <input type="password" id="confirmPass" class="form-control" placeholder="Confirm password" required>
        <span style="color:red" id="confirmPass_error"></span>
      </div>

      <div class="form-control mb-3">
        <label for="number">Phone Number</label>
        <input type="text" id="number" class="form-control" placeholder="Enter phone number" required>
        <span style="color:red" id="number_error"></span>
      </div>

      <button class="btn btn-primary p-2 mt-3" type="submit">Register</button>
    </form>
  </div>

  <script>
    const form = document.getElementById('form');

    const name = document.getElementById('fullName');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPass = document.getElementById('confirmPass');
    const number = document.getElementById('number');

    const name_error = document.getElementById('name_error');
    const email_error = document.getElementById('email_error');
    const pass_error = document.getElementById('pass_error');
    const confirmPass_error = document.getElementById('confirmPass_error');
    const number_error = document.getElementById('number_error');

    form.addEventListener('submit', (e) => {
      let hasError = false;

      const emailRegex = /^([A-Za-z0-9_\-\.])+@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
      const nameRegex = /^[A-Za-z\s]+$/;
      const phoneRegex = /^\d{11}$/;

      // Full Name validation
      if (!nameRegex.test(name.value.trim())) {
        name_error.innerText = "Only letters and spaces are allowed.";
        hasError = true;
      } else {
        name_error.innerText = "";
      }

      // Email validation
      if (!emailRegex.test(email.value.trim())) {
        email_error.innerText = "Valid email is required.";
        hasError = true;
      } else {
        email_error.innerText = "";
      }

      // Password validation
      if (password.value.length <= 6) {
        pass_error.innerText = "Password must be more than 6 characters.";
        hasError = true;
      } else {
        pass_error.innerText = "";
      }

      // Confirm Password validation
      if (password.value !== confirmPass.value) {
        confirmPass_error.innerText = "Passwords do not match.";
        hasError = true;
      } else {
        confirmPass_error.innerText = "";
      }

      // Phone number validation
      if (!phoneRegex.test(number.value.trim())) {
        number_error.innerText = "Phone number must be 11 digits.";
        hasError = true;
      } else {
        number_error.innerText = "";
      }

      if (hasError) {
        e.preventDefault(); // Prevent form submission
      }
    });
  </script>
</body>
</html>
