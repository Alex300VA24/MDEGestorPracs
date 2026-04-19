<?php
function render_practicante_modal()
{
?>
    <div id="PracticanteModal" class="modal-overlay hidden">
        <div class="modal-content max-w-2xl">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-5 rounded-t-2xl flex justify-between items-center">
                <h3 id="tituloModalPracticante" class="text-white text-lg font-bold flex items-center gap-2">
                    <i class="fas fa-user-plus"></i> Nuevo Practicante
                </h3>
                <button type="button" class="modal-close text-white/80 hover:text-white text-2xl leading-none transition-colors">&times;</button>
            </div>

            <div class="p-6">
                <form id="formPracticante">
                    <input type="hidden" id="practicanteID" name="ID">

                    <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <i class="fas fa-id-card text-indigo-500"></i> Datos Personales
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="form-group md:col-span-1">
                            <label class="form-label" for="DNI">DNI</label>
                            <input type="text" id="DNI" name="DNI" class="form-input" placeholder="Ingrese DNI" required maxlength="8" pattern="\d{8}" title="Ingrese exactamente 8 dígitos">
                        </div>

                        <div class="form-group md:col-span-1">
                            <label class="form-label" for="genero">Género</label>
                            <select id="genero" name="genero" class="form-input" required>
                                <option value="">Seleccione género</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>

                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="Nombres">Nombres</label>
                            <input type="text" id="Nombres" name="Nombres" class="form-input" placeholder="Ingrese nombres" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="ApellidoPaterno">Apellido Paterno</label>
                            <input type="text" id="ApellidoPaterno" name="ApellidoPaterno" class="form-input" placeholder="Ingrese apellido paterno" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="ApellidoMaterno">Apellido Materno</label>
                            <input type="text" id="ApellidoMaterno" name="ApellidoMaterno" class="form-input" placeholder="Ingrese apellido materno" required>
                        </div>
                    </div>

                    <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <i class="fas fa-graduation-cap text-purple-500"></i> Datos Académicos
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="Carrera">Carrera</label>
                            <div class="flex gap-2">
                                <select id="Carrera" name="Carrera" class="form-input flex-1" required>
                                    <option value="">Cargando...</option>
                                </select>
                                <button type="button" id="btnAgregarCarrera" class="btn-secondary px-3" title="Agregar nueva carrera">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="Universidad">Universidad</label>
                            <div class="flex gap-2">
                                <select id="Universidad" name="Universidad" class="form-input flex-1" required>
                                    <option value="">Cargando...</option>
                                </select>
                                <button type="button" id="btnAgregarUniversidad" class="btn-secondary px-3" title="Agregar nueva universidad">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <i class="fas fa-address-book text-emerald-500"></i> Contacto
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="Email">Correo Electrónico</label>
                            <input type="email" id="Email" name="Email" class="form-input" placeholder="Ingrese correo electrónico">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="Telefono">Teléfono</label>
                            <input type="tel" id="Telefono" name="Telefono" class="form-input" placeholder="+51 999999999" required pattern="\+51\s?\d{9}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="Direccion">Dirección</label>
                            <input type="text" id="Direccion" name="Direccion" class="form-input" placeholder="Ingrese dirección" required>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" id="btnGuardarPracticante" class="btn-success flex-1">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para agregar nueva carrera -->
    <div id="NuevaCarreraModal" class="modal-overlay hidden">
        <div class="modal-content max-w-md">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-5 rounded-t-2xl flex justify-between items-center">
                <h3 class="text-white text-lg font-bold flex items-center gap-2">
                    <i class="fas fa-graduation-cap"></i> Nueva Carrera
                </h3>
                <button type="button" class="modal-close text-white/80 hover:text-white text-2xl leading-none">&times;</button>
            </div>
            <div class="p-6">
                <form id="formNuevaCarrera">
                    <div class="form-group mb-4">
                        <label class="form-label" for="nuevaCarrera">Nombre de la Carrera</label>
                        <input type="text" id="nuevaCarrera" name="nombre" class="form-input" placeholder="Ej: Ingeniería de Datos" required>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" id="btnGuardarCarrera" class="btn-success flex-1">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para agregar nueva universidad -->
    <div id="NuevaUniversidadModal" class="modal-overlay hidden">
        <div class="modal-content max-w-md">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-5 rounded-t-2xl flex justify-between items-center">
                <h3 class="text-white text-lg font-bold flex items-center gap-2">
                    <i class="fas fa-university"></i> Nueva Universidad
                </h3>
                <button type="button" class="modal-close text-white/80 hover:text-white text-2xl leading-none">&times;</button>
            </div>
            <div class="p-6">
                <form id="formNuevaUniversidad">
                    <div class="form-group mb-4">
                        <label class="form-label" for="nuevaUniversidad">Nombre de la Universidad</label>
                        <input type="text" id="nuevaUniversidad" name="nombre" class="form-input" placeholder="Ej: Universidad Tecnológica del Perú" required>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" id="btnGuardarUniversidad" class="btn-success flex-1">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php
}
