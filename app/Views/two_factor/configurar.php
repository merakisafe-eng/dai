<!-- C:\xampp\htdocs\dai\app\Views\two_factor\configurar.php -->
<?php
$active_menu = 'dashboard';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-shield-lock"></i> Configurar 2FA
    </h1>
</div>

' . (session()->getFlashdata('success') ? '
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle"></i> ' . session()->getFlashdata('success') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

' . (session()->getFlashdata('error') ? '
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle"></i> ' . session()->getFlashdata('error') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

' . (session()->getFlashdata('info') ? '
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="bi bi-info-circle"></i> ' . session()->getFlashdata('info') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

' . (session()->getFlashdata('backup_codes') ? '
<div class="alert alert-warning" role="alert">
    <h5><i class="bi bi-exclamation-triangle"></i> ¡Guardar códigos de respaldo!</h5>
    <p>Estos códigos te permitirán acceder si pierdes tu dispositivo. Guárdalos en un lugar seguro.</p>
    <div class="row">
        ' . implode('', array_map(function($code) {
            return '<div class="col-md-4"><code class="fs-5">' . $code . '</code></div>';
        }, session()->getFlashdata('backup_codes'))) . '
    </div>
    <div class="mt-3">
        <button class="btn btn-warning" onclick="window.print()">
            <i class="bi bi-printer"></i> Imprimir
        </button>
        <button class="btn btn-secondary" onclick="copyCodes()">
            <i class="bi bi-copy"></i> Copiar
        </button>
    </div>
</div>

<script>
function copyCodes() {
    const codes = document.querySelectorAll("code");
    let text = "";
    codes.forEach(c => text += c.textContent + "\\n");
    navigator.clipboard.writeText(text).then(() => {
        alert("Códigos copiados al portapapeles");
    });
}
</script>
' : '') . '

' . (session()->getFlashdata('secret') ? '
<div class="card card-shadow mb-4">
    <div class="card-body">
        <h5>Configurar Google Authenticator</h5>
        <p>1. Instala Google Authenticator en tu teléfono</p>
        <p>2. Escanea el siguiente código QR o introduce la clave manualmente</p>
        <div class="text-center my-3">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=otpauth://totp/Sistema?secret=' . session()->getFlashdata('secret') . '" alt="QR Code">
        </div>
        <p><strong>Clave secreta:</strong> <code>' . session()->getFlashdata('secret') . '</code></p>
        <p>3. Introduce el código de 6 dígitos para verificar</p>
        <form action="' . base_url('two-factor/procesar-verificacion') . '" method="post" class="row g-3">
            ' . csrf_field() . '
            <div class="col-auto">
                <input type="text" name="codigo" class="form-control" placeholder="Código 6 dígitos" maxlength="6" required>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Verificar</button>
            </div>
        </form>
    </div>
</div>
' : '') . '

<div class="card card-shadow">
    <div class="card-body">
        ' . ($two_factor_enabled ? '
        <div class="alert alert-success">
            <i class="bi bi-shield-check"></i> <strong>2FA habilitado</strong>
            <p class="mb-0">Tu cuenta está protegida con autenticación de dos factores.</p>
        </div>
        <form action="' . base_url('two-factor/deshabilitar') . '" method="post" onsubmit="return confirm(\'¿Estás seguro de deshabilitar 2FA?\')">
            ' . csrf_field() . '
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-shield-slash"></i> Deshabilitar 2FA
            </button>
        </form>
        ' : '
        <div class="alert alert-warning">
            <i class="bi bi-shield-exclamation"></i> <strong>2FA deshabilitado</strong>
            <p class="mb-0">Tu cuenta no tiene autenticación de dos factores.</p>
        </div>
        <form action="' . base_url('two-factor/habilitar') . '" method="post" onsubmit="return confirm(\'¿Estás seguro de habilitar 2FA? Asegúrate de tener Google Authenticator instalado.\')">
            ' . csrf_field() . '
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-shield-lock"></i> Habilitar 2FA
            </button>
        </form>
        ') . '
    </div>
</div>

' . ($two_factor_enabled ? '
<div class="card card-shadow mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-key"></i> Verificar 2FA</h5>
    </div>
    <div class="card-body">
        <p>Prueba tu configuración de 2FA con un código de Google Authenticator o código de respaldo.</p>
        <form action="' . base_url('two-factor/procesar-verificacion') . '" method="post" class="row g-3">
            ' . csrf_field() . '
            <div class="col-md-4">
                <input type="text" name="codigo" class="form-control" placeholder="Código 6 dígitos" maxlength="6" required>
            </div>
            <div class="col-md-3">
                <select name="tipo" class="form-select">
                    <option value="app">Google Authenticator</option>
                    <option value="backup">Código de respaldo</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Verificar
                </button>
            </div>
        </form>
    </div>
</div>
' : '') . '
';

echo view('layouts/main', [
    'title' => 'Configurar 2FA',
    'active_menu' => 'dashboard',
    'content' => $content
]);
?>