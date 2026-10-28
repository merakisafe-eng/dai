<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .verification-card {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            background: white;
        }
        .code-input {
            font-size: 2rem;
            letter-spacing: 0.5rem;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 1rem;
            transition: all 0.3s;
        }
        .code-input:focus {
            border-color: #f5576c;
            box-shadow: 0 0 0 0.2rem rgba(245, 87, 108, 0.25);
        }
        .btn-verify {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
            padding: 0.8rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 87, 108, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card verification-card p-4">
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="bi bi-shield-check display-1 text-danger"></i>
                        </div>
                        <h3>Verificación de Dos Factores</h3>
                        <p class="text-muted">Ingresa el código de 6 dígitos enviado a tu email</p>
                    </div>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= base_url('auth/procesar-verificacion-2fa') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <input type="text" class="form-control code-input" id="codigo" 
                                   name="codigo" maxlength="6" placeholder="000000" required>
                        </div>
                        
                        <button type="submit" class="btn btn-verify w-100">
                            <i class="bi bi-check-circle"></i> Verificar
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    <p class="text-center text-muted small">
                        <i class="bi bi-clock"></i> El código expira en 5 minutos
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-focus y formato
        document.getElementById('codigo').focus();
        document.getElementById('codigo').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>