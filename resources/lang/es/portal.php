<?php

return [
    'meta' => [
        'default_title' => 'SIR-GRE-AC - Portal regional del agua',
        'default_description' => 'Plataforma institucional para gobernanza, transparencia y acceso a datos hidricos en Africa Central.',
    ],
    'nav' => [
        'home' => 'Inicio',
        'about' => 'Acerca de',
        'governance' => 'Gobernanza',
        'catalogue' => 'Catalogo',
        'map' => 'Mapa',
        'indicators' => 'Indicadores',
        'api' => 'API',
        'documentation' => 'Documentacion',
        'states' => 'Estados miembros',
        'contact' => 'Contacto',
    ],
    'ui' => [
        'explorer' => 'Explorar',
    ],
    'stats' => [
        'datasets' => 'Datasets publicados',
        'stations' => 'Estaciones activas',
        'basins' => 'Cuencas cubiertas',
        'updates' => 'Actualizaciones',
        'last_30_days' => 'Ultimos 30 dias',
    ],
    'home' => [
        'title' => 'SIR-GRE-AC - Sistema regional de informacion del agua',
        'meta' => 'SIR-GRE-AC centraliza datos, mapas e indicadores para apoyar decisiones publicas.',
        'badge' => 'Portal institucional CEEAC',
        'heading' => 'SIR-GRE-AC - Sistema Regional de Informacion del Agua',
        'subheading' => 'Gobernanza, datos confiables y herramientas de analisis para decisiones coordinadas.',
        'cta_data' => 'Explorar datos',
        'cta_map' => 'Ver mapa',
        'hero_card' => [
            'kicker' => 'Gobernanza regional',
            'title' => 'Base comun para la gestion de recursos',
            'summary' => 'Integracion de datasets, control de calidad, sincronizacion SIG y KPI.',
            'stat_1_label' => 'Calidad media',
            'stat_2_label' => 'Instituciones activas',
            'stat_3_label' => 'Workflows',
            'stat_4_label' => 'APIs publicas',
        ],
        'stats' => [
            'title' => 'Cifras clave',
            'subtitle' => 'Seguimiento transparente de recursos regionales.',
        ],
        'modules' => [
            'title' => 'Modulos conectados',
            'subtitle' => 'Acceda a los servicios clave del portal.',
        ],
        'updates' => [
            'title' => 'Ultimas actualizaciones',
            'subtitle' => 'Novedades, publicaciones y gobernanza.',
            'cta' => 'Ver catalogo',
        ],
        'compliance' => [
            'title' => 'Enfoque y conformidad',
            'subtitle' => 'Estandares internacionales y requisitos sectoriales.',
            'card_1_title' => 'Calidad y trazabilidad',
            'card_1_body' => 'Cada dataset es seguido, validado y documentado con metadatos completos.',
            'card_2_title' => 'Interoperabilidad SIG',
            'card_2_body' => 'Integracion WMS/WFS, catalogos y servicios cartograficos proximamente.',
        ],
        'partners' => [
            'title' => 'Socios',
            'subtitle' => 'Red de instituciones y financiadores.',
        ],
        'members' => [
            'title' => 'Estados miembros',
            'subtitle' => 'Cooperacion regional para gobernanza compartida.',
        ],
    ],
    'modules' => [
        'catalogue' => [
            'title' => 'Catalogo de datos',
            'description' => 'Datasets publicos, filtros, licencias y descargas.',
        ],
        'map' => [
            'title' => 'Cartografia SIG',
            'description' => 'Visualizacion de cuencas, estaciones y capas de referencia.',
        ],
        'indicators' => [
            'title' => 'Indicadores y tableros',
            'description' => 'KPIs regionales, tendencias y alertas.',
        ],
        'imports' => [
            'title' => 'Importaciones y calidad',
            'description' => 'Flujos de ingesta, controles y automatizacion.',
        ],
        'api' => [
            'title' => 'API e integraciones',
            'description' => 'Acceso programatico a los datos.',
        ],
        'governance' => [
            'title' => 'Gobernanza y metadatos',
            'description' => 'Reglas, roles y ciclo de publicacion.',
        ],
    ],
    'updates' => [
        'tags' => [
            'dataset' => 'Dataset',
            'station' => 'Estacion',
            'policy' => 'Politica',
            'api' => 'API',
            'map' => 'Mapa',
        ],
        'items' => [
            [
                'title' => 'Nuevos datasets hidrometricos',
                'summary' => 'Publicacion de 12 series validadas.',
            ],
            [
                'title' => 'Actualizacion de estaciones',
                'summary' => 'Se agregaron 14 estaciones y se actualizaron estados.',
            ],
            [
                'title' => 'Marco de gobernanza actualizado',
                'summary' => 'Alineado con principios regionales de datos abiertos.',
            ],
            [
                'title' => 'Nuevos endpoints API',
                'summary' => 'Endpoints estandarizados para indicadores.',
            ],
            [
                'title' => 'Mapas de riesgo de inundacion',
                'summary' => 'Visualizacion SIG de areas prioritarias.',
            ],
        ],
    ],
    'about' => [
        'title' => 'Acerca de',
        'meta' => 'Mision, vision y alcance del SIR-GRE-AC.',
        'heading' => 'Mision y vision',
        'lead' => 'El SIR-GRE-AC estructura la produccion y difusion de datos hidricos en Africa Central.',
        'mission' => [
            'title' => 'Mision',
            'body' => 'Asegurar acceso confiable a datos para decisiones publicas.',
        ],
        'vision' => [
            'title' => 'Vision',
            'body' => 'Gobernanza regional compartida y resiliente.',
        ],
        'scope' => [
            'title' => 'Alcance',
            'body' => 'Cuencas transfronterizas, estaciones, infraestructura e indicadores.',
        ],
        'commitments' => [
            'title' => 'Compromisos',
            'items' => [
                'Transparencia de datos y licencias abiertas.',
                'Proteccion de datos sensibles.',
                'Calidad, auditoria y trazabilidad.',
                'Interoperabilidad y estandares SIG.',
            ],
        ],
    ],
    'governance' => [
        'title' => 'Gobernanza',
        'meta' => 'Marco institucional, roles y reglas de publicacion.',
        'heading' => 'Marco institucional',
        'lead' => 'Modelo claro de gobernanza para calidad, seguridad y publicacion.',
        'roles' => [
            'title' => 'Roles principales',
            'items' => [
                'Admin tecnico: direccion y seguridad.',
                'Admin funcional: validacion sectorial.',
                'Contribuidor: ingesta y documentacion.',
                'Observador: consulta y retroalimentacion.',
            ],
        ],
        'rules' => [
            'title' => 'Reglas de publicacion',
            'items' => [
                'Validacion de calidad y conformidad antes de publicar.',
                'Versionado y registros sistematicos.',
                'Licencias y metadatos obligatorios.',
                'Actualizaciones planificadas y revisiones trimestrales.',
            ],
        ],
        'workflow' => [
            'title' => 'Ciclo de vida de datos',
            'body' => 'Desde la entrega hasta la publicacion, cada etapa es registrada.',
            'step_1' => 'Envio',
            'step_2' => 'Control',
            'step_3' => 'Validacion',
            'step_4' => 'Publicacion',
        ],
    ],
    'catalogue' => [
        'title' => 'Catalogo',
        'meta' => 'Explora datasets publicos.',
        'heading' => 'Catalogo de datos publicos',
        'lead' => 'Datasets calificados disponibles en acceso abierto.',
        'filters' => [
            'search' => 'Busqueda',
            'placeholder' => 'Buscar dataset',
            'theme' => 'Tema',
            'all' => 'Todos',
            'apply' => 'Filtrar',
        ],
        'empty' => 'No hay datasets que coincidan.',
        'state' => [
            'title' => 'Estado del catalogo',
            'body' => 'Datos actualizados mensualmente. API avanzada proximamente.',
        ],
        'details' => [
            'metadata' => 'Metadatos',
            'theme' => 'Tema',
            'license' => 'Licencia',
            'coverage' => 'Cobertura',
            'updated' => 'Actualizado',
            'owner' => 'Productor',
            'formats' => 'Formatos',
            'access' => 'Acceso directo o via API segura.',
            'cta_download' => 'Descargar',
            'cta_metadata' => 'Ver ficha',
            'quality' => 'Calidad',
            'quality_body' => 'Puntajes basados en cobertura, actualidad y validacion.',
        ],
    ],
    'map' => [
        'title' => 'Mapa',
        'meta' => 'Visualizacion SIG de recursos hidricos.',
        'heading' => 'Cartografia SIG',
        'lead' => 'Mapas interactivos y capas regionales.',
        'placeholder' => [
            'title' => 'Visor cartografico',
            'body' => 'Integracion WMS/WFS proximamente.',
        ],
        'layers' => [
            'title' => 'Capas sugeridas',
            'items' => [
                'Estaciones hidrometricas',
                'Cuencas transfronterizas',
                'Infraestructura hidraulica',
                'Zonas de riesgo',
            ],
        ],
        'state' => [
            'title' => 'Estado del modulo',
            'body' => 'Conexion GeoServer en configuracion.',
        ],
    ],
    'indicators' => [
        'title' => 'Indicadores',
        'meta' => 'Tableros y KPI regionales.',
        'heading' => 'Indicadores regionales',
        'lead' => 'Tableros publicos para monitorear recursos.',
        'filters' => [
            'title' => 'Filtros',
            'basin' => 'Cuenca',
            'period' => 'Periodo',
            'all' => 'Todos',
            'apply' => 'Aplicar',
        ],
        'charts' => [
            'title' => 'Visualizaciones',
            'body' => 'Graficos de tendencia y comparaciones.',
            'chart_1' => 'Caudal medio',
            'chart_2' => 'Calidad del agua',
        ],
        'state' => [
            'title' => 'Estado de datos',
            'body' => 'Datos consolidados trimestralmente con 30 dias de retraso.',
        ],
    ],
    'api' => [
        'title' => 'API',
        'meta' => 'Acceso programatico a datos SIR-GRE-AC.',
        'heading' => 'API e integraciones',
        'lead' => 'Servicios REST seguros para socios.',
        'access' => [
            'title' => 'Acceso API',
            'body' => 'Solicite una clave y consulte la documentacion.',
            'cta_key' => 'Solicitar clave',
            'cta_doc' => 'Ver documentacion',
        ],
        'endpoints' => [
            'title' => 'Endpoints principales',
        ],
        'sla' => [
            'title' => 'Disponibilidad y seguridad',
            'body' => 'Autenticacion, cuotas y monitoreo continuo.',
        ],
    ],
    'documentation' => [
        'title' => 'Documentacion',
        'meta' => 'Guias, normas y FAQ.',
        'heading' => 'Guias y normas',
        'lead' => 'Estandares, usos y proceso de publicacion.',
        'guides' => [
            'title' => 'Guias disponibles',
            'items' => [
                'Guia de envio de datasets',
                'Modelo de metadatos',
                'Procedimiento de validacion',
                'Guia de API',
            ],
            'contact_cta' => 'Contactar soporte',
            'pages' => [
                'submission' => [
                    'title' => 'Guia de envio de datasets',
                    'intro' => 'Pasos de envio, formatos esperados y roles.',
                    'sections' => [
                        [
                            'title' => 'Preparar datos',
                            'body' => 'Verifique estructura, campos obligatorios y formatos aceptados.',
                        ],
                        [
                            'title' => 'Enviar y documentar',
                            'body' => 'Suba el archivo, agregue resumen y metadatos minimos.',
                        ],
                        [
                            'title' => 'Seguimiento',
                            'body' => 'Revise notificaciones, corrija observaciones y siga la validacion.',
                        ],
                    ],
                    'cta' => 'Necesita ayuda con un envio?',
                ],
                'metadata' => [
                    'title' => 'Modelo de metadatos',
                    'intro' => 'Marco ISO 19115 y campos esenciales.',
                    'sections' => [
                        [
                            'title' => 'Campos obligatorios',
                            'body' => 'Titulo, descripcion, cobertura, licencia y responsable.',
                        ],
                        [
                            'title' => 'Calidad y origen',
                            'body' => 'Documente origen, precision y controles aplicados.',
                        ],
                        [
                            'title' => 'Palabras clave',
                            'body' => 'Use vocabularios controlados para busquedas.',
                        ],
                    ],
                    'cta' => 'Necesita una plantilla?',
                ],
                'validation' => [
                    'title' => 'Procedimiento de validacion',
                    'intro' => 'Pasos de control, roles y tiempos de publicacion.',
                    'sections' => [
                        [
                            'title' => 'Controles automaticos',
                            'body' => 'Validacion de esquema, formato, duplicados y coherencia.',
                        ],
                        [
                            'title' => 'Revision funcional',
                            'body' => 'Revision por equipo funcional y coherencia territorial.',
                        ],
                        [
                            'title' => 'Publicacion',
                            'body' => 'Decision final, versionado y comunicacion.',
                        ],
                    ],
                    'cta' => 'Necesita un estado de validacion?',
                ],
                'api' => [
                    'title' => 'Guia API',
                    'intro' => 'Acceso seguro, autenticacion y buenas practicas.',
                    'sections' => [
                        [
                            'title' => 'Acceso y autenticacion',
                            'body' => 'Solicite una clave, configure encabezados y cuotas.',
                        ],
                        [
                            'title' => 'Endpoints y filtros',
                            'body' => 'Use filtros, paginacion y formatos de respuesta.',
                        ],
                        [
                            'title' => 'Buenas practicas',
                            'body' => 'Cache, limites y monitoreo de errores.',
                        ],
                    ],
                    'cta' => 'Necesita una clave API?',
                ],
            ],
        ],
        'faq' => [
            'title' => 'Preguntas frecuentes',
            'q1' => 'Como publicar un dataset?',
            'a1' => 'Los contribuyentes siguen el flujo interno de validacion.',
            'q2' => 'Puedo integrar mis herramientas SIG?',
            'a2' => 'Si, se expondran servicios WMS/WFS.',
        ],
        'state' => [
            'title' => 'Estado de documentacion',
            'body' => 'Version 1.0 en consolidacion.',
        ],
    ],
    'contact' => [
        'title' => 'Contacto',
        'meta' => 'Contacte al equipo SIR-GRE-AC.',
        'heading' => 'Contacto institucional',
        'lead' => 'Necesita apoyo o integracion?',
        'sent' => 'Gracias, su mensaje fue registrado.',
        'form' => [
            'name' => 'Nombre completo',
            'email' => 'Email',
            'organization' => 'Organizacion',
            'subject' => 'Asunto',
            'message' => 'Mensaje',
            'consent' => 'Acepto que mis datos sean tratados para responder.',
            'submit' => 'Enviar mensaje',
        ],
        'info' => [
            'title' => 'Informacion',
            'body' => 'Equipo tecnico CEEAC disponible de lunes a viernes.',
        ],
        'state' => [
            'title' => 'Tiempo de respuesta',
            'body' => 'Respuesta en 48 horas habiles.',
        ],
    ],
    'legal' => [
        'title' => 'Aviso legal',
        'meta' => 'Informacion legal y editor.',
        'heading' => 'Aviso legal',
        'lead' => 'Informacion del editor y alojamiento.',
        'publisher' => [
            'title' => 'Editor',
            'body' => 'CEEAC - Comunidad Economica de Estados de Africa Central.',
        ],
        'hosting' => [
            'title' => 'Alojamiento',
            'body' => 'Infraestructura regional segura (detalles pendientes).',
        ],
        'ip' => [
            'title' => 'Propiedad intelectual',
            'body' => 'Contenido sujeto a la licencia abierta indicada en cada dataset.',
        ],
    ],
    'privacy' => [
        'title' => 'Politica de privacidad',
        'meta' => 'Tratamiento de datos personales.',
        'heading' => 'Privacidad',
        'lead' => 'Proteccion de datos y seguridad del tratamiento.',
        'data' => [
            'title' => 'Datos tratados',
            'body' => 'Los datos recolectados se limitan a contacto y estadisticas.',
        ],
        'rights' => [
            'title' => 'Sus derechos',
            'body' => 'Puede solicitar acceso, rectificacion o eliminacion.',
        ],
        'cookies' => [
            'title' => 'Cookies',
            'body' => 'Solo cookies tecnicas.',
        ],
    ],
    'accessibility' => [
        'title' => 'Accesibilidad',
        'meta' => 'Compromiso WCAG 2.1 AA.',
        'heading' => 'Accesibilidad',
        'lead' => 'El portal esta disenado para ser accesible.',
        'commitment' => [
            'title' => 'Compromiso',
            'body' => 'Objetivo WCAG 2.1 AA y auditorias regulares.',
        ],
        'audit' => [
            'title' => 'Auditoria',
            'body' => 'Auditoria interna planificada y plan de mejora.',
        ],
        'contact' => [
            'title' => 'Contacto accesibilidad',
            'body' => 'Reportar problemas via formulario de contacto.',
        ],
    ],
    'footer' => [
        'mission' => 'Portal institucional para la gobernanza regional del agua.',
        'contact' => 'Contacto',
        'links' => 'Enlaces',
        'legal' => 'Aviso legal',
        'privacy' => 'Privacidad',
        'accessibility' => 'Accesibilidad',
        'contact_link' => 'Contacto',
        'states' => 'Estados miembros',
        'accessibility_status' => 'Accesibilidad',
        'accessibility_level' => 'WCAG 2.1 AA',
    ],
    'internal' => [
        'dashboard' => [
            'title' => 'Dashboard',
            'heading' => 'Area interna',
            'lead' => 'Acceso rapido a los modulos internos.',
            'card_1_title' => 'Back office',
            'card_1_body' => 'Gestion de datasets, imports y calidad.',
            'card_1_cta' => 'Acceder',
            'card_2_title' => 'Seguimiento',
            'card_2_body' => 'Validaciones y feedback.',
            'card_3_title' => 'Auditoria',
            'card_3_body' => 'Trazabilidad de actividades.',
        ],
        'admin' => [
            'title' => 'Administracion',
            'heading' => 'Area administrativa',
            'lead' => 'Acceso reservado para roles autorizados.',
            'cards' => [
                'datasets' => 'Datasets',
                'datasets_body' => 'Ciclo de publicacion.',
                'stations' => 'Estaciones',
                'stations_body' => 'Inventario y estado.',
                'imports' => 'Imports',
                'imports_body' => 'Flujos y calidad.',
                'gis' => 'Capas SIG',
                'gis_body' => 'Sincronizacion GeoServer.',
                'audit' => 'Auditoria',
                'audit_body' => 'Logs de acciones.',
                'users' => 'Usuarios',
                'users_body' => 'Gestion de accesos.',
            ],
        ],
    ],
];
