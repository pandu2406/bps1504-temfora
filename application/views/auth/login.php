<body class="hold-transition">
    <div class="login-page">
        <div class="place">
            <div class="logo-place">
            </div>
            <div class="login-card shadow">
                <div class="row">
                    <div class="col-md-5">
                        <div class="login-left">
                            <div class="logo text-center">
                                <i class="far fa-envelope-open" style="font-size: 50px;"></i>
                                <br></br>
                                <h1 class="sikoko mt-1 m-0"><b>TemFoRa</b></h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="login-right text-center">
                            <h1>Log In </h1>
                            <form action="<?php echo base_url('Auth') ?>" method="post">
                                <div class="input-group mt-3">
                                    <span class="input-group-text"><i class="far fa-user"></i></span>
                                    <input type="text" class="form-control" id="username" placeholder="Username" name="username" value="<?= set_value('username'); ?>">
                                </div>
                                <div class="mb-3">
                                    <?= form_error('username', '<small class="text-danger pl-3">', '</small'); ?>
                                </div>
                                <div class="input-group mt-3">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" value="" oninvalid="validateForm()">
                                    <span class="input-group-text" style="cursor: pointer;" onclick="password_show_hide();">
                                        <i class="fa fa-eye-slash" style="color: #8f959e" id="togglePassword"></i>
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <?= form_error('password', '<small class="text-danger pl-3 mb-3">', '</small'); ?>
                                </div>
                                <div class="d-grid gap-2 pt-2">
                                    <button type="submit" class="btn btn-login rounded-3 text-white">Masuk</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->session->flashdata('notif_update') ?>
        </div>
        <!-- /.login-card-body -->
    </div>
    <!-- /.login-box -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const toggle = document.querySelector('#togglePassword');

        togglePassword.addEventListener('click', function(e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            if (toggle.getAttribute('class') === 'fa fa-eye-slash') {
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            } else {
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            }
        });
    </script>

    <footer class="main-footer" style="font-size: 11px; text-align: center; margin-left: 0;">
        <strong>Copyright &copy; 2023 <a id="footer_link" href="http://batangharikab.bps.go.id" target="_blank">BPS Kab. Batang Hari</a>.</strong> All rights
        reserved.
    </footer>
</body>

</html>