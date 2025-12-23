<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
            <link rel="stylesheet" href="{{asset('css/common.css')}}">
</head>
<body>
    <section>
    <div class="box">
    <form action="{{ route('register.user') }}" method="post">
        @csrf
       <h2>Dhara Handicraft</h2>
    <div class="input-box">
    <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
    <input type="text" name="name" id="name" autocomplete="off" value="{{ old('name') }}" required>
    <label>Name</label>
    </div>
 
       <div class="input-box">
    <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
    <input type="email" name="email" id="email" autocomplete="off" required value="{{ old('email') }}">
    <label>Email</label>
    </div>
 <div class="input-box">
    <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
    <input type="password" name="password" id="password" autocomplete="off" required value="{{ old('password') }}">
    <label>Password</label>
</div>
    <button type="submit">Register</button>
    
    <div class="register-link">
        <p>I have an account? <a href="login">Login</a> </p>
    </div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    </form>
    </div>
    
    </section>
</body>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</html>