<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <style>
      h2 {
      color: black;
       text-align: center;
    }

    div {
      color: #888888;             
      line-height: 1.6;
    }

    .bold {
      font-weight: bold;         
    }

    a.button {
      display: inline-block;
      padding: 10px 20px;
      margin: 20px 0;
      background-color: #1a73e8;   
      color: #ffffff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }

    a.button:hover {
      background-color: #155ab6;
    }

    p {
      margin: 10px 0;
    }
  </style>
</head>
<body>
  <h2>Welcome To Insta App!</h2>
  <div>
  <p class="bold">Hello {{ $name }}!</p>
  <p>Thank you for setting up to Insta App. We're excited to have you on board!</p>
  <p>To get started, please confirm your email address by clicking the button below:</p>
    
  <a href="{{ $app_url }}" class="button">Confirm Email Address</a>
    
  <p>Best regards,</p>
  <p>Kredo Team</p>

  <p>If you did not sign up for this account, you can ignore this email.</p>
  </div>
</body>
</html>
