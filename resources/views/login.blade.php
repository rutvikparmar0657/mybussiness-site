 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="{{asset('css/common.css')}}">
</head>
<body>
    <section>
    <div class="box">
    <form action="{{ route('login.user') }}" method="post">
        @csrf

    <h2> Dhara Handicraft</h2> 
    <div class="input-box">
    <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
    <input type="text" name="name" id="name" autocomplete="off" required>
    <label>Name</label>
    </div>
 <div class="input-box">
    <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
    <input type="password" name="password" id="password" autocomplete="off" required>
    <label>Password</label>
</div>
    <button type="submit">Login</button>
    
    <div class="register-link">
        <p>Don't have an account? <a href="register">Register</a></p>
    </div>
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    </form>
    </div>
    
    </section>
</body>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</html>