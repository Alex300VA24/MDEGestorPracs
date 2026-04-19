-- Tablas para Carreras y Universidades
-- Ejecutar este SQL en la base de datos

-- Tabla Carrera
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[Carrera]') AND type in (N'U'))
BEGIN
    CREATE TABLE [dbo].[Carrera](
        [CarreraID] [int] IDENTITY(1,1) NOT NULL,
        [NombreCarrera] [nvarchar](200) NOT NULL,
        [Activo] [bit] NOT NULL DEFAULT 1,
        [FechaCreacion] [datetime] NOT NULL DEFAULT GETDATE(),
        CONSTRAINT [PK_Carrera] PRIMARY KEY CLUSTERED ([CarreraID] ASC)
    );
END
GO

-- Tabla Universidad
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[Universidad]') AND type in (N'U'))
BEGIN
    CREATE TABLE [dbo].[Universidad](
        [UniversidadID] [int] IDENTITY(1,1) NOT NULL,
        [NombreUniversidad] [nvarchar](200) NOT NULL,
        [Activo] [bit] NOT NULL DEFAULT 1,
        [FechaCreacion] [datetime] NOT NULL DEFAULT GETDATE(),
        CONSTRAINT [PK_Universidad] PRIMARY KEY CLUSTERED ([UniversidadID] ASC)
    );
END
GO

-- Insertar carreras por defecto
IF NOT EXISTS (SELECT * FROM Carrera)
BEGIN
    INSERT INTO Carrera (NombreCarrera) VALUES 
    ('INGENIERÍA DE SISTEMAS'),
    ('INGENIERÍA CIVIL'),
    ('INGENIERÍA INDUSTRIAL'),
    ('ADMINISTRACIÓN'),
    ('CONTABILIDAD'),
    ('DERECHO'),
    ('PSICOLOGÍA'),
    ('ENFERMERÍA'),
    ('MEDICINA'),
    ('ARQUITECTURA'),
    ('EDUCACIÓN'),
    ('TRABAJO SOCIAL'),
    ('INGENIERÍA DE SOFTWARE'),
    ('INGENIERÍA DE REDES'),
    ('CIENCIAS DE LA COMPUTACIÓN'),
    ('OTRA');
END
GO

-- Insertar universidades por defecto
IF NOT EXISTS (SELECT * FROM Universidad)
BEGIN
    INSERT INTO Universidad (NombreUniversidad) VALUES 
    ('UNIVERSIDAD NACIONAL DE TRUJILLO'),
    ('UNIVERSIDAD PRIVADA ANTENOR ORREGO'),
    ('UNIVERSIDAD CÉSAR VALLEJO'),
    ('UNIVERSIDAD PRIVADA DEL NORTE'),
    ('UNIVERSIDAD CATÓLICA DE TRUJILLO'),
    ('UNIVERSIDAD ALAS PERUANAS'),
    ('UNIVERSIDAD SEÑOR DE SIPÁN'),
    ('UNIVERSIDAD SAN PEDRO'),
    ('SENATI'),
    ('TECSUP'),
    ('UNIVERSIDAD DE LIMA'),
    ('UNIVERSIDAD PERUANA CAYETANO HEREDIA'),
    ('OTRA');
END
GO

PRINT 'Tablas Carrera y Universidad creadas correctamente';