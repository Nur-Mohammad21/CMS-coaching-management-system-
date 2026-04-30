<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modern Email Template</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      font-family: 'Arial', sans-serif;
    }

    .email-container {
      max-width: 600px;
      margin: 20px auto;
      background-color: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Header Section */
    .email-header {
      background: linear-gradient(90deg, #4A90E2, #1E88E5);
      color: #ffffff;
      text-align: center;
      padding: 30px 20px;
    }

    .email-header img {
      max-width: 100px;
      margin-bottom: 10px;
    }

    .email-header h1 {
      margin: 0;
      font-size: 28px;
      font-weight: bold;
    }

    /* Body Section */
    .email-body {
      padding: 30px 20px;
      color: #333333;
      font-size: 16px;
      line-height: 1.6;
    }

    .email-body h2 {
      color: #1E88E5;
      font-size: 22px;
      margin-top: 0;
    }

    .email-body p {
      margin: 0 0 20px;
    }

    .email-body a.email-button {
      display: inline-block;
      padding: 12px 25px;
      background-color: #1E88E5;
      color: #ffffff;
      text-decoration: none;
      border-radius: 30px;
      font-size: 16px;
      font-weight: bold;
    }

    .email-body a.email-button:hover {
      background-color: #0d47a1;
    }

    .email-divider {
      border-bottom: 1px solid #dddddd;
      margin: 30px 0;
    }

    /* Footer Section */
    .email-footer {
      text-align: center;
      padding: 20px;
      background-color: #f4f4f4;
      color: #888888;
      font-size: 12px;
    }

    .email-footer a {
      color: #1E88E5;
      text-decoration: none;
    }

    .email-footer a:hover {
      text-decoration: underline;
    }

    /* Media Queries */
 
  </style>


</head>

<body>

    {{-- {{ dd($data) }} --}}
  {{-- {{ dd($data['course']['slug']) }} --}}

  <div class="email-container">
    <div class="email-header">
      <img src="https://ensiner.com/images/4jfH394mwe6cFlPNWwcVKAJuu8gg3XaqJFbYit4n.png">
      <h1>Welcome to Ensiner</h1>
    </div>

    <!-- Body Section -->
    <div class="email-body">
      <h2>Hello {{   $data['user']['name'] }} ,</h2>
      <p style="text-align: justify !important;">

        Congratulations and welcome to Ensiner for enrolling at <span style="color: green; font-weight: bold;"> {{ $data['course']['title'] }} </span>. We are beyond excited to have you as a part of our vibrant learning community. This is the beginning of an incredible journey, and we’re here to support you every step of the way.
           
      </p>
      
      <a href="https://ensiner.com/student/dashboard" class="email-button">Click here to Get Your Course</a>
     
      <p style="margin-top : 10px;">
        Your potential is limitless, and we’re here to help you unlock it. Welcome aboard—we can’t wait to see all the amazing things you’ll accomplish!
         <br /> Thank you again for choosing <b style="color: #1E88E5;"> Ensiner Educare </b>. 
      </p>
      <p>
        Warm regards,, <br>
       <span style="color: #0d47a1;"> Ensiner Team </span> <br>
        Contact with Us: +8801716-993830 <br>
        Email: [support@ensiner.com] <br>
        "Teach with perfection, inspire with clarity."
      </p>
    </div>


    <div class="email-footer">
      <p>
        You have received this email because you sent an quarry message to Ensiner WebApp.
      </p>
      <p>
        <span style="font-weight: 900;"> Ensiner Educare LTD </span>, Green Road, Dhaka, Bangladesh
      </p>
    </div>

  </div>

  </div>
</body>

</html>
