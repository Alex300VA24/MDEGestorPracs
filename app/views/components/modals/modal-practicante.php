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
                            <select id="Carrera" name="Carrera" class="form-input" required>
                                <option value="">Seleccione una carrera...</option>
                                <option value="INGENIERÍA DE SISTEMAS">INGENIERÍA DE SISTEMAS</option>
                                <option value="INGENIERÍA CIVIL">INGENIERÍA CIVIL</option>
                                <option value="INGENIERÍA INDUSTRIAL">INGENIERÍA INDUSTRIAL</option>
                                <option value="ADMINISTRACIÓN">ADMINISTRACIÓN</option>
                                <option value="CONTABILIDAD">CONTABILIDAD</option>
                                <option value="DERECHO">DERECHO</option>
                                <option value="PSICOLOGÍA">PSICOLOGÍA</option>
                                <option value="ENFERMERÍA">ENFERMERÍA</option>
                                <option value="MEDICINA">MEDICINA</option>
                                <option value="ARQUITECTURA">ARQUITECTURA</option>
                                <option value="EDUCACIÓN">EDUCACIÓN</option>
                                <option value="TRABAJO SOCIAL">TRABAJO SOCIAL</option>
                                <option value="OTRA">OTRA (Especificar en observaciones)</option>
                            </select>
                        </div>

                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="Universidad">Universidad</label>
                            <select id="Universidad" name="Universidad" class="form-input" required>
                                <option value="">Seleccione una universidad...</option>
                                <option value="UNIVERSIDAD NACIONAL DE TRUJILLO">UNIVERSIDAD NACIONAL DE TRUJILLO</option>
                                <option value="UNIVERSIDAD PRIVADA ANTENOR ORREGO">UNIVERSIDAD PRIVADA ANTENOR ORREGO</option>
                                <option value="UNIVERSIDAD CÉSAR VALLEJO">UNIVERSIDAD CÉSAR VALLEJO</option>
                                <option value="UNIVERSIDAD PRIVADA DEL NORTE">UNIVERSIDAD PRIVADA DEL NORTE</option>
                                <option value="UNIVERSIDAD CATÓLICA DE TRUJILLO">UNIVERSIDAD CATÓLICA DE TRUJILLO</option>
                                <option value="UNIVERSIDAD ALAS PERUANAS">UNIVERSIDAD ALAS PERUANAS</option>
                                <option value="UNIVERSIDAD SEÑOR DE SIPÁN">UNIVERSIDAD SEÑOR DE SIPÁN</option>
                                <option value="UNIVERSIDAD SAN PEDRO">UNIVERSIDAD SAN PEDRO</option>
                                <option value="SENATI">SENATI</option>
                                <option value="TECSUP">TECSUP</option>
                                <option value="OTRA">OTRA (Especificar en observaciones)</option>
                            </select>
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
                        <button type="button" class="modal-close btn-secondary flex-1">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" id="btnGuardarPracticante" class="btn-success flex-1">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php
}
