<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Register</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #e9eef9; /* Very light blue background */
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
    }

    .register-card {
      background: #fff;
      border: 2px solid #182b58; /* main theme color */
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(24, 43, 88, 0.2);
      width: 100%;
      max-width: 400px;
      padding: 30px;
    }

    .register-card h2 {
      text-align: center;
      color: #182b58;
      margin-bottom: 25px;
      font-weight: bold;
    }

    .form-label {
      color: #182b58;
      font-weight: 500;
    }

    .form-control {
      border: 1px solid #182b58;
    }

    .form-control:focus {
      border-color: #182b58;
      box-shadow: 0 0 0 0.25rem rgba(24, 43, 88, 0.25);
    }

    .btn-blue {
      background-color: #182b58;
      color: #fff;
      width: 100%;
      border-radius: 8px;
      font-weight: 600;
    }

    .btn-blue:hover {
      background-color: #0f1a36;
    }

    .error-list {
      background: #e7eaf6;
      border: 1px solid #b8c1e0;
      border-radius: 8px;
      padding: 10px 15px;
      margin-top: 15px;
    }

    .error-list li {
      color: #182b58;
      list-style: none;
    }
  </style>
</head>
<body>

  <div class="register-card">
    <form action="{{ route('register') }}" method="POST">
      @csrf

      <h2>Register</h2>

      <div class="mb-3">
        <label for="name" class="form-label">Name:</label>
        <input
          type="text"
          name="name"
          class="form-control"
          value="{{ old('name') }}"
          required
        >
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input
          type="email"
          name="email"
          class="form-control"
          value="{{ old('email') }}"
          required
        >
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password:</label>
        <input
          type="password"
          name="password"
          class="form-control"
          required
        >
      </div>

      <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password:</label>
        <input
          type="password"
          name="password_confirmation"
          class="form-control"
          required
        >
      </div>

      <button type="submit" class="btn btn-blue mt-3">Register</button>

      <!-- validation errors -->
      @if ($errors->any())
        <ul class="error-list mt-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      @endif
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
