<?php

return [
    'meta' => [
        'default_title' => 'SIR-GRE-AC - Portal regional da agua',
        'default_description' => 'Plataforma institucional para governanca, transparencia e acesso a dados hidricos na Africa Central.',
    ],
    'nav' => [
        'home' => 'Inicio',
        'about' => 'Sobre',
        'governance' => 'Governanca',
        'catalogue' => 'Catalogo',
        'map' => 'Mapa',
        'indicators' => 'Indicadores',
        'api' => 'API',
        'documentation' => 'Documentacao',
        'states' => 'Estados membros',
        'contact' => 'Contato',
    ],
    'ui' => [
        'explorer' => 'Explorar',
    ],
    'stats' => [
        'datasets' => 'Datasets publicados',
        'stations' => 'Estacoes ativas',
        'basins' => 'Bacias cobertas',
        'updates' => 'Atualizacoes',
        'last_30_days' => 'Ultimos 30 dias',
    ],
    'home' => [
        'title' => 'SIR-GRE-AC - Sistema regional de informacao sobre agua',
        'meta' => 'SIR-GRE-AC centraliza dados, mapas e indicadores para apoiar decisoes publicas.',
        'badge' => 'Portal institucional CEEAC',
        'heading' => 'SIR-GRE-AC - Sistema Regional de Informacao sobre Agua',
        'subheading' => 'Governanca, dados confiaveis e ferramentas de analise para decisao coordenada.',
        'cta_data' => 'Explorar dados',
        'cta_map' => 'Ver mapa',
        'hero_card' => [
            'kicker' => 'Governanca regional',
            'title' => 'Base comum para gestao de recursos',
            'summary' => 'Integracao de datasets, controle de qualidade, sincronizacao SIG e KPIs.',
            'stat_1_label' => 'Qualidade media',
            'stat_2_label' => 'Instituicoes ativas',
            'stat_3_label' => 'Workflows',
            'stat_4_label' => 'APIs publicas',
        ],
        'stats' => [
            'title' => 'Numeros-chave',
            'subtitle' => 'Monitoramento transparente dos recursos regionais.',
        ],
        'modules' => [
            'title' => 'Modulos conectados',
            'subtitle' => 'Acesse os servicos criticos do portal.',
        ],
        'updates' => [
            'title' => 'Ultimas atualizacoes',
            'subtitle' => 'Novidades, publicacoes e governanca.',
            'cta' => 'Ver catalogo',
        ],
        'compliance' => [
            'title' => 'Abordagem e conformidade',
            'subtitle' => 'Padroes internacionais e requisitos setoriais.',
            'card_1_title' => 'Qualidade e rastreabilidade',
            'card_1_body' => 'Cada dataset e monitorado, validado e documentado com metadados completos.',
            'card_2_title' => 'Interoperabilidade SIG',
            'card_2_body' => 'Integracao WMS/WFS, catalogos e servicos cartograficos em breve.',
        ],
        'partners' => [
            'title' => 'Parceiros',
            'subtitle' => 'Rede de instituicoes e financiadores.',
        ],
        'members' => [
            'title' => 'Estados membros',
            'subtitle' => 'Cooperacao regional para governanca compartilhada.',
        ],
    ],
    'modules' => [
        'catalogue' => [
            'title' => 'Catalogo de dados',
            'description' => 'Datasets publicos, filtros, licencas e downloads.',
        ],
        'map' => [
            'title' => 'Cartografia SIG',
            'description' => 'Visualizacao de bacias, estacoes e camadas de referencia.',
        ],
        'indicators' => [
            'title' => 'Indicadores e dashboards',
            'description' => 'KPIs regionais, tendencias e alertas.',
        ],
        'imports' => [
            'title' => 'Importacoes e qualidade',
            'description' => 'Fluxos de ingestao, verificacoes e automacao.',
        ],
        'api' => [
            'title' => 'API e integracoes',
            'description' => 'Acesso programatico aos dados.',
        ],
        'governance' => [
            'title' => 'Governanca e metadados',
            'description' => 'Regras, papeis e ciclo de publicacao.',
        ],
    ],
    'updates' => [
        'tags' => [
            'dataset' => 'Dataset',
            'station' => 'Estacao',
            'policy' => 'Politica',
            'api' => 'API',
            'map' => 'Mapa',
        ],
        'items' => [
            [
                'title' => 'Novos datasets hidrometricos',
                'summary' => 'Publicacao de 12 series validadas.',
            ],
            [
                'title' => 'Atualizacao da rede de estacoes',
                'summary' => 'Adicao de 14 estacoes e status atualizado.',
            ],
            [
                'title' => 'Marco de governanca atualizado',
                'summary' => 'Alinhamento com principios regionais de dados abertos.',
            ],
            [
                'title' => 'Novos endpoints de API',
                'summary' => 'Endpoints padronizados para indicadores.',
            ],
            [
                'title' => 'Mapas de risco de inundacao',
                'summary' => 'Visualizacao SIG de areas prioritarias.',
            ],
        ],
    ],
    'about' => [
        'title' => 'Sobre',
        'meta' => 'Missao, visao e escopo do SIR-GRE-AC.',
        'heading' => 'Missao e visao',
        'lead' => 'O SIR-GRE-AC estrutura a producao e difusao de dados hidricos na Africa Central.',
        'mission' => [
            'title' => 'Missao',
            'body' => 'Garantir acesso confiavel a dados para decisoes publicas.',
        ],
        'vision' => [
            'title' => 'Visao',
            'body' => 'Governanca regional compartilhada e resiliente.',
        ],
        'scope' => [
            'title' => 'Escopo',
            'body' => 'Bacias transfronteiricas, estacoes, infraestrutura e indicadores.',
        ],
        'commitments' => [
            'title' => 'Compromissos',
            'items' => [
                'Transparencia de dados e licencas abertas.',
                'Protecao de dados sensiveis.',
                'Qualidade, auditoria e rastreabilidade.',
                'Interoperabilidade e padroes SIG.',
            ],
        ],
    ],
    'governance' => [
        'title' => 'Governanca',
        'meta' => 'Estrutura institucional, papeis e regras de publicacao.',
        'heading' => 'Estrutura institucional',
        'lead' => 'Modelo claro de governanca para qualidade, seguranca e publicacao.',
        'roles' => [
            'title' => 'Papeis principais',
            'items' => [
                'Admin tecnico: direcao e seguranca.',
                'Admin funcional: validacao tecnica.',
                'Contribuidor: ingestao e documentacao.',
                'Observador: consulta e feedback.',
            ],
        ],
        'rules' => [
            'title' => 'Regras de publicacao',
            'items' => [
                'Validacao de qualidade antes da divulgacao.',
                'Versionamento e logs sistematicos.',
                'Licencas e metadados obrigatorios.',
                'Atualizacoes planejadas e revisoes trimestrais.',
            ],
        ],
        'workflow' => [
            'title' => 'Ciclo de vida dos dados',
            'body' => 'Da submissao a publicacao, cada etapa e registrada.',
            'step_1' => 'Submissao',
            'step_2' => 'Controle',
            'step_3' => 'Validacao',
            'step_4' => 'Publicacao',
        ],
    ],
    'catalogue' => [
        'title' => 'Catalogo',
        'meta' => 'Explore datasets publicos.',
        'heading' => 'Catalogo de dados publicos',
        'lead' => 'Datasets qualificados e abertos.',
        'filters' => [
            'search' => 'Pesquisa',
            'placeholder' => 'Buscar dataset',
            'theme' => 'Tema',
            'all' => 'Todos',
            'apply' => 'Filtrar',
        ],
        'empty' => 'Nenhum dataset encontrado.',
        'state' => [
            'title' => 'Status do catalogo',
            'body' => 'Dados atualizados mensalmente. API avancada em breve.',
        ],
        'details' => [
            'metadata' => 'Metadados',
            'theme' => 'Tema',
            'license' => 'Licenca',
            'coverage' => 'Cobertura',
            'updated' => 'Atualizado',
            'owner' => 'Produtor',
            'formats' => 'Formatos',
            'access' => 'Acesso direto ou via API segura.',
            'cta_download' => 'Baixar',
            'cta_metadata' => 'Ver ficha',
            'quality' => 'Qualidade',
            'quality_body' => 'Pontuacoes baseadas em cobertura, atualidade e validacao.',
        ],
    ],
    'map' => [
        'title' => 'Mapa',
        'meta' => 'Visualizacao SIG dos recursos hidricos.',
        'heading' => 'Cartografia SIG',
        'lead' => 'Mapas interativos e camadas regionais.',
        'placeholder' => [
            'title' => 'Visualizador cartografico',
            'body' => 'Integracao WMS/WFS em breve.',
        ],
        'layers' => [
            'title' => 'Camadas sugeridas',
            'items' => [
                'Estacoes hidrometricas',
                'Bacias transfronteiricas',
                'Infraestrutura hidraulica',
                'Zonas de risco',
            ],
        ],
        'state' => [
            'title' => 'Status do modulo',
            'body' => 'Conexao GeoServer em configuracao.',
        ],
    ],
    'indicators' => [
        'title' => 'Indicadores',
        'meta' => 'Dashboards e KPIs regionais.',
        'heading' => 'Indicadores regionais',
        'lead' => 'Dashboards publicos para monitorar recursos.',
        'filters' => [
            'title' => 'Filtros',
            'basin' => 'Bacia',
            'period' => 'Periodo',
            'all' => 'Todos',
            'apply' => 'Aplicar',
        ],
        'charts' => [
            'title' => 'Visualizacoes',
            'body' => 'Graficos de tendencia e comparacoes.',
            'chart_1' => 'Vazao media',
            'chart_2' => 'Qualidade da agua',
        ],
        'state' => [
            'title' => 'Status dos dados',
            'body' => 'Dados consolidados trimestralmente com atraso de 30 dias.',
        ],
    ],
    'api' => [
        'title' => 'API',
        'meta' => 'Acesso programatico aos dados SIR-GRE-AC.',
        'heading' => 'API e integracoes',
        'lead' => 'Servicos REST seguros para parceiros.',
        'access' => [
            'title' => 'Acesso API',
            'body' => 'Solicite uma chave e consulte a documentacao.',
            'cta_key' => 'Solicitar chave',
            'cta_doc' => 'Ver documentacao',
        ],
        'endpoints' => [
            'title' => 'Endpoints principais',
        ],
        'sla' => [
            'title' => 'Disponibilidade e seguranca',
            'body' => 'Autenticacao, quotas e monitoramento continuo.',
        ],
    ],
    'documentation' => [
        'title' => 'Documentacao',
        'meta' => 'Guias, normas e FAQ.',
        'heading' => 'Guias e normas',
        'lead' => 'Padroes, usos e procedimento de publicacao.',
        'guides' => [
            'title' => 'Guias disponiveis',
            'items' => [
                'Guia de submissao de dataset',
                'Modelo de metadados',
                'Procedimento de validacao',
                'Guia de API',
            ],
            'contact_cta' => 'Contatar suporte',
            'pages' => [
                'submission' => [
                    'title' => 'Guia de submissao de dataset',
                    'intro' => 'Etapas de envio, formatos esperados e papeis.',
                    'sections' => [
                        [
                            'title' => 'Preparar os dados',
                            'body' => 'Verifique estrutura, campos obrigatorios e formatos aceitos.',
                        ],
                        [
                            'title' => 'Enviar e documentar',
                            'body' => 'Envie o arquivo, preencha o resumo e metadados minimos.',
                        ],
                        [
                            'title' => 'Acompanhar retorno',
                            'body' => 'Veja notificacoes, corrija apontamentos e siga a validacao.',
                        ],
                    ],
                    'cta' => 'Precisa de ajuda com envio?',
                ],
                'metadata' => [
                    'title' => 'Modelo de metadados',
                    'intro' => 'Estrutura ISO 19115 e campos essenciais.',
                    'sections' => [
                        [
                            'title' => 'Campos obrigatorios',
                            'body' => 'Titulo, descricao, cobertura, licenca e responsavel.',
                        ],
                        [
                            'title' => 'Qualidade e origem',
                            'body' => 'Documente origem, precisao e controles aplicados.',
                        ],
                        [
                            'title' => 'Palavras-chave',
                            'body' => 'Use vocabularios controlados para busca eficiente.',
                        ],
                    ],
                    'cta' => 'Precisa de um modelo?',
                ],
                'validation' => [
                    'title' => 'Procedimento de validacao',
                    'intro' => 'Etapas de controle, papeis e prazos.',
                    'sections' => [
                        [
                            'title' => 'Controles automaticos',
                            'body' => 'Validacao de esquema, formato, duplicidade e consistencia.',
                        ],
                        [
                            'title' => 'Revisao funcional',
                            'body' => 'Revisao por equipe funcional e coerencia territorial.',
                        ],
                        [
                            'title' => 'Publicacao',
                            'body' => 'Decisao final, versionamento e comunicacao.',
                        ],
                    ],
                    'cta' => 'Precisa do status de validacao?',
                ],
                'api' => [
                    'title' => 'Guia API',
                    'intro' => 'Acesso seguro, autenticacao e boas praticas.',
                    'sections' => [
                        [
                            'title' => 'Acesso e autenticacao',
                            'body' => 'Solicite uma chave, configure headers e quotas.',
                        ],
                        [
                            'title' => 'Endpoints e filtros',
                            'body' => 'Use filtros, paginacao e formatos de resposta.',
                        ],
                        [
                            'title' => 'Boas praticas',
                            'body' => 'Cache, limites e monitoramento de erros.',
                        ],
                    ],
                    'cta' => 'Precisa de uma chave API?',
                ],
            ],
        ],
        'faq' => [
            'title' => 'Perguntas frequentes',
            'q1' => 'Como publicar um dataset?',
            'a1' => 'Os contribuidores seguem o fluxo interno de validacao.',
            'q2' => 'Posso integrar minhas ferramentas SIG?',
            'a2' => 'Sim, servicos WMS/WFS serao expostos.',
        ],
        'state' => [
            'title' => 'Status da documentacao',
            'body' => 'Versao 1.0 em consolidacao.',
        ],
    ],
    'contact' => [
        'title' => 'Contato',
        'meta' => 'Fale com a equipe SIR-GRE-AC.',
        'heading' => 'Contato institucional',
        'lead' => 'Precisa de apoio ou integracao?',
        'sent' => 'Obrigado, sua mensagem foi registrada.',
        'form' => [
            'name' => 'Nome completo',
            'email' => 'Email',
            'organization' => 'Organizacao',
            'subject' => 'Assunto',
            'message' => 'Mensagem',
            'consent' => 'Concordo com o tratamento dos meus dados para resposta.',
            'submit' => 'Enviar mensagem',
        ],
        'info' => [
            'title' => 'Informacoes',
            'body' => 'Equipe tecnica CEEAC disponivel de segunda a sexta.',
        ],
        'state' => [
            'title' => 'Tempo de resposta',
            'body' => 'Resposta em ate 48 horas uteis.',
        ],
    ],
    'legal' => [
        'title' => 'Aviso legal',
        'meta' => 'Informacoes legais e editor.',
        'heading' => 'Aviso legal',
        'lead' => 'Informacoes sobre editor e hospedagem.',
        'publisher' => [
            'title' => 'Editor',
            'body' => 'CEEAC - Comunidade Economica dos Estados da Africa Central.',
        ],
        'hosting' => [
            'title' => 'Hospedagem',
            'body' => 'Infraestrutura regional segura (detalhes a definir).',
        ],
        'ip' => [
            'title' => 'Propriedade intelectual',
            'body' => 'Conteudos sujeitos a licencas abertas indicadas em cada dataset.',
        ],
    ],
    'privacy' => [
        'title' => 'Politica de privacidade',
        'meta' => 'Tratamento de dados pessoais.',
        'heading' => 'Privacidade',
        'lead' => 'Protecao de dados e seguranca do tratamento.',
        'data' => [
            'title' => 'Dados tratados',
            'body' => 'Dados coletados limitados a contato e estatisticas.',
        ],
        'rights' => [
            'title' => 'Seus direitos',
            'body' => 'Voce pode solicitar acesso, retificacao ou exclusao.',
        ],
        'cookies' => [
            'title' => 'Cookies',
            'body' => 'Apenas cookies tecnicos.',
        ],
    ],
    'accessibility' => [
        'title' => 'Acessibilidade',
        'meta' => 'Compromisso WCAG 2.1 AA.',
        'heading' => 'Acessibilidade',
        'lead' => 'O portal foi desenhado para ser acessivel.',
        'commitment' => [
            'title' => 'Compromisso',
            'body' => 'Objetivo de conformidade WCAG 2.1 AA e auditorias regulares.',
        ],
        'audit' => [
            'title' => 'Auditoria',
            'body' => 'Auditoria interna planejada e plano de melhorias.',
        ],
        'contact' => [
            'title' => 'Contato acessibilidade',
            'body' => 'Relate problemas via formulario de contato.',
        ],
    ],
    'footer' => [
        'mission' => 'Portal institucional para governanca regional da agua.',
        'contact' => 'Contato',
        'links' => 'Links',
        'legal' => 'Aviso legal',
        'privacy' => 'Privacidade',
        'accessibility' => 'Acessibilidade',
        'contact_link' => 'Contato',
        'states' => 'Estados membros',
        'accessibility_status' => 'Acessibilidade',
        'accessibility_level' => 'WCAG 2.1 AA',
    ],
    'internal' => [
        'dashboard' => [
            'title' => 'Dashboard',
            'heading' => 'Area interna',
            'lead' => 'Acesso rapido aos modulos internos.',
            'card_1_title' => 'Back office',
            'card_1_body' => 'Gerencie datasets, imports e qualidade.',
            'card_1_cta' => 'Acessar',
            'card_2_title' => 'Acompanhamento',
            'card_2_body' => 'Validacoes e feedback.',
            'card_3_title' => 'Auditoria',
            'card_3_body' => 'Rastreamento de atividades.',
        ],
        'admin' => [
            'title' => 'Administracao',
            'heading' => 'Area administrativa',
            'lead' => 'Acesso reservado para roles autorizadas.',
            'cards' => [
                'datasets' => 'Datasets',
                'datasets_body' => 'Ciclo de publicacao.',
                'stations' => 'Estacoes',
                'stations_body' => 'Inventario e status.',
                'imports' => 'Imports',
                'imports_body' => 'Fluxos e qualidade.',
                'gis' => 'Camadas SIG',
                'gis_body' => 'Sincronizacao GeoServer.',
                'audit' => 'Auditoria',
                'audit_body' => 'Logs de acao.',
                'users' => 'Usuarios',
                'users_body' => 'Gestao de acessos.',
            ],
        ],
    ],
];
