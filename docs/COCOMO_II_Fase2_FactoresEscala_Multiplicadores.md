# COCOMO II - Fase 2: Factores de Escala y Multiplicadores
## Proyecto: MDEGestorPracs (Sistema de Gestion de Practicantes)

**Fecha de Evaluacion:** Junio 2026  
**Modelo Utilizado:** COCOMO II Post-Architecture  
**Constante Base:** B = 0.91

---

## 1. SEMANA 8: Determinacion de los Factores de Escala (Wj)

Los factores de escala determinan el exponente E del modelo COCOMO II, el cual captura los efectos de economias/diseconomias de escala.

### 1.1 Tabla de Factores de Escala

| # | Factor | Sigla | Descripcion | Calificacion | Valor (Wj) |
|---|--------|-------|-------------|--------------|------------|
| 1 | Precedentedness | PREC | Grado de familiaridad con proyectos similares | **High** | 2.48 |
| 2 | Development Flexibility | FLEX | Flexibilidad en el proceso de desarrollo | **High** | 2.03 |
| 3 | Architecture/Risk Resolution | RESL | Resolucion temprana de arquitectura y riesgos | **Nominal** | 4.24 |
| 4 | Team Cohesion | TEAM | Cohesion y trabajo en equipo | **Very High** | 1.10 |
| 5 | Process Maturity | PMAT | Madurez de los procesos de la organizacion | **Low** | 6.24 |

### 1.2 Justificacion de Calificaciones

#### PREC - Precedentedness: **High (2.48)**
- **Justificacion:** El proyecto MDEGestorPracs es un sistema de gestion de practicantes similar a otros sistemas de gestion de recursos humanos o administrativos previamente desarrollados. La arquitectura MVC personalizada sigue patrones conocidos. Sin embargo, no es identico a proyectos anteriores, por lo que se califica como "High" en lugar de "Very High".

#### FLEX - Development Flexibility: **High (2.03)**
- **Justificacion:** Los requisitos del sistema estan bien definidos (gestion de practicantes, asistencias, solicitudes, reportes). El equipo tiene flexibilidad para elegir implementaciones tecnicas dentro del framework personalizado, pero existen restricciones por la integracion con SQL Server y la generacion de documentos PDF/Excel/Word.

#### RESL - Architecture/Risk Resolution: **Nominal (4.24)**
- **Justificacion:** La arquitectura MVC esta definida con componentes claros (controllers, services, repositories, models). Sin embargo, existen riesgos tecnicos como la integracion con SQL Server, manejo de documentos binarios, y seguridad (Argon2id, CSRF). Se realizo alguna mitigacion de riesgos pero no de forma exhaustiva.

#### TEAM - Team Cohesion: **Very High (1.10)**
- **Justificacion:** El proyecto parece ser desarrollado por un equipo pequeno y cohesionado. La estructura de codigo es consistente, hay contratos (interfaces) bien definidos, y el patron Repository/Service facilita la colaboracion. Comunicacion efectiva entre componentes del sistema.

#### PMAT - Process Maturity: **Low (6.24)**
- **Justificacion:** El proyecto tiene procesos definidos (estructura MVC, tests PHPUnit, documentacion), pero no sigue un marco de madurez de procesos certificado como CMMI. No hay evidencia de procesos de mejora continua documentados ni metricas de proceso formales.

### 1.3 Calculo del Exponente E

`
Formula: E = B + 0.01 x Suma(wj)
Donde: B = 0.91 (constante COCOMO II)

Calculo:
E = 0.91 + 0.01 x (2.48 + 2.03 + 4.24 + 1.10 + 6.24)
E = 0.91 + 0.01 x 16.09
E = 0.91 + 0.1609
E = 1.0709
`

**Resultado: E = 1.0709**

> **Interpretacion:** Un valor de E > 1.0 indica que existen algunas diseconomias de escala, lo cual es normal para proyectos con integraciones complejas y procesos no maduros.

---

## 2. SEMANA 9: Evaluacion de los Cost Drivers (EM)

Los 17 multiplicadores de esfuerzo (Effort Multipliers) ajustan el esfuerzo nominal segun las caracteristicas especificas del proyecto.

### 2.1 Categoria: PRODUCTO

| # | Driver | Sigla | Descripcion | Calificacion | EM | Justificacion |
|---|--------|-------|-------------|--------------|-----|---------------|
| 1 | Required Software Reliability | RELY | Fiabilidad requerida del software | **High** | 1.10 | Sistema maneja datos sensibles de practicantes (DNI, CUI, asistencia). Fallas pueden causar problemas legales o administrativos. |
| 2 | Database Size | DATA | Tamano relativo de la base de datos | **High** | 1.14 | 12+ tablas en SQL Server, datos de practicantes, solicitudes, asistencias, documentos binarios (varbinary max). |
| 3 | Product Complexity | CPLX | Complejidad funcional del producto | **Nominal** | 1.00 | Operaciones CRUD estandar, generacion de reportes y documentos. No es un sistema de tiempo real ni embebido. |
| 4 | Developed for Reusability | RUSE | Grado de reusabilidad requerida | **Nominal** | 1.00 | Componentes reutilizables (BaseRepository, BaseService) pero no es el objetivo principal del proyecto. |
| 5 | Documentation Match | DOCU | Adecuacion de la documentacion | **Nominal** | 1.00 | Manuales de uso, seguridad y testeo disponibles. Documentacion adecuada para el tamano del proyecto. |

### 2.2 Categoria: PLATAFORMA

| # | Driver | Sigla | Descripcion | Calificacion | EM | Justificacion |
|---|--------|-------|-------------|--------------|-----|---------------|
| 6 | Execution Time Constraint | TIME | Restriccion de tiempo de ejecucion | **Nominal** | 1.00 | Sin requisitos de tiempo real. Operaciones web asincronas estandar. |
| 7 | Main Storage Constraint | STOR | Restriccion de almacenamiento principal | **Nominal** | 1.00 | SQL Server con almacenamiento adecuado. Sin restricciones de memoria significativas. |
| 8 | Platform Volatility | PVOL | Volatilidad de la plataforma | **Low** | 0.90 | PHP 7.4, SQL Server, tecnologias maduras y estables. Pocos cambios de plataforma esperados. |

### 2.3 Categoria: PERSONAL

| # | Driver | Sigla | Descripcion | Calificacion | EM | Justificacion |
|---|--------|-------|-------------|--------------|-----|---------------|
| 9 | Analyst Capability | ACAP | Capacidad del analista/diseno | **High** | 0.88 | Arquitectura MVC bien estructurada, uso de patrones de diseno (Repository, Service, DI Container). |
| 10 | Programmer Capability | PCAP | Capacidad de los programadores | **High** | 0.86 | Codigo limpio, uso de interfaces (27 contratos), middleware, seguridad implementada correctamente. |
| 11 | Personnel Continuity | PCON | Continuidad del personal | **Nominal** | 1.00 | Equipo estable durante el ciclo de desarrollo. Sin rotacion significativa. |
| 12 | Application Experience | AEXP | Experiencia en el dominio de aplicacion | **High** | 0.88 | Conocimiento del dominio de gestion de practicantes y procesos administrativos. |
| 13 | Platform Experience | PEXP | Experiencia en la plataforma | **High** | 0.88 | Experiencia con PHP 7.4, SQL Server, framework MVC personalizado. |
| 14 | Language and Toolset Experience | LTEX | Experiencia con lenguaje y herramientas | **High** | 0.91 | Dominio de PHP, Tailwind CSS, PHPUnit, DomPDF, PhpSpreadsheet, PhpWord. |

### 2.4 Categoria: PROYECTO

| # | Driver | Sigla | Descripcion | Calificacion | EM | Justificacion |
|---|--------|-------|-------------|--------------|-----|---------------|
| 15 | Use of Software Tools | TOOL | Uso de herramientas de desarrollo | **High** | 0.91 | XAMPP, Git, VS Code/PhpStorm, Tailwind CSS, PHPUnit, SweetAlert2. Buen conjunto de herramientas. |
| 16 | Multisite Development | SITE | Desarrollo en multiples sitios | **Extra Low** | 1.59 | Desarrollo en un solo sitio (local/servidor). Sin colaboracion multi-sitio. **Nota:** Este valor penaliza porque COCOMO II espera que el desarrollo multisitio reduzca esfuerzo. |
| 17 | Required Development Schedule | SCED | Calendario de desarrollo requerido | **Nominal** | 1.00 | Sin presion de calendario extremo. Desarrollo a ritmo normal. |

### 2.5 Tabla Resumen de Multiplicadores

| Categoria | Drivers | Promedio EM |
|-----------|---------|-------------|
| Producto | RELY, DATA, CPLX, RUSE, DOCU | 1.048 |
| Plataforma | TIME, STOR, PVOL | 0.967 |
| Personal | ACAP, PCAP, PCON, AEXP, PEXP, LTEX | 0.897 |
| Proyecto | TOOL, SITE, SCED | 1.137 |

### 2.6 Calculo del Effort Adjustment Factor (EAF)

`
EAF = Producto de todos los Effort Multipliers

EAF = RELY x DATA x CPLX x RUSE x DOCU x TIME x STOR x PVOL x 
      ACAP x PCAP x PCON x AEXP x PEXP x LTEX x TOOL x SITE x SCED

EAF = 1.10 x 1.14 x 1.00 x 1.00 x 1.00 x 1.00 x 1.00 x 0.90 x 
      0.88 x 0.86 x 1.00 x 0.88 x 0.88 x 0.91 x 0.91 x 1.59 x 1.00

EAF = 0.968
`

**Resultado: EAF = 0.968**

> **Interpretacion:** Un EAF < 1.0 indica que el esfuerzo total sera ligeramente menor que el esfuerzo nominal, lo cual es positivo. Los factores de personal (alta capacidad) y plataforma (estable) compensan la penalizacion del desarrollo en un solo sitio.

---

## 3. RESUMEN DE RESULTADOS

### 3.1 Formula COCOMO II Post-Architecture

`
Esfuerzo (PM) = A x (KSLOC)^E x EAF

Donde:
- A = 2.94 (constante de calibracion COCOMO II)
- KSLOC = Tamano del codigo en miles de lineas
- E = 1.0709 (exponente calculado)
- EAF = 0.968 (factor de ajuste de esfuerzo)
`

### 3.2 Valores Calculados

| Parametro | Valor | Descripcion |
|-----------|-------|-------------|
| **B** | 0.91 | Constante base del exponente |
| **Suma(wj)** | 16.09 | Suma de factores de escala |
| **E** | 1.0709 | Exponente de escala |
| **EAF** | 0.968 | Factor de ajuste de esfuerzo |

### 3.3 Clasificacion del Proyecto

| Aspecto | Evaluacion |
|---------|------------|
| **Familiaridad** | Alta - Proyecto similar a otros sistemas de gestion |
| **Complejidad** | Media - Operaciones estandar con integraciones especificas |
| **Riesgo** | Medio - Riesgos tecnicos mitigados parcialmente |
| **Equipo** | Alto rendimiento - Equipo cohesionado y capacitado |
| **Procesos** | En desarrollo - Procesos definidos pero no certificados |

---

## 4. PROXIMOS PASOS

Para completar la estimacion COCOMO II, se necesita:

1. **Determinar el tamano del proyecto (KSLOC)**
   - Contar lineas de codigo fuente
   - O usar Function Points como alternativa

2. **Calcular el esfuerzo nominal**
   `
   PM_nominal = 2.94 x (KSLOC)^1.0709
   `

3. **Aplicar el EAF**
   `
   PM_ajustado = PM_nominal x 0.968
   `

4. **Calcular el cronograma (TDEV)**
   `
   TDEV = 3.67 x (PM_ajustado)^0.28 + 0.2 x (E - 0.91)
   `

5. **Determinar el personal promedio**
   `
   Personal = PM_ajustado / TDEV
   `

---

## 5. REFERENCIAS

- Boehm, B. et al. (2000). *Software Cost Estimation with COCOMO II*. Prentice Hall.
- COCOMO II Model Definition Manual, Version 2.1. USC Center for Software Engineering.
- DataCamp Tutorial: COCOMO Model (2026).
- GeeksforGeeks: Early Design Model COCOMO-II.

---

**Documento generado para el proyecto MDEGestorPracs**  
**Metodologia: COCOMO II Post-Architecture Model**
