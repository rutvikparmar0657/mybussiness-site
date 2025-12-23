
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home Page</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div class="container">
    <head>
    
    </head>
    <header>
      <img src="{{asset('/image/dharalogo.jpg')}}" alt="logo">
      <nav>
        <ul>
          <li><a href="/">Home</a></li>
          <li><a href="about">About Us</a></li>
          <li><a href="product">product</a></li>
          <li><a href="contact">Contact Us</a></li>
       
@if(Auth::check())
          <li>

       <form action="{{ route('logout.user') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
        </li>
@else
        <li><a href="login">Login</a></li>
       <li><a href="register">Register</a></li>
 @endif      
        </ul>
      </nav>
    </header>

    <section class="hero">
      
      <h2>welcome <br>we will provide <br> you better fashion with comfort</h2>
      <h2>what's you requirment <br> "All trending fashion is here"</h2>
      
    </section>

    <section class="main-content">

      <div class="left-column">
        <a href="aboutus.html"><h3>About Us</h3></a>
        <p>we are holeseler as well as retilers </p>

      </div>
      <div class="right-column">
        <a href="contact.html"><h3>Contact</h3></a>
        
        <p>be contact with us </p>
      </div>
      
    </section>

    <footer>
      <p>&copy; Dhara Handicraft</p>
    </footer>
  </div>

</body>
</html>
