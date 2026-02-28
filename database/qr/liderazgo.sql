select * from brain_db.variables WHERE herramienta_id = 7

--delete from brain_db.variables WHERE herramienta_id = 7


--1 SATISFACCION PERSONAL
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','SATISFACCION PERSONAL',
    'Tengo un buen equilibrio trabajo/vida',
    'Tengo un buen equilibrio trabajo/vida'
)

INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','SATISFACCION PERSONAL',
    'Trabajo en un ambiente de colaboración y crecimiento',
    'Trabajo en un ambiente de colaboración y crecimiento'
)

INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','SATISFACCION PERSONAL',
    'Integro mis fortalezas y debilidades como base de mi crecimiento y mejora personal y profesional',
    'Integro mis fortalezas y debilidades como base de mi crecimiento y mejora personal y profesional'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','SATISFACCION PERSONAL',
    'Mi trabajo me proporciona un fuerte sentido de logro',
    'Mi trabajo me proporciona un fuerte sentido de logro'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','SATISFACCION PERSONAL',
    'Me siento reconocido por mi desempeño en el trabajo y mi aportación al equipo',
    'Me siento reconocido por mi desempeño en el trabajo y mi aportación al equipo'
)

--2 MOTIVACION
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','MOTIVACION',
    'Conozco cuales son mis motivadores personales y los sé manejar adecuadamente',
    'Conozco cuales son mis motivadores personales y los sé manejar adecuadamente'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','MOTIVACION',
    'Refuerzo la motivación de mi equipo de trabajo',
    'Mis compañeros y mi líder refuerzan mi motivación en el trabajo'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','MOTIVACION',
    'Busco entender las necesidades, preocupaciones y deseos únicos individuales de mis colaboradores',
    'Mi líder hace un excelente trabajo al entender mis necesidades, preocupaciones y deseos únicos individuales'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','MOTIVACION',
    'Diseño, en conjunto con mi equipo, planes de desarrollo personal para cada miembro de mi equipo directo',
    'En conjunto con mi líder cuento con un plan de desarrollo personal que aplico'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','MOTIVACION',
    'Existen múltiples alternativas para avanzar dentro de la organización y equilibrar conocimientos y competencias',
    'Existen múltiples alternativas para avanzar dentro de la organización y equilibrar conocimientos y competencias'
)


--3 LIDERAZGO
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','LIDERAZGO',
    'Considero que mi equipo tiene confianza en mí como líder y en la organización',
    'Tengo confianza en mi líder y en la organización'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','LIDERAZGO',
    'Ofrezco a mi equipo directo conversaciones que les retan hacia su desarrollo personal y ',
    'Mi líder y yo tenemos conversaciones que me retan hacia mi desarrollo personal y profesional'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','LIDERAZGO',
    'Propicio en mi equipo cambios en sus comportamientos para alinearlos a su desarrollo',
    'Mi líder propicia cambios en mis comportamientos para alinearlos a mi desarrollo'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','LIDERAZGO',
    'Propicio en mi equipo la curiosidad de aprendizaje y desarrollo continuo',
    'Mi líder propicia la curiosidad de aprendizaje y desarrollo continuo'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','LIDERAZGO',
    'Asumo diferentes roles, de acuerdo a las necesidades de cada miembro de mi equipo, para impulsar su desempeño y desarrollo',
    'Mi líder es capaz de asumir diferentes roles, de acuerdo a mis necesidades, para impulsar mi desempeño y desarrollo'
)

--4 ESTRATEGIA Y PLANIFICACION
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ESTRATEGIA Y PLANIFICACION',
    'Comunico claramente la visión de largo plazo a todos los miembros de mi equipo',
    'Mi líder comunica claramente la visión de largo plazo a todos los miembros de su equipo'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ESTRATEGIA Y PLANIFICACION',
    'Comprendo la visión de la organización y nuestra contribución como equipo',
    'Comprendo la visión de la organización y nuestra contribución como equipo'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ESTRATEGIA Y PLANIFICACION',
    'Diseño estrategias para inspirar al equipo a construir una visión compartida',
    'Diseño estrategias para inspirar al equipo a construir una visión compartida'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ESTRATEGIA Y PLANIFICACION',
    'Mi equipo confía en las acciones que propongo como líder para construir una visión compartida del equipo y un mejor ambiente de trabajo',
    'Confío en las acciones de mi líder para construir una visión compartida del equipo y un mejor ambiente de trabajo'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ESTRATEGIA Y PLANIFICACION',
    'Comprendo el efecto de mis decisiones sobre los resultados del negocio',
    'Comprendo el efecto de mis decisiones sobre los resultados del negocio'
)

--5 CULTURA ORGANIZACIONAL
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','CULTURA ORGANIZACIONAL',
    'Comunico a mi equipo los posibles escenarios ante un cambio y establezco las lineas de acción para los diferentes escenarios',
    'Mi líder comunica los posibles escenarios ante un cambio y establece las líneas de acción para los diferentes escenarios'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','CULTURA ORGANIZACIONAL',
    'Transmito a m equipo calma y confianza antes situaciones de cambio que nos afectan como equipo',
    'Mi líder transmite calma y confianza antes situaciones de cambio que afectan a mi equipo y a mi '
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','CULTURA ORGANIZACIONAL',
    'Soy capaz de prever el impacto de mis decisiones y acciones en los resultados de mi equipo y del negocio',
    'Mi líder es capaz de prever el impacto de sus decisiones y acciones en los resultados de mi equipo y del negocio'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','CULTURA ORGANIZACIONAL',
    'Cuestiono lo establecido y propongo estrategias de cambio alineadas a las estrategias del negocio acordes al tiempo y recursos',
    'Mi líder cuestiona lo establecido y propone estrategias de cambio alineadas a la estrategia del negocio acordes al tiempo y recursos '
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','CULTURA ORGANIZACIONAL',
    'Reconozco las variables que propicien que el cambio sea fluido',
    'Mi líder reconoce las variables que propicien que el cambio sea fluido'
)

--6 ADMINISTRACIÓN
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ADMINISTRACIÓN',
    'La visión y los objetivos del trabajo en equipo son claros y compartidos',
    'La visión y los objetivos del trabajo en equipo son claros y compartidos'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ADMINISTRACIÓN',
    'Ofrezco retroalimentación positiva proponiendo estrategias de cambio a futuro',
    'Mi líder ofrece retroalimentación positiva proponiendo estrategias de cambio a futuro'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ADMINISTRACIÓN',
    'Transmito claridad y rumbo cuando se presentan cambios en la organización',
    'Mi líder me transmite claridad y rumbo cuando se presentan cambios en la organización'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ADMINISTRACIÓN',
    'Genero espacios de conversación que mantienen motivado al equipo frente a los cambios',
    'Mi líder genera espacios de conversación que mantienen motivado al equipo frente a los cambios'
)
INSERT INTO brain_db.variables (herramienta_id, slug, estado, usuario_registra, created_at, tipo, descripcion, descripcion2)
VALUES(7, SUBSTRING(MD5(CONCAT(NOW(), RAND())), 1, 10), 'ACTIVO', 'ADMIN', '2025-08-09 01:46:41','ADMINISTRACIÓN',
    'Ayudo a mis colaboradores a identificar sus áreas de oportunidad y ver alterativas de solución para poder enfrentarlas',
    'Mi líder me ayuda a identificar mis áreas de oportunidad y a ver alternativas de solución para poder enfrentarlas'
)

update campanas
set lider_definido = 'NO APLICA'
 WHERE herramienta_id != 7
