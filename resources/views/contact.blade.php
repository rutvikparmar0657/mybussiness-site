
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dhara handicraft</title>
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body>
  <div class="container">
    
    
    <header>
     
      <img src="image/dharalogo.jpg" alt="logo" id="logo">
      <nav>
        <ul>
          <li><a href="/">Home</a></li>
          <li><a href="about">About US </a></li>
          <li><a href="product">product</a></li>
          <li><a href="contact">Contact Us</a></li>
          <li><a href="login">Login</a></li>
       <li><a href="register">Register</a></li>
       
        </ul>
      </nav>
    </header>

    <section class="hero">

      <div class="hero_content">
        <table >
        <h2>Contact us</h2>
        <form action="{{ route('contacts.store') }}" method="POST">
            @csrf
            <tr>
                <td><label for="">enter your name:</label></td>
                <td><input type="text"  placeholder="enter your name" name="name" ></td>
            </tr>
            <tr>
                <td><label for="">enter your e-mail:</label></td>
                <td><input type="email" placeholder="enter you email" name="email" ></td>
            </tr>
            <tr>
              <td>
              <label for="">enter your query:</label></td>
              <td><textarea name="query" rows="5" cols="45" placeholder="right down your query or dougth"  ></textarea></td>
            </tr>
            <tr>
                <td colspan="2" align="center"><button type="submit">submit</button></td>
            </tr>
            <tr>
            @if(session('success'))
                <td colspan="2" align="center" style="color:green;">{{ session('success') }}</td>
                @endif      
            </tr>
        </table>
   
        </form>
      </div>

      
      
    </section>

    <section class="main-content">
      <div class="left-column">
            <h3>Our Mission</h3>
        <p>Our mission is to deliver quality fashion for you and for your customers. <br>We believe in integrity, creativity, and teamwork.</p>

        <h3>Our History</h3>
        <p> we started as a small team with big ideas. Today, we’ve grown into a recognized brand in our field.</p>

      </div>
      <div class="right-column">
         <h3>Meet the Team</h3>
        <p>We are a passionate group of professionals dedicated to achieving excellence in everything we do.</p>
        <ul>
          <li>mukeshbhai parmar- main designer and owner</li>
          <li>Rutvik parmar - Lead Developer, Marketing Manager</li>
          <li>email:Dharahandicraft0657@mail.com</li>
          <li>mo:9998456647</li>
          <li>mo:9978456647</li>
        </ul>
      </div>
      <div style="clear: both;"></div>
    </section>

    <footer>
      <p>&copy; Dhara Handicraft</p>
    </footer>
  </div>

</body>
</html>
