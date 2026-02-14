<?php

return [
    'meta' => [
        'default_title' => 'SIR-GRE-AC - Regional water portal',
        'default_description' => 'Institutional platform for governance, transparency, and access to water data in Central Africa.',
    ],
    'nav' => [
        'home' => 'Home',
        'about' => 'About',
        'governance' => 'Governance',
        'catalogue' => 'Catalogue',
        'map' => 'Map',
        'indicators' => 'Indicators',
        'api' => 'API',
        'documentation' => 'Documentation',
        'states' => 'Member states',
        'contact' => 'Contact',
    ],
    'ui' => [
        'explorer' => 'Explore',
    ],
    'stats' => [
        'datasets' => 'Published datasets',
        'stations' => 'Active stations',
        'basins' => 'Basins covered',
        'updates' => 'Updates',
        'last_30_days' => 'Last 30 days',
    ],
    'home' => [
        'title' => 'SIR-GRE-AC - Regional water information system',
        'meta' => 'SIR-GRE-AC centralizes water data, maps, and indicators to support public decision making.',
        'badge' => 'CEEAC institutional portal',
        'heading' => 'SIR-GRE-AC - Regional Water Information System',
        'subheading' => 'Governance, trusted data, and analysis tools for coordinated decisions.',
        'cta_data' => 'Explore data',
        'cta_map' => 'View map',
        'hero_card' => [
            'kicker' => 'Regional steering',
            'title' => 'A shared foundation for water governance',
            'summary' => 'Integrated datasets, quality monitoring, GIS sync, and KPI tracking.',
            'stat_1_label' => 'Avg quality',
            'stat_2_label' => 'Active institutions',
            'stat_3_label' => 'Workflows',
            'stat_4_label' => 'Public APIs',
        ],
        'stats' => [
            'title' => 'Key figures',
            'subtitle' => 'Transparent monitoring of regional resources.',
        ],
        'modules' => [
            'title' => 'Connected modules',
            'subtitle' => 'Access the critical services of the portal.',
        ],
        'updates' => [
            'title' => 'Latest updates',
            'subtitle' => 'News, publications, and governance.',
            'cta' => 'View catalogue',
        ],
        'compliance' => [
            'title' => 'Approach and compliance',
            'subtitle' => 'International standards and domain requirements.',
            'card_1_title' => 'Quality and traceability',
            'card_1_body' => 'Each dataset is tracked, validated, and documented with complete metadata.',
            'card_2_title' => 'GIS interoperability',
            'card_2_body' => 'WMS/WFS integration, catalogues, and upcoming map services.',
        ],
        'partners' => [
            'title' => 'Partners',
            'subtitle' => 'A network of institutions and donors.',
        ],
        'members' => [
            'title' => 'Member states',
            'subtitle' => 'Regional cooperation for shared governance.',
        ],
    ],
    'modules' => [
        'catalogue' => [
            'title' => 'Data catalogue',
            'description' => 'Public datasets, filters, licenses, and downloads.',
        ],
        'map' => [
            'title' => 'GIS mapping',
            'description' => 'Visualization of basins, stations, and reference layers.',
        ],
        'indicators' => [
            'title' => 'Indicators & dashboards',
            'description' => 'Regional KPIs, trends, and alerts.',
        ],
        'imports' => [
            'title' => 'Imports & quality',
            'description' => 'Ingestion flows, checks, and automation.',
        ],
        'api' => [
            'title' => 'API & integrations',
            'description' => 'Programmatic data access for partners.',
        ],
        'governance' => [
            'title' => 'Governance & metadata',
            'description' => 'Rules, roles, and publication lifecycle.',
        ],
    ],
    'updates' => [
        'tags' => [
            'dataset' => 'Dataset',
            'station' => 'Station',
            'policy' => 'Policy',
            'api' => 'API',
            'map' => 'Map',
        ],
        'items' => [
            [
                'title' => 'New hydrometric datasets',
                'summary' => 'Publication of 12 validated time series.',
            ],
            [
                'title' => 'Station network update',
                'summary' => 'Added 14 stations and status updates.',
            ],
            [
                'title' => 'Governance framework updated',
                'summary' => 'Aligned with regional open data principles.',
            ],
            [
                'title' => 'New API endpoints',
                'summary' => 'Standardized endpoints for indicator access.',
            ],
            [
                'title' => 'Flood risk maps',
                'summary' => 'GIS visualization of priority areas.',
            ],
        ],
    ],
    'about' => [
        'title' => 'About',
        'meta' => 'Mission, vision, and scope of SIR-GRE-AC.',
        'heading' => 'Mission and vision',
        'lead' => 'SIR-GRE-AC structures the production and dissemination of water data in Central Africa.',
        'mission' => [
            'title' => 'Mission',
            'body' => 'Provide reliable data access for public decisions.',
        ],
        'vision' => [
            'title' => 'Vision',
            'body' => 'Shared, resilient regional governance.',
        ],
        'scope' => [
            'title' => 'Scope',
            'body' => 'Transboundary basins, stations, infrastructure, and indicators.',
        ],
        'commitments' => [
            'title' => 'Commitments',
            'items' => [
                'Open data transparency and licensing.',
                'Protection of sensitive data.',
                'Quality, audit, and traceability.',
                'Interoperability and GIS standards.',
            ],
        ],
    ],
    'governance' => [
        'title' => 'Governance',
        'meta' => 'Institutional framework, roles, and publishing rules.',
        'heading' => 'Institutional framework',
        'lead' => 'A clear governance model for quality, security, and publication.',
        'roles' => [
            'title' => 'Key roles',
            'items' => [
                'Technical admin: steering and security.',
                'Functional admin: domain validation.',
                'Contributor: ingestion and documentation.',
                'Observer: consultation and feedback.',
            ],
        ],
        'rules' => [
            'title' => 'Publishing rules',
            'items' => [
                'Quality and compliance validation before release.',
                'Systematic versioning and logging.',
                'Mandatory licenses and metadata.',
                'Planned updates and quarterly reviews.',
            ],
        ],
        'workflow' => [
            'title' => 'Data lifecycle',
            'body' => 'From submission to publication, each step is tracked.',
            'step_1' => 'Submit',
            'step_2' => 'Check',
            'step_3' => 'Validate',
            'step_4' => 'Publish',
        ],
    ],
    'catalogue' => [
        'title' => 'Catalogue',
        'meta' => 'Browse public datasets.',
        'heading' => 'Public data catalogue',
        'lead' => 'Qualified datasets available in open access.',
        'filters' => [
            'search' => 'Search',
            'placeholder' => 'Search a dataset',
            'theme' => 'Theme',
            'all' => 'All',
            'apply' => 'Filter',
        ],
        'empty' => 'No dataset matches your criteria.',
        'state' => [
            'title' => 'Catalogue status',
            'body' => 'Data updated monthly. Advanced API and downloads coming soon.',
        ],
        'details' => [
            'metadata' => 'Metadata',
            'theme' => 'Theme',
            'license' => 'License',
            'coverage' => 'Coverage',
            'updated' => 'Updated',
            'owner' => 'Producer',
            'formats' => 'Formats',
            'access' => 'Direct access or secured API.',
            'cta_download' => 'Download',
            'cta_metadata' => 'View metadata',
            'quality' => 'Quality',
            'quality_body' => 'Scores based on coverage, freshness, and validation.',
        ],
    ],
    'map' => [
        'title' => 'Map',
        'meta' => 'GIS visualization of water resources.',
        'heading' => 'GIS mapping',
        'lead' => 'Interactive maps and regional reference layers.',
        'placeholder' => [
            'title' => 'Map viewer',
            'body' => 'WMS/WFS integration coming soon.',
        ],
        'layers' => [
            'title' => 'Suggested layers',
            'items' => [
                'Hydrometric stations',
                'Transboundary basins',
                'Water infrastructure',
                'Risk areas',
            ],
        ],
        'state' => [
            'title' => 'Module status',
            'body' => 'GeoServer connection in progress.',
        ],
    ],
    'indicators' => [
        'title' => 'Indicators',
        'meta' => 'Dashboards and regional KPIs.',
        'heading' => 'Regional indicators',
        'lead' => 'Public dashboards to monitor resources.',
        'filters' => [
            'title' => 'Filters',
            'basin' => 'Basin',
            'period' => 'Period',
            'all' => 'All',
            'apply' => 'Apply',
        ],
        'charts' => [
            'title' => 'Visualizations',
            'body' => 'Trend charts and multi-country comparisons.',
            'chart_1' => 'Average flow',
            'chart_2' => 'Water quality',
        ],
        'state' => [
            'title' => 'Data status',
            'body' => 'Data consolidated quarterly with a 30-day delay.',
        ],
    ],
    'api' => [
        'title' => 'API',
        'meta' => 'Programmatic access to SIR-GRE-AC data.',
        'heading' => 'API and integrations',
        'lead' => 'Secured REST services for partners and applications.',
        'access' => [
            'title' => 'API access',
            'body' => 'Request a key, read the docs, and test endpoints.',
            'cta_key' => 'Request a key',
            'cta_doc' => 'View documentation',
        ],
        'endpoints' => [
            'title' => 'Main endpoints',
        ],
        'sla' => [
            'title' => 'Availability and security',
            'body' => 'Authentication, quotas, and continuous monitoring.',
        ],
    ],
    'documentation' => [
        'title' => 'Documentation',
        'meta' => 'Guides, standards, and FAQ.',
        'heading' => 'Guides and standards',
        'lead' => 'Standards, usage, and publishing procedures.',
        'guides' => [
            'title' => 'Available guides',
            'items' => [
                'Dataset submission guide',
                'Metadata model',
                'Validation procedure',
                'API guide',
            ],
            'contact_cta' => 'Contact support',
            'pages' => [
                'submission' => [
                    'title' => 'Dataset submission guide',
                    'intro' => 'Submission steps, expected formats, and roles.',
                    'sections' => [
                        [
                            'title' => 'Prepare your data',
                            'body' => 'Check structure, required fields, and accepted formats before upload.',
                        ],
                        [
                            'title' => 'Submit and document',
                            'body' => 'Upload the file, add a summary, and complete minimum metadata.',
                        ],
                        [
                            'title' => 'Track feedback',
                            'body' => 'Review notifications, apply fixes, and follow validation status.',
                        ],
                    ],
                    'cta' => 'Need help with a submission?',
                ],
                'metadata' => [
                    'title' => 'Metadata model',
                    'intro' => 'ISO 19115 framework and essential documentation fields.',
                    'sections' => [
                        [
                            'title' => 'Required fields',
                            'body' => 'Title, description, spatial coverage, license, and publisher.',
                        ],
                        [
                            'title' => 'Quality and lineage',
                            'body' => 'Document origin, accuracy, and applied checks.',
                        ],
                        [
                            'title' => 'Keywords and categories',
                            'body' => 'Use controlled vocabularies for discoverability.',
                        ],
                    ],
                    'cta' => 'Need a template sheet?',
                ],
                'validation' => [
                    'title' => 'Validation procedure',
                    'intro' => 'Control steps, roles, and publishing timelines.',
                    'sections' => [
                        [
                            'title' => 'Automated checks',
                            'body' => 'Schema validation, format checks, duplicates, and consistency.',
                        ],
                        [
                            'title' => 'Domain review',
                            'body' => 'Functional review, territorial consistency, and context validation.',
                        ],
                        [
                            'title' => 'Publication',
                            'body' => 'Final decision, versioning, and update communication.',
                        ],
                    ],
                    'cta' => 'Need a validation status?',
                ],
                'api' => [
                    'title' => 'API guide',
                    'intro' => 'Secure access, authentication, and integration best practices.',
                    'sections' => [
                        [
                            'title' => 'Access and auth',
                            'body' => 'Request a key, configure headers, and manage quotas.',
                        ],
                        [
                            'title' => 'Endpoints and filters',
                            'body' => 'Use filters, pagination, and response formats.',
                        ],
                        [
                            'title' => 'Best practices',
                            'body' => 'Cache responses, respect limits, and monitor errors.',
                        ],
                    ],
                    'cta' => 'Need an API key?',
                ],
            ],
        ],
        'faq' => [
            'title' => 'Frequently asked questions',
            'q1' => 'How do I publish a dataset?',
            'a1' => 'Contributors follow the internal validation workflow.',
            'q2' => 'Can I integrate my GIS tools?',
            'a2' => 'Yes, WMS/WFS services will be exposed.',
        ],
        'state' => [
            'title' => 'Documentation status',
            'body' => 'Version 1.0 is being consolidated.',
        ],
    ],
    'contact' => [
        'title' => 'Contact',
        'meta' => 'Contact the SIR-GRE-AC team.',
        'heading' => 'Institutional contact',
        'lead' => 'Need support or integration?',
        'sent' => 'Thanks, your message has been recorded.',
        'form' => [
            'name' => 'Full name',
            'email' => 'Email',
            'organization' => 'Organization',
            'subject' => 'Subject',
            'message' => 'Message',
            'consent' => 'I agree that my data is processed to answer my request.',
            'submit' => 'Send message',
        ],
        'info' => [
            'title' => 'Contact info',
            'body' => 'CEEAC technical team available Monday to Friday.',
        ],
        'state' => [
            'title' => 'Response time',
            'body' => 'Response within 48 business hours.',
        ],
    ],
    'legal' => [
        'title' => 'Legal notice',
        'meta' => 'Legal information and publisher.',
        'heading' => 'Legal notice',
        'lead' => 'Information about the publisher and hosting.',
        'publisher' => [
            'title' => 'Publisher',
            'body' => 'CEEAC - Economic Community of Central African States.',
        ],
        'hosting' => [
            'title' => 'Hosting',
            'body' => 'Secure regional infrastructure (details TBD).',
        ],
        'ip' => [
            'title' => 'Intellectual property',
            'body' => 'Content is subject to the open license indicated for each dataset.',
        ],
    ],
    'privacy' => [
        'title' => 'Privacy policy',
        'meta' => 'Personal data processing.',
        'heading' => 'Privacy',
        'lead' => 'Data protection and processing security.',
        'data' => [
            'title' => 'Processed data',
            'body' => 'Collected data is limited to contact needs and statistics.',
        ],
        'rights' => [
            'title' => 'Your rights',
            'body' => 'You can request access, rectification, or deletion.',
        ],
        'cookies' => [
            'title' => 'Cookies',
            'body' => 'Technical cookies only.',
        ],
    ],
    'accessibility' => [
        'title' => 'Accessibility',
        'meta' => 'WCAG 2.1 AA accessibility commitment.',
        'heading' => 'Accessibility',
        'lead' => 'The portal is designed to be accessible to all.',
        'commitment' => [
            'title' => 'Commitment',
            'body' => 'Target WCAG 2.1 AA compliance and regular audits.',
        ],
        'audit' => [
            'title' => 'Audit',
            'body' => 'Internal audit planned with improvement roadmap.',
        ],
        'contact' => [
            'title' => 'Accessibility contact',
            'body' => 'Report issues via the contact form.',
        ],
    ],
    'footer' => [
        'mission' => 'Institutional portal for regional water governance.',
        'contact' => 'Contact',
        'links' => 'Useful links',
        'legal' => 'Legal notice',
        'privacy' => 'Privacy',
        'accessibility' => 'Accessibility',
        'contact_link' => 'Contact',
        'states' => 'Member states',
        'accessibility_status' => 'Accessibility',
        'accessibility_level' => 'WCAG 2.1 AA',
    ],
    'internal' => [
        'dashboard' => [
            'title' => 'Dashboard',
            'heading' => 'Internal space',
            'lead' => 'Quick access to internal modules and action tracking.',
            'card_1_title' => 'Back office',
            'card_1_body' => 'Manage datasets, imports, and quality.',
            'card_1_cta' => 'Access',
            'card_2_title' => 'Request tracking',
            'card_2_body' => 'Validation and partner feedback board.',
            'card_3_title' => 'Audit trail',
            'card_3_body' => 'Activity logging and traceability.',
        ],
        'admin' => [
            'title' => 'Administration',
            'heading' => 'Admin area',
            'lead' => 'Access reserved for authorized roles.',
            'cards' => [
                'datasets' => 'Datasets',
                'datasets_body' => 'Publication lifecycle.',
                'stations' => 'Stations',
                'stations_body' => 'Network inventory and status.',
                'imports' => 'Imports',
                'imports_body' => 'Flow monitoring and quality.',
                'gis' => 'GIS layers',
                'gis_body' => 'GeoServer synchronization.',
                'audit' => 'Audit',
                'audit_body' => 'Action logs.',
                'users' => 'Users',
                'users_body' => 'Access and role management.',
            ],
        ],
    ],
];
