<!-- C:\xampp\htdocs\dai\app\Views\two_factor\verificar_layout.php -->
<?php
$active_menu = 'dashboard';
$content = '
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4><i class="bi bi-shield-lock"></i> Verificación 2FA</h4>
            </div>
            <div class="card-body">
                <p class="text-muted text-center">Ingresa el código de 6 dígitos de Google Authenticator</p>

                ' . (session()->getFlashdata('error') ? '
                <div class="alert alert-danger">' . session()->getFlashdata('error') . '</div>' : '') . '

                <form action="' . base_url('two-factor/procesar-verificacion') . '" method="post">
                    ' . csrf_field() . '
                    
                    <div class="mb-3">
                        <label class="form-label">Código de 6 dígitos</label>
                        <input type="text" name="codigo" class="form-control text-center fs-1" 
                               placeholder="000000" maxlength="6" required autofocus>
                        <input type="hidden" name="tipo" value="app">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Verificar
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <button class="btn btn-outline-secondary btn-sm" onclick="mostrarBackup()">
                        <i class="bi bi-key"></i> Usar código de respaldo
                    </button>
                </div>

                <div id="backupSection" style="display: none;" class="mt-3">
                    <form action="' . base_url('two-factor/procesar-verificacion') . '" method="post">
                        ' . csrf_field() . '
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

<script>
function mostrarBackup() {
    var section = document.getElementById("backupSection");
    section.style.display = section.style.display === "none" ? "block" : "none";
}
</script>
';

echo view('layouts/main', [
    'title' => 'Verificar 2FA',
    'active_menu' => 'dashboard',
    'content' => $content
]);
?>