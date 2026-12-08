<!doctype html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>AKKHOR | Login</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/main.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="css/all.min.css">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="fonts/flaticon.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="css/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <style>
        .login-page-content .login-box .login-form .form-group .password-input-wrap {
            position: relative;
        }
        .login-page-content .login-box .login-form .form-group .password-input-wrap > input.form-control {
            height: 50px;
            padding-right: 45px;
        }
        .login-page-content .login-box .login-form .form-group .toggle-password-btn {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #9f9f9f;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            z-index: 2;
        }
        .login-page-content .login-box .login-form .form-group .toggle-password-btn:hover {
            color: #042954;
        }
        .login-page-content .login-box .login-form .form-group .toggle-password-btn:focus {
            outline: none;
        }
        .login-page-content .login-box .login-form .form-group .toggle-password-btn i {
            position: static !important;
            top: auto !important;
            right: auto !important;
            color: inherit !important;
            font-size: 16px;
        }
    </style>
    <!-- Modernize js -->
    <script src="js/modernizr-3.6.0.min.js"></script>
</head>

<body>
    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here --> 
    <!-- Login Page Start Here -->
    <div class="login-page-wrap">
        <div class="login-page-content">
            <div class="login-box ">
                <div class="item-logo">
                    <img src="{{ asset('img/logo-leskool.png') }}" alt="LESKOOL" style="max-height: 56px; width: auto;">
                </div>
                <form action="{{ route('login') }}" method="POST" class="login-form ">
                    @csrf
                    <div class="form-group">
                        <label>Email ou Matricule</label>
                        <input type="text" placeholder="Entrez votre email ou matricule" class="form-control" name="identity" required>
                        <i class="far fa-user"></i>
                        @error('identity')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <div class="password-input-wrap">
                            <input type="password" id="login-password" placeholder="Enter password" class="form-control" name="password" required>
                            <button type="button" id="toggle-login-password" class="toggle-password-btn" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                <i class="far fa-eye" id="toggle-login-password-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember-me">
                            <label for="remember-me" class="form-check-label">Se souvenir de moi</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="forgot-btn">Mot de passe oublié ?</a>
                    </div>
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div class="form-group">
                        <button type="submit" class="login-btn">Se connecter</button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
    <!-- Login Page End Here -->
    <!-- jquery-->
    <script src="js/jquery-3.3.1.min.js"></script>
    <!-- Plugins js -->
    <script src="js/plugins.js"></script>
    <!-- Popper js -->
    <script src="js/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Scroll Up Js -->
    <script src="js/jquery.scrollUp.min.js"></script>
    <!-- Custom Js -->
    <script src="js/main.js"></script>
    <script>
        (function () {
            var toggleBtn = document.getElementById('toggle-login-password');
            var passwordInput = document.getElementById('login-password');
            var toggleIcon = document.getElementById('toggle-login-password-icon');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    var isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';

                    if (isHidden) {
                        toggleIcon.classList.remove('fa-eye');
                        toggleIcon.classList.add('fa-eye-slash');
                        toggleBtn.setAttribute('aria-label', 'Masquer le mot de passe');
                        toggleBtn.setAttribute('title', 'Masquer le mot de passe');
                    } else {
                        toggleIcon.classList.remove('fa-eye-slash');
                        toggleIcon.classList.add('fa-eye');
                        toggleBtn.setAttribute('aria-label', 'Afficher le mot de passe');
                        toggleBtn.setAttribute('title', 'Afficher le mot de passe');
                    }
                });
            }
        })();
    </script>

</body>

</html>