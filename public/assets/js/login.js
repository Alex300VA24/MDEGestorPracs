document.addEventListener('DOMContentLoaded', function() {
    var formLogin = document.getElementById('formLogin');
    var formValidarCUI = document.getElementById('validarCUIForm');
    var modalCUI = document.getElementById('modalValidarCUI');
    var btnCancelarCUI = document.getElementById('btnCancelarCUI');
    var btnLogin = document.getElementById('btnLogin');
    var overlay = document.getElementById('loadingOverlay');
    var loadingText = document.getElementById('loadingText');
    var loadingTimer = null;
    var loadingVisible = false;

    function scheduleLoading(msg) {
        cancelLoading();
        loadingTimer = setTimeout(function() {
            loadingTimer = null;
            if (loadingText) loadingText.textContent = msg || 'Cargando...';
            if (overlay) {
                overlay.classList.remove('is-hiding');
                overlay.style.display = 'flex';
                loadingVisible = true;
            }
        }, 300);
    }

    function setLoadingText(msg) {
        if (loadingText) loadingText.textContent = msg;
    }

    function cancelLoading() {
        if (loadingTimer) {
            clearTimeout(loadingTimer);
            loadingTimer = null;
        }
        if (!loadingVisible) return;
        if (!overlay || overlay.style.display === 'none') {
            loadingVisible = false;
            return;
        }
        overlay.classList.add('is-hiding');
        var done = false;
        function hide() {
            if (done) return;
            done = true;
            overlay.style.display = 'none';
            overlay.classList.remove('is-hiding');
            loadingVisible = false;
        }
        overlay.addEventListener('animationend', function handler() {
            overlay.removeEventListener('animationend', handler);
            hide();
        });
        setTimeout(hide, 350);
    }

    function forceShowLoading(msg) {
        if (loadingTimer) {
            clearTimeout(loadingTimer);
            loadingTimer = null;
        }
        if (loadingText) loadingText.textContent = msg || 'Cargando...';
        if (overlay) {
            overlay.classList.remove('is-hiding');
            overlay.style.display = 'flex';
            loadingVisible = true;
        }
    }

    formLogin.addEventListener('submit', async function(e) {
        e.preventDefault();
        var nombreUsuario = document.getElementById('username').value;
        var password = document.getElementById('password').value;

        try {
            btnLogin.disabled = true;
            btnLogin.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ingresando...';
            scheduleLoading('Verificando credenciales...');

            var response = await api.login(nombreUsuario, password);

            if (response.success && response.data.requireCUI) {
                cancelLoading();
                modalCUI.style.display = 'block';
                sessionStorage.setItem('usuarioID', response.data.usuarioID);
                document.getElementById('cui').focus();
            }
        } catch (error) {
            cancelLoading();
            mostrarAlerta({tipo:'error', titulo: 'Error', mensaje:error.message });
            btnLogin.disabled = false;
            btnLogin.innerHTML = '<i class="fas fa-sign-in-alt"></i> Ingresar';
        }
    });

    formValidarCUI.addEventListener('submit', async function(e) {
        e.preventDefault();

        var cui = document.getElementById('cui').value;
        if (!cui || cui.length < 1) {
            mostrarAlerta({tipo:'warning', mensaje:'Por favor ingrese un CUI válido'});
            return;
        }

        try {
            var btnConfirmar = document.getElementById('btnConfirmarCUI');
            btnConfirmar.disabled = true;
            btnConfirmar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Validando...';
            scheduleLoading('Validando código CUI...');

            var usuarioID = sessionStorage.getItem('usuarioID');
            var response = await api.validarCUI(usuarioID, cui);
            if (response.success) {

                if (response.data && response.data.area) {
                    sessionStorage.setItem('areaID', response.data.area.areaID);
                    sessionStorage.setItem('nombreArea', response.data.area.nombreArea);
                }

                if (response.data && response.data.usuarioID) {
                    sessionStorage.setItem('usuarioID', response.data.usuarioID);
                }
                if (response.data && response.data.cargoID) {
                    sessionStorage.setItem('cargoID', response.data.cargoID);
                }
                if (response.data && response.data.nombreCargo) {
                    sessionStorage.setItem('nombreCargo', response.data.nombreCargo);
                }

                forceShowLoading('Acceso concedido. Redirigiendo...');
                localStorage.removeItem('currentPage');

                setTimeout(function() {
                    window.location.href = 'dashboard';
                }, 600);
            }
        } catch (error) {
            cancelLoading();
            mostrarAlerta({tipo:'error', titulo: 'Error', mensaje:error.message });
            var btnConfirmar = document.getElementById('btnConfirmarCUI');
            btnConfirmar.disabled = false;
            btnConfirmar.innerHTML = 'Confirmar';
        }
    });

    if (btnCancelarCUI) {
        btnCancelarCUI.addEventListener('click', function() {
            if (modalCUI) {
                modalCUI.style.display = 'none';
            }
            sessionStorage.clear();
            btnLogin.disabled = false;
            btnLogin.innerHTML = '<i class="fas fa-sign-in-alt"></i> Ingresar';
        });
    }
});
