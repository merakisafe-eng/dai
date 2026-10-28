<!-- C:\xampp\htdocs\dai\app\Views\two_factor\verificar.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar 2FA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .verification-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .code-input {
            font-size: 2rem;
            letter-spacing: 10px;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            font-weight: bold;
        }
        .code-input:focus {
            border-color: #764ba2;
            box-shadow: 0 0 0 0.2rem rgba(118, 75, 162, 0.25);
        }
        .backup-section {
            display: none;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="verification-card">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock display-1 text-primary"></i>
                        <h2 class="mt-3">Verificación 2FA</h2>
                        <p class="text-muted">Ingresa el código de 6 dígitos de Google Authenticator</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('info')): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> <?= session()->getFlashdata('info') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('two-factor/procesar-verificacion') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Código de 6 dígitos</label>
                            <input type="text" name="codigo" class="form-control code-input" 
                                   placeholder="000000" maxlength="6" required autofocus>
                            <input type="hidden" name="tipo" value="app">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-check-circle"></i> Verificar
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="text-muted">¿Perdiste tu dispositivo?</p>
                        <button class="btn btn-outline-secondary" onclick="mostrarBackup()">
                            <i class="bi bi-key"></i> Usar código de respaldo
                        </button>
                    </div>

                    <div id="backupSection" class="backup-section">
                        <form action="<?= base_url('two-factor/procesar-verificacion') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Código de respaldo</label>
                                <input type="text" name="codigo" class="form-control" 
                                       placeholder="XXXX-XXXX-XXXX" required>
                                <input type="hidden" name="tipo" value="backup">
                            </div>
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-key"></i> Verificar con código de respaldo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function mostrarBackup() {
            var section = document.getElementById('backupSection');
            if (section.style.display === 'none' || section.style.display === '') {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        }

        // Auto-format para código de 6 dígitos
        document.querySelector('.code-input').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 6) {
                this.style.borderColor = '#28a745';
            } else {
                this.style.borderColor = '#e0e0e0';
            }
        });
    </script>
</body>
</html>