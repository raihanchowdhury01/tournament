<x-guest-layout>

    <style>
        .register-wrapper {
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 10%, rgba(139, 92, 246, .17), transparent 35%),
                radial-gradient(circle at 90% 90%, rgba(34, 197, 94, .10), transparent 35%),
                #080d1a;
            padding: 45px 16px;
            color: #f8fafc;
        }

        .register-container {
            width: 100%;
            max-width: 850px;
            margin: auto;
        }

        .register-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .register-logo {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            border-radius: 17px;
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            font-size: 29px;
            font-weight: 900;
            box-shadow: 0 8px 30px rgba(139, 92, 246, .3);
        }

        .register-brand h1 {
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .register-brand h1 span {
            color: #a78bfa;
        }

        .register-brand p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 6px;
        }

        .register-card {
            background: #111a2d;
            border: 1px solid #26334d;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .form-heading h2 {
            font-size: 25px;
            font-weight: 800;
        }

        .form-heading p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 6px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #c4b5fd;
            font-size: 14px;
            font-weight: 800;
            margin: 27px 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #26334d;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        .section-number {
            width: 27px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(139, 92, 246, .15);
            border-radius: 8px;
            color: #a78bfa;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            min-width: 0;
            margin-bottom: 2px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 9px;
        }

        .required {
            color: #fb7185;
        }

        .form-input,
        .form-select {
            width: 100%;
            height: 48px;
            background: #0b1222;
            border: 1px solid #2c3a54;
            border-radius: 10px;
            padding: 0 13px;
            color: #f8fafc;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-input:focus,
        .form-select:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
        }

        .form-input::placeholder {
            color: #64748b;
        }

        .form-select option {
            background: #111a2d;
            color: white;
        }

        .password-wrapper {
            position: relative;
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #a78bfa;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .field-error {
            color: #fb7185;
            font-size: 12px;
            margin-top: 7px;
        }

        /* Avatar */
        .avatar-box {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            background: #0b1222;
            border: 1px dashed #45516d;
            border-radius: 12px;
        }

        .avatar-preview {
            width: 85px;
            height: 85px;
            flex-shrink: 0;
            border-radius: 50%;
            border: 3px solid #8b5cf6;
            background: #182239;
            object-fit: cover;
        }

        .avatar-upload {
            width: 100%;
            color: #94a3b8;
            font-size: 12px;
        }

        .avatar-upload input {
            width: 100%;
            margin-top: 12px;
            font-size: 12px;
            color: #cbd5e1;
        }

        .avatar-upload input::file-selector-button {
            background: #29344d;
            border: none;
            color: white;
            padding: 9px 12px;
            border-radius: 7px;
            cursor: pointer;
            margin-right: 10px;
        }

        .form-note {
            color: #64748b;
            font-size: 11px;
            margin-top: 8px;
        }

        /* Button */
        .register-button {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
            margin-top: 28px;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, .3);
        }

        .login-link {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin-top: 23px;
        }

        .login-link a {
            color: #a78bfa;
            font-weight: 700;
            text-decoration: none;
        }

        .security-note {
            text-align: center;
            color: #64748b;
            font-size: 11px;
            margin-top: 20px;
        }

        @media(max-width:600px) {
            .register-card {
                padding: 24px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .register-brand h1 {
                font-size: 23px;
            }

            .form-heading h2 {
                font-size: 22px;
            }

            .avatar-box {
                align-items: flex-start;
                gap: 13px;
            }

            .avatar-preview {
                width: 70px;
                height: 70px;
            }
        }
    </style>

    <div class="register-wrapper">

        <div class="register-container">

            <!-- Brand -->
            <div class="register-brand">

                <div class="register-logo">R</div>

                <h1>RFF <span>TOURNAMENT</span></h1>

                <p>Join the battlefield. Compete. Win.</p>

            </div>

            <!-- Registration Card -->
            <div class="register-card">

                <div class="form-heading">
                    <h2>Create Your Account</h2>
                    <p>Complete your player information to join our tournaments.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- SECTION 01: ACCOUNT INFORMATION -->
                    <div class="section-title">
                        <span class="section-number">01</span>
                        ACCOUNT INFORMATION
                    </div>

                    <div class="form-grid">

                        <!-- Name -->
                        <div class="form-group">

                            <label for="name" class="form-label">
                                Full Name <span class="required">*</span>
                            </label>

                            <input type="text" id="name" name="name" class="form-input"
                                value="{{ old('name') }}" placeholder="Enter your full name" required
                                autocomplete="name">

                            @error('name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Email -->
                        <div class="form-group">

                            <label for="email" class="form-label">
                                Email Address <span class="required">*</span>
                            </label>

                            <input type="email" id="email" name="email" class="form-input"
                                value="{{ old('email') }}" placeholder="example@gmail.com" required
                                autocomplete="username">

                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Phone -->
                        <div class="form-group">

                            <label for="phone" class="form-label">
                                Phone Number <span class="required">*</span>
                            </label>

                            <input type="tel" id="phone" name="phone" class="form-input"
                                value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required autocomplete="tel">

                            @error('phone')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Password -->
                        <div class="form-group">

                            <label for="password" class="form-label">
                                Password <span class="required">*</span>
                            </label>

                            <div class="password-wrapper">

                                <input type="password" id="password" name="password" class="form-input password-input"
                                    placeholder="Create a password" required autocomplete="new-password">

                                <button type="button" class="toggle-password"
                                    onclick="togglePassword('password',this)">
                                    SHOW
                                </button>

                            </div>

                            @error('password')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">

                            <label for="password_confirmation" class="form-label">
                                Confirm Password <span class="required">*</span>
                            </label>

                            <div class="password-wrapper">

                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-input password-input" placeholder="Confirm your password" required
                                    autocomplete="new-password">

                                <button type="button" class="toggle-password"
                                    onclick="togglePassword('password_confirmation',this)">
                                    SHOW
                                </button>

                            </div>

                            @error('password_confirmation')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                    <!-- SECTION 02: GAMER INFORMATION -->
                    <div class="section-title">
                        <span class="section-number">02</span>
                        GAMER INFORMATION
                    </div>

                    <div class="form-grid">

                        <!-- In Game Name -->
                        <div class="form-group">

                            <label for="in_game_name" class="form-label">
                                In-Game Name <span class="required">*</span>
                            </label>

                            <input type="text" id="in_game_name" name="in_game_name" class="form-input"
                                value="{{ old('in_game_name') }}" placeholder="Your Free Fire name" required>

                            @error('in_game_name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Player UID -->
                        <div class="form-group">

                            <label for="player_uid" class="form-label">
                                Free Fire Player UID <span class="required">*</span>
                            </label>

                            <input type="text" id="player_uid" name="player_uid" class="form-input"
                                value="{{ old('player_uid') }}" placeholder="Enter your player UID" required>

                            @error('player_uid')
                                <p class="field-error">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                    <!-- SECTION 03: PROFILE PHOTO -->
                    <div class="section-title">
                        <span class="section-number">03</span>
                        PROFILE INFORMATION
                    </div>

                    <div class="form-group">

                        <label for="avatar" class="form-label">
                            Profile Avatar
                        </label>

                        <div class="avatar-box">

                            <img src="https://placehold.co/100x100/182239/a78bfa?text=USER" id="avatarPreview"
                                class="avatar-preview" alt="Avatar Preview">

                            <div class="avatar-upload">

                                <strong>Upload Your Profile Picture</strong>

                                <p class="form-note">
                                    JPG, JPEG, PNG or WEBP. Maximum 2MB.
                                </p>

                                <input type="file" id="avatar" name="avatar"
                                    accept="image/jpeg,image/png,image/webp" onchange="previewAvatar(event)">

                            </div>

                        </div>

                        @error('avatar')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Submit -->
                    <button type="submit" class="register-button">
                        CREATE MY ACCOUNT →
                    </button>

                </form>

                <!-- Login -->
                <div class="login-link">
                    Already have an account?
                    <a href="{{ route('login') }}">Login Now</a>
                </div>

            </div>

            <div class="security-note">
                Secure Registration · RFF Tournament Platform
            </div>

        </div>

    </div>

    <!-- JavaScript -->
    <script>
        // Password Show / Hide
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'HIDE';
            } else {
                input.type = 'password';
                button.textContent = 'SHOW';
            }

        }

        // Avatar Preview
        function previewAvatar(event) {

            const file = event.target.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');
                event.target.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must not exceed 2MB.');
                event.target.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            };

            reader.readAsDataURL(file);

        }
    </script>

</x-guest-layout>
