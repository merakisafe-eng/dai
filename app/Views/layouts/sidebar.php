<!-- C:\xampp\htdocs\dai\app\Views\layouts\sidebar.php -->
<div class="col-md-2 d-md-block sidebar">
    <div class="pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'dashboard' ? 'active' : '' ?>" 
                   href="<?= base_url('dashboard') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'usuarios' ? 'active' : '' ?>" 
                   href="<?= base_url('usuarios') ?>">
                    <i class="bi bi-people"></i> Usuarios
                </a>
            </li> 
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'roles' ? 'active' : '' ?>" 
                   href="<?= base_url('roles') ?>">
                    <i class="bi bi-shield"></i> Roles y Permisos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'servidores' ? 'active' : '' ?>" 
                href="<?= base_url('servidores') ?>">
                    <i class="bi bi-person-badge"></i> Servidores
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'normativas' ? 'active' : '' ?>" 
                href="<?= base_url('normativas') ?>">
                    <i class="bi bi-book"></i> Normativas
                </a>
            </li>
            <li class="nav-item">
                  <a class="nav-link <?= $active_menu == 'denuncias' ? 'active' : '' ?>" 
                     href="<?= base_url('denuncias') ?>">
                        <i class="bi bi-file-earmark-text"></i> Denuncias
                  </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'configuracion' ? 'active' : '' ?>" 
                href="<?= base_url('configuracion') ?>">
                    <i class="bi bi-gear"></i> Configuración
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $active_menu == 'logs' ? 'active' : '' ?>" 
                   href="<?= base_url('logs') ?>">
                    <i class="bi bi-clock-history"></i> Logs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="<?= base_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </a>
             </li>
        </ul>
    </div>
</div>